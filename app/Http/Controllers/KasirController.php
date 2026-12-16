<?php

namespace App\Http\Controllers;

use App\Models\KlaimAsuransi;
use App\Models\Kunjungan;
use App\Services\KlaimService;
use App\Services\TagihanService;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index(Request $r)
    {
        $tab = $r->query('tab', 'perlu');
        $q = trim((string) $r->query('q'));

        $query = Kunjungan::with(['pasien', 'dokter', 'tagihan', 'resep'])
            ->when($q, fn ($x) => $x->whereHas('pasien', fn ($p) => $p->where('nama', 'like', "%$q%")->orWhere('no_identitas', 'like', "%$q%")))
            ->orderByDesc('tanggal')->orderByDesc('id');

        match ($tab) {
            'terbuka' => $query->whereHas('tagihan', fn ($t) => $t->where('status', 'Terbuka')),
            'selesai' => $query->whereHas('tagihan', fn ($t) => $t->where('status', 'Ditutup')),
            default => $query->where('status', 'Diperiksa')->doesntHave('tagihan'),
        };

        return view('kasir.index', ['rows' => $query->paginate(12)->withQueryString(), 'tab' => $tab, 'q' => $q]);
    }

    public function show(Kunjungan $kunjungan, TagihanService $svc)
    {
        abort_if(in_array($kunjungan->status, ['Terdaftar', 'Dipindahkan', 'Batal'], true), 404, 'Kunjungan ini belum/tidak memiliki tagihan.');

        $kunjungan->load(['pasien.polis.perusahaan', 'dokter', 'tindakan.tindakan', 'resep.detail.obat']);
        $tagihan = $kunjungan->tagihan;
        $syarat = [];
        $pasienPolis = $kunjungan->pasien->polis->sortBy(fn ($p) => $p->prioritas === 'Primer' ? 0 : 1)->values();

        if ($tagihan) {
            $tagihan->load(['detail', 'pembayaran.kasir', 'klaim.polis.perusahaan', 'klaim.detail.detailTagihan']);
            $syarat = $svc->syaratTutup($tagihan);
        }

        return view('kasir.show', ['k' => $kunjungan, 't' => $tagihan, 'syarat' => $syarat, 'polisList' => $pasienPolis]);
    }

    public function buat(Kunjungan $kunjungan, TagihanService $svc)
    {
        return $this->aksi(fn () => $svc->buat($kunjungan, auth()->id()), 'Tagihan dibuat dari biaya pendaftaran, pemeriksaan, tindakan, dan obat yang sudah ditebus.');
    }

    public function tebus(Kunjungan $kunjungan, TagihanService $svc)
    {
        return $this->aksi(fn () => $svc->tebusResep($kunjungan), 'Resep ditebus dan stok obat dikurangi.');
    }

    public function batalResep(Kunjungan $kunjungan, TagihanService $svc)
    {
        return $this->aksi(fn () => $svc->batalkanResep($kunjungan), 'Resep dibatalkan.');
    }

    public function bayar(Request $r, Kunjungan $kunjungan, TagihanService $svc)
    {
        $d = $r->validate(['jumlah' => 'required|integer|min:1']);

        return $this->aksi(function () use ($svc, $kunjungan, $d) {
            $kembalian = $svc->bayarTunai($kunjungan->tagihan, (int) $d['jumlah'], auth()->id());
            session()->flash('kembalian', $kembalian);
        }, 'Pembayaran tunai dicatat.');
    }

    public function tunda(Kunjungan $kunjungan, TagihanService $svc)
    {
        return $this->aksi(fn () => $svc->tandaiBelumLunas($kunjungan->tagihan), 'Sisa biaya ditandai Belum Lunas.');
    }

    public function ajukanKlaim(Request $r, Kunjungan $kunjungan, KlaimService $svc)
    {
        $d = $r->validate(['polis_id' => 'required|exists:polis_asuransi,id']);
        $polis = \App\Models\PolisAsuransi::findOrFail($d['polis_id']);

        return $this->aksi(fn () => $svc->ajukan($kunjungan->tagihan, $polis, auth()->id()), 'Klaim diajukan. Biaya terkait berstatus Menunggu Klaim.');
    }

    public function prosesKlaim(Request $r, KlaimAsuransi $klaim, KlaimService $svc)
    {
        $d = $r->validate([
            'keputusan' => 'required|in:setujui,sebagian,tolak',
            'jumlah' => 'nullable|array',
            'jumlah.*' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:200',
        ]);

        return $this->aksi(fn () => $svc->proses($klaim->load('detail', 'tagihan'), $d['keputusan'], $d['jumlah'] ?? [], $d['catatan'] ?? null, auth()->id()),
            'Keputusan klaim dicatat.');
    }

    public function tutup(Kunjungan $kunjungan, TagihanService $svc)
    {
        return $this->aksi(fn () => $svc->tutup($kunjungan->tagihan, auth()->id()), 'Transaksi ditutup. Kunjungan selesai.');
    }
}
