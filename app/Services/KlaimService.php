<?php

namespace App\Services;

use App\Models\DetailTagihan;
use App\Models\KlaimAsuransi;
use App\Models\KlaimDetail;
use App\Models\KunjunganTindakan;
use App\Models\Pembayaran;
use App\Models\PolisAsuransi;
use App\Models\Tagihan;
use DomainException;
use Illuminate\Support\Facades\DB;

class KlaimService
{
    public function __construct(private TagihanService $tagihan)
    {
    }

    /** Berapa rupiah dari satu item yang bisa diklaim ke polis ini (sisa setelah klaim lain). */
    public function cakupan(PolisAsuransi $polis, DetailTagihan $d, int $sudahDiklaimPolis = 0): int
    {
        if (! in_array($d->jenis, $polis->daftarMenanggung(), true)) {
            return 0;
        }
        // Kondisi khusus #4: tindakan tertentu tidak ditanggung asuransi.
        if ($d->jenis === 'Tindakan') {
            $kt = KunjunganTindakan::with('tindakan')->find($d->ref_id);
            if (! $kt || ! $kt->tindakan->ditanggung_asuransi) {
                return 0;
            }
        }

        $terklaim = (int) KlaimDetail::where('detail_tagihan_id', $d->id)
            ->whereHas('klaim', fn ($q) => $q->whereIn('status', ['Diajukan', 'Disetujui', 'Sebagian']))
            ->get()
            ->sum(fn ($c) => $c->klaim->status === 'Diajukan' ? $c->jumlah_diajukan : $c->jumlah_disetujui);

        $sisaItem = max(0, $d->nominal - $terklaim);
        $nilai = (int) floor($sisaItem * $polis->persen_tanggungan / 100);

        if ($polis->plafon !== null) {
            $nilai = min($nilai, max(0, $polis->plafon - $sudahDiklaimPolis));
        }

        return $nilai;
    }

    public function ajukan(Tagihan $t, PolisAsuransi $polis, ?int $userId): KlaimAsuransi
    {
        if ($t->status !== 'Terbuka') {
            throw new DomainException('Transaksi sudah ditutup dan tidak boleh diubah langsung.');
        }
        $pasienId = $t->kunjungan->pasien_id;
        if ($polis->pasien_id !== $pasienId) {
            throw new DomainException('Polis ini bukan milik pasien pada tagihan ini.');
        }
        if (! $polis->masihBerlaku()) {
            throw new DomainException('Polis sudah tidak berlaku atau tidak aktif.');
        }
        if ($t->klaim()->where('polis_id', $polis->id)->exists()) {
            throw new DomainException('Polis ini sudah pernah diklaim untuk tagihan ini.');
        }

        // Kondisi khusus #3: dua asuransi. Primer diklaim dulu, sisanya baru ke sekunder.
        if ($polis->prioritas === 'Sekunder') {
            $primer = PolisAsuransi::where('pasien_id', $pasienId)->where('prioritas', 'Primer')->where('aktif', true)->first();
            if ($primer) {
                $klaimPrimer = $t->klaim()->where('polis_id', $primer->id)->first();
                if (! $klaimPrimer) {
                    throw new DomainException('Ajukan klaim ke asuransi primer terlebih dahulu. Sisa biaya baru bisa diklaim ke sekunder.');
                }
                if ($klaimPrimer->status === 'Diajukan') {
                    throw new DomainException('Klaim asuransi primer masih menunggu keputusan.');
                }
            }
        }

        $t->load('detail');
        $rows = [];
        $berjalan = 0;
        foreach ($t->detail as $d) {
            if ($d->status_bayar === 'Lunas') {
                continue;
            }
            $nilai = $this->cakupan($polis, $d, $berjalan);
            if ($nilai > 0) {
                $rows[] = [$d, $nilai];
                $berjalan += $nilai;
            }
        }
        if (empty($rows)) {
            throw new DomainException('Polis ini tidak menanggung biaya apa pun yang tersisa pada tagihan ini.');
        }

        return DB::transaction(function () use ($t, $polis, $rows, $berjalan) {
            $klaim = KlaimAsuransi::create([
                'kode' => 'KL' . now()->format('ymd') . '-' . str_pad((string) ((KlaimAsuransi::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT),
                'tagihan_id' => $t->id,
                'polis_id' => $polis->id,
                'tgl_klaim' => now()->toDateString(),
                'jumlah_diajukan' => $berjalan,
                'status' => 'Diajukan',
            ]);
            foreach ($rows as [$d, $nilai]) {
                KlaimDetail::create(['klaim_id' => $klaim->id, 'detail_tagihan_id' => $d->id, 'jumlah_diajukan' => $nilai]);
            }
            $this->tagihan->hitungUlang($t->fresh());

            return $klaim;
        });
    }

    /**
     * Catat keputusan perusahaan asuransi.
     *
     * @param  string  $keputusan  setujui | sebagian | tolak
     * @param  array<int,int>  $jumlahPerItem  detail_tagihan_id => rupiah disetujui (untuk 'sebagian')
     */
    public function proses(KlaimAsuransi $klaim, string $keputusan, array $jumlahPerItem, ?string $catatan, ?int $userId): void
    {
        if ($klaim->status !== 'Diajukan') {
            throw new DomainException('Klaim ini sudah diproses.');
        }
        $t = $klaim->tagihan;
        if ($t->status !== 'Terbuka') {
            throw new DomainException('Transaksi sudah ditutup dan tidak boleh diubah langsung.');
        }

        DB::transaction(function () use ($klaim, $keputusan, $jumlahPerItem, $catatan, $userId, $t) {
            $total = 0;
            foreach ($klaim->detail as $kd) {
                $disetujui = match ($keputusan) {
                    'setujui' => $kd->jumlah_diajukan,
                    'sebagian' => max(0, min($kd->jumlah_diajukan, (int) ($jumlahPerItem[$kd->detail_tagihan_id] ?? 0))),
                    default => 0,
                };
                $kd->update(['jumlah_disetujui' => $disetujui]);
                $total += $disetujui;
            }

            $status = $total === 0 ? 'Ditolak' : ($total >= $klaim->jumlah_diajukan ? 'Disetujui' : 'Sebagian');
            $klaim->update([
                'status' => $status,
                'jumlah_disetujui' => $total,
                'catatan' => $catatan,
                'diproses_at' => now(),
            ]);

            if ($total > 0) {
                Pembayaran::create([
                    'tagihan_id' => $t->id, 'jenis' => 'Asuransi', 'jumlah' => $total, 'tanggal' => now(),
                    'klaim_id' => $klaim->id, 'user_id' => $userId,
                    'catatan' => 'Klaim ' . $klaim->kode,
                ]);
            }
            $this->tagihan->hitungUlang($t->fresh());
        });
    }
}
