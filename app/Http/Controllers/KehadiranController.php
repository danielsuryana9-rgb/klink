<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Services\PendaftaranService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function index(Request $r, PendaftaranService $svc)
    {
        $tanggal = Carbon::parse($r->query('tanggal', today()->toDateString()));
        $dokterList = $svc->dokterBerjadwal($tanggal);

        $terdampak = [];
        foreach ($dokterList->where('status_hari', 'Tidak Hadir') as $d) {
            $terdampak[$d->id] = [
                'pasien' => $svc->kunjunganTerdampak($d, $tanggal),
                'pengganti' => $svc->kandidatPengganti($d, $tanggal),
            ];
        }

        return view('kehadiran.index', compact('tanggal', 'dokterList', 'terdampak'));
    }

    public function update(Request $r, PendaftaranService $svc)
    {
        $d = $r->validate([
            'dokter_id' => 'required|exists:dokter,id', 'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Tidak Hadir', 'keterangan' => 'nullable|string|max:200',
        ]);
        $dokter = Dokter::findOrFail($d['dokter_id']);

        return $this->aksi(function () use ($svc, $dokter, $d) {
            $svc->ubahKehadiran($dokter, $d['tanggal'], $d['status'], $d['keterangan'] ?? null, auth()->id());
        }, $d['status'] === 'Tidak Hadir'
            ? "{$dokter->nama} ditandai Tidak Hadir. Pindahkan pasien yang sudah terdaftar."
            : "{$dokter->nama} ditandai Hadir.");
    }

    public function pindah(Request $r, Kunjungan $kunjungan, PendaftaranService $svc)
    {
        $d = $r->validate(['dokter_tujuan_id' => 'required|exists:dokter,id', 'alasan' => 'nullable|string|max:200']);

        return $this->aksi(fn () => $svc->pindahkan($kunjungan, (int) $d['dokter_tujuan_id'], $d['alasan'] ?? null, auth()->id()),
            'Pasien dipindahkan dan pemindahan tercatat.');
    }

    public function pindahSemua(Request $r, PendaftaranService $svc)
    {
        $d = $r->validate(['dokter_asal_id' => 'required|exists:dokter,id', 'dokter_tujuan_id' => 'required|exists:dokter,id', 'tanggal' => 'required|date']);
        $asal = Dokter::findOrFail($d['dokter_asal_id']);

        try {
            $n = $svc->pindahkanSemua($asal, $d['tanggal'], (int) $d['dokter_tujuan_id'], auth()->id());
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "$n pasien dipindahkan dari {$asal->nama}.");
    }
}
