<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\User;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokter = Dokter::with('jadwal')->withCount('kunjungan')->orderBy('nama')->get();

        return view('dokter.index', compact('dokter'));
    }

    public function create()
    {
        return view('dokter.form', ['dokter' => new Dokter(['aktif' => true]), 'jadwal' => collect()]);
    }

    public function edit(Dokter $dokter)
    {
        return view('dokter.form', ['dokter' => $dokter, 'jadwal' => $dokter->jadwal->keyBy('hari')]);
    }

    private function validasi(Request $r, bool $baru): array
    {
        $rules = [
            'nama' => 'required|string|max:120',
            'spesialisasi' => 'required|string|max:80',
            'tarif_konsultasi' => 'required|integer|min:0',
            'jadwal' => 'nullable|array',
        ];
        if ($baru) {
            $rules['email'] = 'nullable|email|unique:users,email';
            $rules['password'] = 'nullable|string|min:6';
        }

        return $r->validate($rules);
    }

    private function simpanJadwal(Request $r, Dokter $dokter): void
    {
        $dokter->jadwal()->delete();
        foreach ($r->input('jadwal', []) as $hari => $j) {
            if (empty($j['aktif']) || empty($j['mulai']) || empty($j['selesai'])) {
                continue;
            }
            $dokter->jadwal()->create(['hari' => (int) $hari, 'jam_mulai' => $j['mulai'], 'jam_selesai' => $j['selesai']]);
        }
    }

    public function store(Request $r)
    {
        $d = $this->validasi($r, true);
        $dokter = Dokter::create([
            'nama' => $d['nama'], 'spesialisasi' => $d['spesialisasi'],
            'tarif_konsultasi' => $d['tarif_konsultasi'], 'aktif' => $r->boolean('aktif'),
        ]);
        $this->simpanJadwal($r, $dokter);

        if (! empty($d['email'])) {
            User::create(['name' => $dokter->nama, 'email' => $d['email'], 'password' => $d['password'] ?: 'password', 'role' => 'dokter', 'dokter_id' => $dokter->id]);
        }

        return redirect()->route('dokter.index')->with('success', 'Dokter ditambahkan.');
    }

    public function update(Request $r, Dokter $dokter)
    {
        $d = $this->validasi($r, false);
        $dokter->update([
            'nama' => $d['nama'], 'spesialisasi' => $d['spesialisasi'],
            'tarif_konsultasi' => $d['tarif_konsultasi'], 'aktif' => $r->boolean('aktif'),
        ]);
        $this->simpanJadwal($r, $dokter);

        return redirect()->route('dokter.index')->with('success', 'Data dokter diperbarui.');
    }
}
