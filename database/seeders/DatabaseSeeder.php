<?php

namespace Database\Seeders;

use App\Models\Diagnosis;
use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\PerusahaanAsuransi;
use App\Models\Tindakan;
use App\Models\User;
use App\Services\PendaftaranService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Dokter + jadwal (setiap hari ada minimal 2 dokter berjadwal) ----------
        $dokterData = [
            ['dr. Rahma Wulandari', 'Dokter Umum', 75000, [1, 2, 3, 4, 5], '07:30', '12:00'],
            ['dr. Bagas Prasetyo', 'Dokter Umum', 75000, [3, 4, 5, 6, 7], '13:00', '20:00'],
            ['dr. Citra Lestari, Sp.A', 'Spesialis Anak', 150000, [1, 3, 5], '09:00', '15:00'],
            ['dr. Dimas Hartono, Sp.PD', 'Spesialis Penyakit Dalam', 180000, [2, 4, 6], '09:00', '15:00'],
            ['dr. Eka Nurmala, Sp.KK', 'Spesialis Kulit & Kelamin', 160000, [1, 2, 6, 7], '10:00', '16:00'],
            ['dr. Fajar Ramadhan', 'Dokter Umum', 75000, [1, 2, 6, 7], '08:00', '14:00'],
        ];
        foreach ($dokterData as $i => [$nama, $spes, $tarif, $hari, $mulai, $selesai]) {
            $d = Dokter::create(['nama' => $nama, 'spesialisasi' => $spes, 'tarif_konsultasi' => $tarif, 'aktif' => true]);
            foreach ($hari as $h) {
                $d->jadwal()->create(['hari' => $h, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai]);
            }
            User::create(['name' => $nama, 'email' => 'dokter' . ($i + 1) . '@klinik.test', 'password' => 'password', 'role' => 'dokter', 'dokter_id' => $d->id]);
        }

        // ---------- Petugas ----------
        User::create(['name' => 'Sinta Maharani', 'email' => 'admin@klinik.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Hendra Kusuma', 'email' => 'kasir@klinik.test', 'password' => 'password', 'role' => 'kasir']);

        // ---------- Diagnosis ----------
        foreach ([
            ['J00', 'Nasofaringitis akut (common cold)'], ['J06.9', 'Infeksi saluran napas atas akut'], ['K29.7', 'Gastritis'],
            ['I10', 'Hipertensi esensial'], ['E11.9', 'Diabetes melitus tipe 2'], ['A09', 'Diare dan gastroenteritis'],
            ['R51', 'Sakit kepala'], ['J45.9', 'Asma'], ['L30.9', 'Dermatitis'], ['M54.5', 'Nyeri punggung bawah'],
            ['R50.9', 'Demam'], ['B35.4', 'Tinea corporis (kurap)'],
        ] as [$kode, $nama]) {
            Diagnosis::create(compact('kode', 'nama'));
        }

        // ---------- Tindakan (dua di antaranya tidak ditanggung asuransi) ----------
        foreach ([
            ['TDK001', 'Injeksi / suntik', 35000, true], ['TDK002', 'Nebulizer', 85000, true], ['TDK003', 'Jahit luka (per jahitan)', 40000, true],
            ['TDK004', 'Cek gula darah', 25000, true], ['TDK005', 'EKG', 120000, true], ['TDK006', 'Perawatan luka', 60000, true],
            ['TDK007', 'Peeling kimia (estetik)', 250000, false], ['TDK008', 'Cuci telinga (serumen)', 70000, false],
        ] as [$kode, $nama, $tarif, $asr]) {
            Tindakan::create(['kode' => $kode, 'nama' => $nama, 'tarif' => $tarif, 'ditanggung_asuransi' => $asr]);
        }

        // ---------- Obat (Amoxicillin sengaja stok 0 untuk demo kondisi khusus #2) ----------
        foreach ([
            ['OBT001', 'Paracetamol 500 mg', 'tablet', 1500, 300], ['OBT002', 'Amoxicillin 500 mg', 'kapsul', 3500, 0],
            ['OBT003', 'Cetirizine 10 mg', 'tablet', 2500, 120], ['OBT004', 'Omeprazole 20 mg', 'kapsul', 4000, 90],
            ['OBT005', 'Antasida DOEN', 'tablet', 1000, 200], ['OBT006', 'Amlodipine 5 mg', 'tablet', 2800, 150],
            ['OBT007', 'Metformin 500 mg', 'tablet', 1800, 180], ['OBT008', 'Salbutamol 2 mg', 'tablet', 1200, 8],
            ['OBT009', 'Hidrokortison krim 2,5%', 'tube', 22000, 25], ['OBT010', 'Oralit', 'sachet', 3000, 60],
            ['OBT011', 'Vitamin C 500 mg', 'tablet', 1200, 400], ['OBT012', 'Ambroxol 30 mg', 'tablet', 1800, 100],
        ] as [$kode, $nama, $satuan, $harga, $stok]) {
            Obat::create(compact('kode', 'nama', 'satuan', 'harga', 'stok'));
        }

        // ---------- Asuransi ----------
        $bpjs = PerusahaanAsuransi::create(['nama' => 'Jaminan Kesehatan Nasional', 'kontak' => '165']);
        $pru = PerusahaanAsuransi::create(['nama' => 'Prima Sehat Asuransi', 'kontak' => '(021) 5000-100']);
        $mand = PerusahaanAsuransi::create(['nama' => 'Mandala Health', 'kontak' => '(021) 5000-200']);

        // ---------- Pasien ----------
        $pasien = [];
        foreach ([
            ['3571010101900001', 'Dewi Lestari', 'P', '1990-01-01', 'Jl. Dhoho No. 12, Kediri', '081234560001', 'Penisilin'],
            ['3571010202850002', 'Budi Santoso', 'L', '1985-02-02', 'Jl. Brawijaya No. 5, Kediri', '081234560002', null],
            ['3571010303010003', 'Sari Rahayu', 'P', '2001-03-03', 'Jl. Veteran No. 20, Kediri', '081234560003', null],
            ['3571010404750004', 'Agus Wijaya', 'L', '1975-04-04', 'Jl. Sudirman No. 8, Kediri', '081234560004', 'Seafood'],
            ['3571010505150005', 'Alya Putri', 'P', '2015-05-05', 'Jl. Pattimura No. 3, Kediri', '081234560005', null],
            ['3571010606880006', 'Rizky Pratama', 'L', '1988-06-06', 'Jl. Ahmad Yani No. 31, Kediri', '081234560006', null],
            ['3571010707700007', 'Siti Aminah', 'P', '1970-07-07', 'Jl. Pemuda No. 14, Kediri', '081234560007', null],
            ['3571010808950008', 'Doni Kurniawan', 'L', '1995-08-08', 'Jl. Hayam Wuruk No. 9, Kediri', '081234560008', null],
        ] as [$nik, $nama, $jk, $lahir, $alamat, $telp, $alergi]) {
            $pasien[$nik] = Pasien::create(['no_identitas' => $nik, 'nama' => $nama, 'jenis_kelamin' => $jk, 'tgl_lahir' => $lahir, 'alamat' => $alamat, 'no_telp' => $telp, 'alergi' => $alergi]);
        }

        $semua = array_values($pasien);
        // Dewi: dua asuransi (kondisi khusus #3)
        $semua[0]->polis()->create(['perusahaan_asuransi_id' => $bpjs->id, 'no_polis' => 'JKN-0001-DL', 'prioritas' => 'Primer', 'persen_tanggungan' => 70, 'plafon' => 300000, 'menanggung' => 'Daftar,Periksa,Tindakan,Obat', 'berlaku_sampai' => '2030-12-31']);
        $semua[0]->polis()->create(['perusahaan_asuransi_id' => $pru->id, 'no_polis' => 'PSA-77821', 'prioritas' => 'Sekunder', 'persen_tanggungan' => 100, 'menanggung' => 'Periksa,Tindakan,Obat', 'berlaku_sampai' => '2030-12-31']);
        // Budi: satu asuransi
        $semua[1]->polis()->create(['perusahaan_asuransi_id' => $mand->id, 'no_polis' => 'MDL-55102', 'prioritas' => 'Primer', 'persen_tanggungan' => 80, 'menanggung' => 'Periksa,Tindakan,Obat', 'berlaku_sampai' => '2030-12-31']);
        // Agus: satu asuransi
        $semua[3]->polis()->create(['perusahaan_asuransi_id' => $pru->id, 'no_polis' => 'PSA-90311', 'prioritas' => 'Primer', 'persen_tanggungan' => 90, 'menanggung' => 'Daftar,Periksa,Tindakan,Obat', 'berlaku_sampai' => '2030-12-31']);

        // ---------- Kunjungan contoh hari ini ----------
        $svc = app(PendaftaranService::class);
        $admin = User::where('role', 'admin')->first();
        $hariIni = Carbon::today();
        $tersedia = $svc->dokterBerjadwal($hariIni)->values();

        if ($tersedia->count() >= 2) {
            $svc->daftar($semua[0], $tersedia[0]->id, $hariIni, $admin->id, 'Demam dan batuk sejak dua hari.');
            $svc->daftar($semua[1], $tersedia[0]->id, $hariIni, $admin->id, 'Nyeri tenggorokan sejak kemarin.');
            $svc->daftar($semua[2], $tersedia[0]->id, $hariIni, $admin->id, 'Sakit kepala dan badan terasa lemas.');
            $svc->daftar($semua[3], $tersedia[1]->id, $hariIni, $admin->id, 'Kontrol keluhan sebelumnya.');
            $svc->daftar($semua[4], $tersedia[1]->id, $hariIni, $admin->id, 'Ruam kulit terasa gatal sejak tiga hari.');
        }
    }
}
