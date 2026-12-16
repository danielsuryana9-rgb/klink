<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kunjungan = pusat proses. Satu pasien bisa banyak kunjungan.
        Schema::create('kunjungan', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 30)->unique();
            $t->foreignId('pasien_id')->constrained('pasien');
            $t->foreignId('dokter_id')->constrained('dokter');
            $t->date('tanggal');
            $t->unsignedInteger('no_antrian');
            // Terdaftar | Dipindahkan | Diperiksa | Selesai | Batal
            $t->string('status', 20)->default('Terdaftar');
            $t->text('keluhan')->nullable();
            $t->text('hasil_pemeriksaan')->nullable();
            $t->text('catatan_tambahan')->nullable();
            $t->dateTime('waktu_panggil')->nullable();
            $t->dateTime('waktu_periksa')->nullable();
            $t->string('alasan_batal')->nullable();
            $t->dateTime('waktu_batal')->nullable();
            $t->foreignId('didaftarkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['tanggal', 'dokter_id']);
        });

        // Setiap pemindahan pasien antar dokter dicatat.
        Schema::create('pemindahan_pasien', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kunjungan_id')->constrained('kunjungan')->cascadeOnDelete();
            $t->foreignId('dokter_asal_id')->constrained('dokter');
            $t->foreignId('dokter_tujuan_id')->constrained('dokter');
            $t->dateTime('waktu');
            $t->string('alasan');
            $t->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        // Banyak diagnosis per kunjungan (many-to-many dengan atribut).
        Schema::create('kunjungan_diagnosis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kunjungan_id')->constrained('kunjungan')->cascadeOnDelete();
            $t->foreignId('diagnosis_id')->constrained('diagnosis');
            $t->string('jenis', 10)->default('Utama'); // Utama | Sekunder
            $t->string('catatan')->nullable();
            $t->unique(['kunjungan_id', 'diagnosis_id']);
        });

        // Log audit perubahan diagnosis (kondisi khusus #6).
        Schema::create('riwayat_perubahan_diagnosis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kunjungan_id')->constrained('kunjungan')->cascadeOnDelete();
            $t->text('diagnosis_lama')->nullable();
            $t->text('diagnosis_baru')->nullable();
            $t->string('alasan');
            $t->boolean('dampak_tagihan')->default(false);
            $t->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('waktu_ubah');
            $t->timestamps();
        });

        // Banyak tindakan per kunjungan; tarif disimpan saat itu (snapshot).
        Schema::create('kunjungan_tindakan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kunjungan_id')->constrained('kunjungan')->cascadeOnDelete();
            $t->foreignId('tindakan_id')->constrained('tindakan');
            $t->unsignedInteger('jumlah')->default(1);
            $t->unsignedBigInteger('tarif_saat_itu');
            $t->unique(['kunjungan_id', 'tindakan_id']);
        });
    }

    public function down(): void
    {
        foreach (['kunjungan_tindakan', 'riwayat_perubahan_diagnosis', 'kunjungan_diagnosis', 'pemindahan_pasien', 'kunjungan'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
