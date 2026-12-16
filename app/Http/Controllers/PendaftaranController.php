<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Services\PendaftaranService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $r, PendaftaranService $svc)
    {
        $noId = trim((string) $r->query('no_identitas'));
        $tanggal = Carbon::parse($r->query('tanggal', today()->toDateString()));
        if ($tanggal->lt(today())) {
            $tanggal = today();
        }

        $pasien = $noId !== '' ? Pasien::with('polis.perusahaan')->where('no_identitas', $noId)->first() : null;
        $dokterList = $pasien ? $svc->dokterBerjadwal($tanggal) : collect();
        $riwayat = $pasien ? $pasien->kunjungan()->with('dokter')->latest('tanggal')->take(3)->get() : collect();

        return view('pendaftaran.index', compact('noId', 'tanggal', 'pasien', 'dokterList', 'riwayat'));
    }

    public function store(Request $r, PendaftaranService $svc)
    {
        $d = $r->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal' => 'required|date',
            'keluhan' => 'required|string|max:2000',
        ]);
        $pasien = Pasien::findOrFail($d['pasien_id']);

        try {
            $k = $svc->daftar($pasien, (int) $d['dokter_id'], $d['tanggal'], auth()->id(), $d['keluhan']);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('kunjungan.show', $k)->with('success', "{$pasien->nama} terdaftar dengan nomor antrean {$k->no_antrian}.");
    }
}
