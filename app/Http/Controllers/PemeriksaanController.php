<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Tindakan;
use App\Services\PemeriksaanService;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    private function milikSaya(Kunjungan $k): void
    {
        abort_unless($k->dokter_id === auth()->user()->dokter_id, 403, 'Kunjungan ini bukan pasien Anda.');
    }

    public function antrean(Request $r)
    {
        $dokterId = auth()->user()->dokter_id;
        $tanggal = today();

        $aktif = Kunjungan::with('pasien')->where('dokter_id', $dokterId)->whereDate('tanggal', $tanggal->toDateString())
            ->aktif()->orderBy('no_antrian')->get();
        $selesai = Kunjungan::with('pasien')->where('dokter_id', $dokterId)->whereDate('tanggal', $tanggal->toDateString())
            ->whereIn('status', ['Diperiksa', 'Selesai'])->orderBy('waktu_periksa')->get();
        $mendatang = Kunjungan::with('pasien')->where('dokter_id', $dokterId)->whereDate('tanggal', '>', $tanggal->toDateString())
            ->aktif()->orderBy('tanggal')->orderBy('no_antrian')->take(10)->get();
        $status = auth()->user()->dokter?->statusPada($tanggal) ?? 'Hadir';

        return view('antrean.index', compact('aktif', 'selesai', 'mendatang', 'status', 'tanggal'));
    }

    public function panggil(Kunjungan $kunjungan, PemeriksaanService $svc)
    {
        $this->milikSaya($kunjungan);

        try {
            $svc->panggil($kunjungan);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('pemeriksaan.form', $kunjungan)->with('success', "{$kunjungan->pasien->nama} dipanggil.");
    }

    public function form(Kunjungan $kunjungan, PemeriksaanService $svc)
    {
        $this->milikSaya($kunjungan);
        $kunjungan->load(['pasien.polis.perusahaan', 'pasien.kunjungan' => fn ($q) => $q->where('status', 'Selesai')->latest('tanggal')->take(3),
            'diagnosis.diagnosis', 'tindakan.tindakan', 'resep.detail.obat', 'tagihan', 'riwayatDiagnosis.pengubah']);

        $terkunci = $kunjungan->tagihan?->status === 'Ditutup' || in_array($kunjungan->status, ['Batal', 'Selesai'], true);
        $resepTerkunci = $kunjungan->resep && $kunjungan->resep->status !== 'Dibuat';

        $awal = [
            'diagnosis' => $kunjungan->diagnosis->map(fn ($d) => ['diagnosis_id' => $d->diagnosis_id, 'jenis' => $d->jenis])->values(),
            'tindakan' => $kunjungan->tindakan->map(fn ($t) => ['tindakan_id' => $t->tindakan_id, 'jumlah' => $t->jumlah])->values(),
            'obat' => $kunjungan->resep ? $kunjungan->resep->detail->map(fn ($o) => ['obat_id' => $o->obat_id, 'jumlah' => $o->jumlah, 'aturan_pakai' => $o->aturan_pakai])->values() : [],
        ];

        return view('pemeriksaan.form', [
            'k' => $kunjungan,
            'diagnosisList' => Diagnosis::orderBy('kode')->get(),
            'tindakanList' => Tindakan::orderBy('nama')->get(),
            'obatList' => Obat::orderBy('nama')->get(),
            'awal' => $awal,
            'terkunci' => $terkunci,
            'resepTerkunci' => $resepTerkunci,
            'sudahDiperiksa' => $kunjungan->status === 'Diperiksa',
        ]);
    }

    public function simpan(Request $r, Kunjungan $kunjungan, PemeriksaanService $svc)
    {
        $this->milikSaya($kunjungan);
        $r->validate([
            'hasil_pemeriksaan' => 'required|string|max:3000',
            'catatan_tambahan' => 'nullable|string|max:2000',
            'diagnosis' => 'required|array|min:1',
            'diagnosis.*.diagnosis_id' => 'required|exists:diagnosis,id',
            'tindakan' => 'nullable|array',
            'obat' => 'nullable|array',
            'alasan_perubahan' => 'nullable|string|max:200',
        ], ['diagnosis.required' => 'Minimal satu diagnosis harus dicatat.', 'diagnosis.*.diagnosis_id.required' => 'Pilih diagnosis pada setiap baris.']);

        return $this->aksi(
            fn () => $svc->simpan($kunjungan, $r->all(), auth()->id()),
            'Pemeriksaan tersimpan. Pasien dapat melanjutkan ke kasir.',
            route('antrean.index')
        );
    }
}
