<?php

namespace App\Http\Controllers;

use App\Models\DetailTagihan;
use App\Models\Kunjungan;
use App\Models\Resep;
use App\Models\Tagihan;
use App\Services\PendaftaranService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(PendaftaranService $svc)
    {
        $today = Carbon::today();
        $user = auth()->user();
        $data = ['today' => $today];

        if ($user->role === 'kasir') {
            $data['perluTagihan'] = Kunjungan::with(['pasien', 'dokter'])->where('status', 'Diperiksa')->doesntHave('tagihan')->orderBy('tanggal')->get();
            $data['tagihanTerbuka'] = Tagihan::with('kunjungan.pasien')->where('status', 'Terbuka')->latest()->take(8)->get();
            $data['menungguKlaim'] = DetailTagihan::where('status_bayar', 'Menunggu Klaim')->distinct('tagihan_id')->count('tagihan_id');
            $data['resepBelum'] = Resep::where('status', 'Dibuat')->count();

            return view('dashboard.kasir', $data);
        }

        $dokterList = $svc->dokterBerjadwal($today);
        $data['dokterList'] = $dokterList;
        $data['kunjunganHariIni'] = Kunjungan::with('pasien')->whereDate('tanggal', $today->toDateString())->orderBy('no_antrian')->get()->groupBy('dokter_id');

        if ($user->role === 'dokter') {
            $data['antrean'] = Kunjungan::with('pasien')->where('dokter_id', $user->dokter_id)
                ->whereDate('tanggal', $today->toDateString())->aktif()->orderBy('no_antrian')->get();
            $data['selesaiHariIni'] = Kunjungan::where('dokter_id', $user->dokter_id)->whereDate('tanggal', $today->toDateString())
                ->whereIn('status', ['Diperiksa', 'Selesai'])->count();
            $data['dokterSaya'] = $user->dokter;
            $data['statusSaya'] = $user->dokter?->statusPada($today) ?? 'Hadir';

            return view('dashboard.dokter', $data);
        }

        $semua = Kunjungan::whereDate('tanggal', $today->toDateString())->get();
        $data['stat'] = [
            'terdaftar' => $semua->where('status', '!=', 'Batal')->count(),
            'menunggu' => $semua->whereIn('status', Kunjungan::AKTIF)->count(),
            'diperiksa' => $semua->whereIn('status', ['Diperiksa', 'Selesai'])->count(),
            'batal' => $semua->where('status', 'Batal')->count(),
            'tidakHadir' => $dokterList->where('status_hari', 'Tidak Hadir')->count(),
        ];

        return view('dashboard.admin', $data);
    }
}
