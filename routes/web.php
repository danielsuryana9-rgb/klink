<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ---- Petugas Administrasi ----
    Route::middleware('role:admin')->group(function () {
        Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
        Route::get('/pasien/baru', [PasienController::class, 'create'])->name('pasien.create');
        Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
        Route::get('/pasien/{pasien}/ubah', [PasienController::class, 'edit'])->whereNumber('pasien')->name('pasien.edit');
        Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->whereNumber('pasien')->name('pasien.update');
        Route::post('/pasien/{pasien}/polis', [PasienController::class, 'simpanPolis'])->name('polis.store');
        Route::delete('/polis/{polis}', [PasienController::class, 'hapusPolis'])->name('polis.destroy');

        Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

        Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
        Route::post('/kunjungan/{kunjungan}/batal', [KunjunganController::class, 'batal'])->name('kunjungan.batal');

        Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
        Route::post('/kehadiran', [KehadiranController::class, 'update'])->name('kehadiran.update');
        Route::post('/kehadiran/pindah-semua', [KehadiranController::class, 'pindahSemua'])->name('kehadiran.pindah-semua');
        Route::post('/kunjungan/{kunjungan}/pindah', [KehadiranController::class, 'pindah'])->name('kunjungan.pindah');

        Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
        Route::get('/dokter/baru', [DokterController::class, 'create'])->name('dokter.create');
        Route::post('/dokter', [DokterController::class, 'store'])->name('dokter.store');
        Route::get('/dokter/{dokter}/ubah', [DokterController::class, 'edit'])->name('dokter.edit');
        Route::put('/dokter/{dokter}', [DokterController::class, 'update'])->name('dokter.update');

        Route::prefix('master/{jenis}')->where(['jenis' => 'obat|tindakan|diagnosis|asuransi'])->group(function () {
            Route::get('/', [MasterController::class, 'index'])->name('master.index');
            Route::get('/baru', [MasterController::class, 'create'])->name('master.create');
            Route::post('/', [MasterController::class, 'store'])->name('master.store');
            Route::get('/{id}/ubah', [MasterController::class, 'edit'])->whereNumber('id')->name('master.edit');
            Route::put('/{id}', [MasterController::class, 'update'])->whereNumber('id')->name('master.update');
            Route::delete('/{id}', [MasterController::class, 'destroy'])->whereNumber('id')->name('master.destroy');
        });
    });

    // ---- Dokter ----
    Route::middleware('role:dokter')->group(function () {
        Route::get('/antrean', [PemeriksaanController::class, 'antrean'])->name('antrean.index');
        Route::post('/antrean/{kunjungan}/panggil', [PemeriksaanController::class, 'panggil'])->name('antrean.panggil');
        Route::get('/pemeriksaan/{kunjungan}', [PemeriksaanController::class, 'form'])->name('pemeriksaan.form');
        Route::post('/pemeriksaan/{kunjungan}', [PemeriksaanController::class, 'simpan'])->name('pemeriksaan.simpan');
    });

    // ---- Petugas Kasir ----
    Route::middleware('role:kasir')->prefix('kasir')->group(function () {
        Route::get('/', [KasirController::class, 'index'])->name('kasir.index');
        Route::post('/klaim/{klaim}/proses', [KasirController::class, 'prosesKlaim'])->name('kasir.klaim.proses');
        Route::get('/{kunjungan}', [KasirController::class, 'show'])->name('kasir.show');
        Route::post('/{kunjungan}/tagihan', [KasirController::class, 'buat'])->name('kasir.buat');
        Route::post('/{kunjungan}/tebus', [KasirController::class, 'tebus'])->name('kasir.tebus');
        Route::post('/{kunjungan}/batal-resep', [KasirController::class, 'batalResep'])->name('kasir.batal-resep');
        Route::post('/{kunjungan}/bayar', [KasirController::class, 'bayar'])->name('kasir.bayar');
        Route::post('/{kunjungan}/tunda', [KasirController::class, 'tunda'])->name('kasir.tunda');
        Route::post('/{kunjungan}/klaim', [KasirController::class, 'ajukanKlaim'])->name('kasir.klaim.ajukan');
        Route::post('/{kunjungan}/tutup', [KasirController::class, 'tutup'])->name('kasir.tutup');
    });

    // ---- Dapat dilihat semua peran ----
    Route::get('/pasien/{pasien}', [PasienController::class, 'show'])->whereNumber('pasien')->name('pasien.show');
    Route::get('/kunjungan/{kunjungan}', [KunjunganController::class, 'show'])->whereNumber('kunjungan')->name('kunjungan.show');
});
