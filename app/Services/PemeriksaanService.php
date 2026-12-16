<?php

namespace App\Services;

use App\Models\Diagnosis;
use App\Models\Kunjungan;
use App\Models\KunjunganDiagnosis;
use App\Models\KunjunganTindakan;
use App\Models\Obat;
use App\Models\Resep;
use App\Models\RiwayatPerubahanDiagnosis;
use App\Models\Tindakan;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class PemeriksaanService
{
    public function __construct(private TagihanService $tagihan)
    {
    }

    public function panggil(Kunjungan $k): void
    {
        $this->pastikanBisaDiperiksa($k);
        if (! $k->waktu_panggil) {
            $k->update(['waktu_panggil' => now()]);
        }
    }

    public function pastikanBisaDiperiksa(Kunjungan $k): void
    {
        if (in_array($k->status, ['Batal', 'Selesai'], true)) {
            throw new DomainException("Kunjungan berstatus {$k->status} tidak bisa diperiksa.");
        }
        if ($k->tanggal->gt(Carbon::today())) {
            throw new DomainException('Kunjungan ini dijadwalkan untuk ' . tgl($k->tanggal) . ', belum bisa diperiksa.');
        }
        if ($k->isAktif() && $k->dokter->statusPada($k->tanggal) === 'Tidak Hadir') {
            throw new DomainException('Dokter berstatus Tidak Hadir. Pasien harus dipindahkan dulu oleh petugas administrasi.');
        }
    }

    /**
     * Simpan hasil pemeriksaan (pertama kali maupun revisi).
     *
     * @return array<int,string> peringatan untuk dokter (misalnya stok obat habis)
     */
    public function simpan(Kunjungan $k, array $data, ?int $userId): array
    {
        $this->pastikanBisaDiperiksa($k);

        $k->loadMissing(['tagihan', 'resep.detail', 'diagnosis.diagnosis', 'tindakan']);
        if ($k->tagihan && $k->tagihan->status === 'Ditutup') {
            throw new DomainException('Transaksi sudah ditutup. Data pemeriksaan tidak boleh diubah langsung.');
        }

        $sudahDiperiksa = $k->status === 'Diperiksa';
        $diagBaru = $this->rapikanDiagnosis($data['diagnosis'] ?? []);
        $tindBaru = $this->rapikanTindakan($data['tindakan'] ?? []);
        $obatBaru = $this->rapikanObat($data['obat'] ?? []);

        if (empty($diagBaru)) {
            throw new DomainException('Minimal satu diagnosis harus dicatat.');
        }

        $warnings = [];

        DB::transaction(function () use ($k, $data, $userId, $sudahDiperiksa, $diagBaru, $tindBaru, $obatBaru, &$warnings) {
            // ---- Diagnosis (+ log audit bila diubah setelah pemeriksaan tersimpan) ----
            $lama = $k->diagnosis->mapWithKeys(fn ($d) => [$d->diagnosis_id => $d->jenis])->all();
            $baru = collect($diagBaru)->mapWithKeys(fn ($d) => [$d['diagnosis_id'] => $d['jenis']])->all();

            if ($sudahDiperiksa && $lama != $baru) {
                $alasan = trim((string) ($data['alasan_perubahan'] ?? ''));
                if ($alasan === '') {
                    throw new DomainException('Isi alasan perubahan diagnosis. Perubahan setelah pemeriksaan tersimpan dicatat sebagai log audit.');
                }
                RiwayatPerubahanDiagnosis::create([
                    'kunjungan_id' => $k->id,
                    'diagnosis_lama' => $this->teksDiagnosis($lama),
                    'diagnosis_baru' => $this->teksDiagnosis($baru),
                    'alasan' => $alasan,
                    'dampak_tagihan' => (bool) $k->tagihan,
                    'diubah_oleh' => $userId,
                    'waktu_ubah' => now(),
                ]);
            }

            $k->diagnosis()->delete();
            foreach ($diagBaru as $d) {
                KunjunganDiagnosis::create(['kunjungan_id' => $k->id] + $d);
            }

            // ---- Tindakan (tarif lama dipertahankan agar tagihan tidak berubah diam-diam) ----
            $tarifLama = $k->tindakan->pluck('tarif_saat_itu', 'tindakan_id');
            $k->tindakan()->delete();
            foreach ($tindBaru as $t) {
                KunjunganTindakan::create([
                    'kunjungan_id' => $k->id,
                    'tindakan_id' => $t['tindakan_id'],
                    'jumlah' => $t['jumlah'],
                    'tarif_saat_itu' => $tarifLama[$t['tindakan_id']] ?? Tindakan::findOrFail($t['tindakan_id'])->tarif,
                ]);
            }

            // ---- Resep ----
            $resep = $k->resep;
            if ($resep && $resep->status !== 'Dibuat') {
                if (! empty($obatBaru)) {
                    $warnings[] = 'Resep sudah ' . strtolower($resep->status) . ' sehingga tidak bisa diubah lagi.';
                }
            } else {
                if (empty($obatBaru)) {
                    $resep?->delete();
                } else {
                    $resep = $resep ?: Resep::create(['kunjungan_id' => $k->id, 'tanggal' => now()->toDateString(), 'status' => 'Dibuat']);
                    $resep->detail()->delete();
                    foreach ($obatBaru as $o) {
                        $obat = Obat::findOrFail($o['obat_id']);
                        $tersedia = $obat->stok >= $o['jumlah'];
                        $resep->detail()->create([
                            'obat_id' => $obat->id,
                            'jumlah' => $o['jumlah'],
                            'aturan_pakai' => $o['aturan_pakai'],
                            'ketersediaan' => $tersedia ? 'Tersedia' : 'Tidak Tersedia',
                            'harga_saat_itu' => $obat->harga,
                        ]);
                        if (! $tersedia) {
                            // Kondisi khusus #2: beri tahu dokter, resep tetap tersimpan.
                            $warnings[] = $obat->stok <= 0
                                ? "Stok {$obat->nama} habis. Resep tetap tersimpan."
                                : "Stok {$obat->nama} hanya {$obat->stok} {$obat->satuan} (diminta {$o['jumlah']}). Resep tetap tersimpan.";
                        }
                    }
                }
            }

            // ---- Kunjungan ----
            $k->update([
                'hasil_pemeriksaan' => $data['hasil_pemeriksaan'] ?? null,
                'catatan_tambahan' => $data['catatan_tambahan'] ?? null,
                'status' => 'Diperiksa',
                'waktu_panggil' => $k->waktu_panggil ?: now(),
                'waktu_periksa' => $k->waktu_periksa ?: now(),
            ]);

            // Tagihan yang sudah ada dihitung ulang sebagai revisi bila tindakan berubah.
            if ($k->tagihan) {
                $this->tagihan->sinkron($k->tagihan->fresh());
            }
        });

        return $warnings;
    }

    private function rapikanDiagnosis(array $rows): array
    {
        $hasil = [];
        foreach ($rows as $r) {
            $id = (int) ($r['diagnosis_id'] ?? 0);
            if ($id && Diagnosis::whereKey($id)->exists() && ! isset($hasil[$id])) {
                $jenis = ($r['jenis'] ?? 'Sekunder') === 'Utama' ? 'Utama' : 'Sekunder';
                $hasil[$id] = ['diagnosis_id' => $id, 'jenis' => $jenis, 'catatan' => $r['catatan'] ?? null];
            }
        }
        $hasil = array_values($hasil);
        if ($hasil && ! collect($hasil)->contains('jenis', 'Utama')) {
            $hasil[0]['jenis'] = 'Utama';
        }

        return $hasil;
    }

    private function rapikanTindakan(array $rows): array
    {
        $hasil = [];
        foreach ($rows as $r) {
            $id = (int) ($r['tindakan_id'] ?? 0);
            if ($id && Tindakan::whereKey($id)->exists()) {
                $hasil[$id] = ['tindakan_id' => $id, 'jumlah' => max(1, (int) ($r['jumlah'] ?? 1))];
            }
        }

        return array_values($hasil);
    }

    private function rapikanObat(array $rows): array
    {
        $hasil = [];
        foreach ($rows as $r) {
            $id = (int) ($r['obat_id'] ?? 0);
            $jumlah = (int) ($r['jumlah'] ?? 0);
            if ($id && $jumlah > 0 && Obat::whereKey($id)->exists()) {
                $hasil[$id] = [
                    'obat_id' => $id,
                    'jumlah' => $jumlah,
                    'aturan_pakai' => trim((string) ($r['aturan_pakai'] ?? '')) ?: 'Sesuai petunjuk dokter',
                ];
            }
        }

        return array_values($hasil);
    }

    private function teksDiagnosis(array $map): string
    {
        if (empty($map)) {
            return '-';
        }
        $nama = Diagnosis::whereIn('id', array_keys($map))->get()->keyBy('id');

        return collect($map)->map(fn ($jenis, $id) => ($nama[$id]->kode ?? '?') . ' ' . ($nama[$id]->nama ?? '') . " ({$jenis})")->implode('; ');
    }
}
