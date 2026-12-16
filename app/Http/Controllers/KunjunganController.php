<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Services\PendaftaranService;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $r)
    {
        $tanggal = $r->query('tanggal');
        $status = $r->query('status');
        $kunjungan = Kunjungan::with(['pasien', 'dokter'])
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal', $tanggal))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('tanggal')->orderBy('dokter_id')->orderBy('no_antrian')
            ->paginate(15)->withQueryString();

        return view('kunjungan.index', compact('kunjungan', 'tanggal', 'status'));
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien.polis.perusahaan', 'dokter', 'petugas', 'pemindahan.dokterAsal', 'pemindahan.dokterTujuan', 'pemindahan.petugas',
            'diagnosis.diagnosis', 'tindakan.tindakan', 'riwayatDiagnosis.pengubah', 'resep.detail.obat', 'tagihan']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function batal(Request $r, Kunjungan $kunjungan, PendaftaranService $svc)
    {
        $d = $r->validate(['alasan_batal' => 'required|string|max:200']);

        return $this->aksi(fn () => $svc->batal($kunjungan, $d['alasan_batal']), 'Kunjungan dibatalkan. Tidak ada tagihan dibuat.');
    }
}
