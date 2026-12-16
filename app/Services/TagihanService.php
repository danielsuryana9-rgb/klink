<?php

namespace App\Services;

use App\Models\DetailTagihan;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use DomainException;
use Illuminate\Support\Facades\DB;

class TagihanService
{
    /** Hitung biaya: buat tagihan dari pendaftaran + pemeriksaan + tindakan + obat (yang sudah ditebus). */
    public function buat(Kunjungan $k, ?int $userId): Tagihan
    {
        if ($k->status !== 'Diperiksa') {
            throw new DomainException('Tagihan hanya bisa dibuat setelah pasien selesai diperiksa dokter.');
        }
        if ($k->tagihan()->exists()) {
            throw new DomainException('Tagihan untuk kunjungan ini sudah dibuat.');
        }

        return DB::transaction(function () use ($k, $userId) {
            $t = Tagihan::create([
                'kode' => 'TG' . $k->tanggal->format('ymd') . '-' . str_pad((string) $k->id, 4, '0', STR_PAD_LEFT),
                'kunjungan_id' => $k->id,
                'status' => 'Terbuka',
                'dibuat_oleh' => $userId,
            ]);
            $this->sinkron($t, false);

            return $t->fresh();
        });
    }

    /**
     * Samakan rincian tagihan dengan data kunjungan terbaru (tindakan, obat ditebus).
     * Item baru/berubah dihitung ulang sebagai revisi. Transaksi ditutup tidak boleh diubah.
     */
    public function sinkron(Tagihan $t, bool $hitungRevisi = true): void
    {
        if ($t->status === 'Ditutup') {
            throw new DomainException('Transaksi sudah ditutup dan tidak boleh diubah langsung.');
        }

        $k = $t->kunjungan()->with(['dokter', 'tindakan.tindakan', 'resep.detail.obat'])->first();

        $diinginkan = [];
        $diinginkan['Daftar|0'] = ['Daftar', null, 'Biaya pendaftaran', (int) config('klinik.biaya_pendaftaran')];
        $diinginkan['Periksa|0'] = ['Periksa', null, 'Pemeriksaan ' . $k->dokter->nama, (int) $k->dokter->tarif_konsultasi];
        foreach ($k->tindakan as $kt) {
            $label = $kt->tindakan->nama . ($kt->jumlah > 1 ? " ×{$kt->jumlah}" : '');
            $diinginkan['Tindakan|' . $kt->id] = ['Tindakan', $kt->id, $label, (int) $kt->tarif_saat_itu * $kt->jumlah];
        }
        // Kondisi khusus #7: biaya obat baru masuk tagihan setelah resep ditebus.
        foreach ($k->resep?->detail ?? [] as $dr) {
            if ($dr->ditebus) {
                $label = $dr->obat->nama . " ×{$dr->jumlah}";
                $diinginkan['Obat|' . $dr->id] = ['Obat', $dr->id, $label, (int) $dr->harga_saat_itu * $dr->jumlah];
            }
        }

        $berubah = false;
        $ada = $t->detail()->get()->keyBy(fn ($d) => $d->jenis . '|' . ($d->ref_id ?? 0));

        foreach ($diinginkan as $key => [$jenis, $ref, $ket, $nominal]) {
            if (! isset($ada[$key])) {
                $t->detail()->create([
                    'jenis' => $jenis, 'ref_id' => $ref, 'keterangan' => $ket, 'nominal' => $nominal,
                    'ditanggung_pasien' => $nominal,
                ]);
                $berubah = true;
            } elseif ((int) $ada[$key]->nominal !== $nominal || $ada[$key]->keterangan !== $ket) {
                $ada[$key]->update(['nominal' => $nominal, 'keterangan' => $ket]);
                $berubah = true;
            }
        }
        foreach ($ada as $key => $d) {
            if (! isset($diinginkan[$key])) {
                $d->delete();
                $berubah = true;
            }
        }

        if ($berubah && $hitungRevisi) {
            $t->increment('revisi');
        }
        $this->hitungUlang($t->fresh());
    }

    /** Hitung ulang pembagian asuransi/pasien dan status tiap item dari data klaim & pembayaran. */
    public function hitungUlang(Tagihan $t): void
    {
        $details = $t->detail()->get();

        foreach ($details as $d) {
            $klaim = $d->klaimDetail()->with('klaim')->get();
            $asuransi = (int) $klaim->filter(fn ($c) => in_array($c->klaim->status, ['Disetujui', 'Sebagian'], true))
                ->sum('jumlah_disetujui');
            $asuransi = min($asuransi, $d->nominal);
            $menunggu = $klaim->contains(fn ($c) => $c->klaim->status === 'Diajukan');
            $pernahDiproses = $klaim->contains(fn ($c) => $c->klaim->status !== 'Diajukan');
            $pasien = $d->nominal - $asuransi;

            if ($menunggu) {
                $status = 'Menunggu Klaim';
            } elseif ($d->dibayar_pasien >= $pasien) {
                $status = 'Lunas';
            } elseif ($d->ditunda || $pernahDiproses || $d->dibayar_pasien > 0) {
                // Termasuk klaim ditolak: status pembayaran pasien menjadi Belum Lunas.
                $status = 'Belum Lunas';
            } else {
                $status = 'Belum Dibayar';
            }

            $d->update(['ditanggung_asuransi' => $asuransi, 'ditanggung_pasien' => $pasien, 'status_bayar' => $status]);
        }

        $details = $t->detail()->get();
        $t->update([
            'total_biaya' => $details->sum('nominal'),
            'total_asuransi' => $details->sum('ditanggung_asuransi'),
            'total_pasien' => $details->sum('ditanggung_pasien'),
        ]);
    }

    public function bayarTunai(Tagihan $t, int $uangDiterima, ?int $userId): int
    {
        $this->pastikanTerbuka($t);
        if ($uangDiterima <= 0) {
            throw new DomainException('Jumlah pembayaran harus lebih dari nol.');
        }

        $this->hitungUlang($t);
        $details = $t->detail()->get()->filter(fn ($d) => $d->status_bayar !== 'Menunggu Klaim');
        $sisa = (int) $details->sum(fn ($d) => $d->sisaPasien());

        if ($sisa <= 0) {
            throw new DomainException('Tidak ada sisa tagihan pasien yang perlu dibayar.');
        }

        $jumlahDibayar = min($uangDiterima, $sisa);
        $kembalian = $uangDiterima - $jumlahDibayar;

        DB::transaction(function () use ($t, $jumlahDibayar, $uangDiterima, $kembalian, $details, $userId) {
            $sisaBayar = $jumlahDibayar;
            foreach ($details as $d) {
                if ($sisaBayar <= 0) {
                    break;
                }
                $alokasi = min($sisaBayar, $d->sisaPasien());
                if ($alokasi > 0) {
                    $d->update(['dibayar_pasien' => $d->dibayar_pasien + $alokasi]);
                    $sisaBayar -= $alokasi;
                }
            }
            Pembayaran::create([
                'tagihan_id' => $t->id, 'jenis' => 'Tunai', 'jumlah' => $jumlahDibayar,
                'uang_diterima' => $uangDiterima, 'kembalian' => $kembalian,
                'tanggal' => now(), 'user_id' => $userId,
            ]);
            $this->hitungUlang($t);
        });

        return $kembalian;
    }

    /** Tandai sisa biaya pasien sebagai Belum Lunas (status jadi jelas, transaksi bisa ditutup). */
    public function tandaiBelumLunas(Tagihan $t): void
    {
        $this->pastikanTerbuka($t);
        $this->hitungUlang($t);
        $t->detail()->get()
            ->filter(fn ($d) => $d->status_bayar === 'Belum Dibayar')
            ->each(fn ($d) => $d->update(['ditunda' => true]));
        $this->hitungUlang($t);
    }

    /** Tebus obat di kasir: kurangi stok, tandai item ditebus, lalu masukkan biayanya ke tagihan. */
    public function tebusResep(Kunjungan $k): array
    {
        $resep = $k->resep()->with('detail.obat')->first();
        if (! $resep || $resep->status !== 'Dibuat') {
            throw new DomainException('Tidak ada resep berstatus Dibuat untuk ditebus.');
        }
        if ($k->tagihan && $k->tagihan->status === 'Ditutup') {
            throw new DomainException('Transaksi sudah ditutup.');
        }

        $catatan = [];
        $ditebus = 0;

        DB::transaction(function () use ($k, $resep, &$catatan, &$ditebus) {
            foreach ($resep->detail as $dr) {
                $obat = Obat::lockForUpdate()->find($dr->obat_id);
                if ($obat->stok >= $dr->jumlah) {
                    $obat->decrement('stok', $dr->jumlah);
                    $dr->update(['ditebus' => true, 'ketersediaan' => 'Tersedia']);
                    $ditebus++;
                } else {
                    $dr->update(['ditebus' => false, 'ketersediaan' => 'Tidak Tersedia']);
                    $catatan[] = "{$obat->nama} tidak ditebus (stok {$obat->stok}).";
                }
            }
            if ($ditebus === 0) {
                throw new DomainException('Semua obat stoknya tidak mencukupi. Batalkan resep atau tunggu stok masuk.');
            }
            $resep->update(['status' => 'Ditebus', 'ditebus_at' => now()]);

            if ($k->tagihan) {
                $this->sinkron($k->tagihan->fresh());
            }
        });

        return $catatan;
    }

    public function batalkanResep(Kunjungan $k): void
    {
        $resep = $k->resep;
        if (! $resep || $resep->status !== 'Dibuat') {
            throw new DomainException('Hanya resep berstatus Dibuat yang bisa dibatalkan.');
        }
        $resep->update(['status' => 'Batal']);
    }

    /** Daftar syarat tutup transaksi: [[label, terpenuhi], ...]. */
    public function syaratTutup(Tagihan $t): array
    {
        $t->load(['detail', 'kunjungan.resep']);
        $belumJelas = $t->detail->filter(fn ($d) => ! in_array($d->status_bayar, ['Lunas', 'Belum Lunas'], true));
        $resep = $t->kunjungan->resep;

        return [
            [
                'Semua biaya berstatus Lunas atau Belum Lunas'
                    . ($belumJelas->isNotEmpty() ? " ({$belumJelas->count()} item belum jelas)" : ''),
                $belumJelas->isEmpty(),
            ],
            [
                'Tidak ada klaim yang masih menunggu keputusan',
                ! $t->detail->contains('status_bayar', 'Menunggu Klaim'),
            ],
            [
                'Status obat sudah jelas (resep ditebus, dibatalkan, atau tanpa resep)',
                ! $resep || $resep->status !== 'Dibuat',
            ],
        ];
    }

    public function tutup(Tagihan $t, ?int $userId): void
    {
        $this->pastikanTerbuka($t);
        $this->hitungUlang($t);

        foreach ($this->syaratTutup($t->fresh()) as [$label, $ok]) {
            if (! $ok) {
                throw new DomainException('Transaksi belum bisa ditutup: ' . $label . '.');
            }
        }

        DB::transaction(function () use ($t, $userId) {
            $t->update(['status' => 'Ditutup', 'ditutup_oleh' => $userId, 'ditutup_at' => now()]);
            $t->kunjungan->update(['status' => 'Selesai']);
        });
    }

    private function pastikanTerbuka(Tagihan $t): void
    {
        if ($t->status !== 'Terbuka') {
            throw new DomainException('Transaksi sudah ditutup dan tidak boleh diubah langsung.');
        }
    }
}
