<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Petugas (Administrasi / Kasir) dan akun Dokter memakai tabel users + kolom role.
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('admin')->after('password'); // admin | dokter | kasir
            $t->unsignedBigInteger('dokter_id')->nullable()->after('role');
        });

        Schema::create('pasien', function (Blueprint $t) {
            $t->id();
            $t->string('no_identitas', 30)->unique();
            $t->string('nama', 120);
            $t->string('jenis_kelamin', 1); // L | P
            $t->date('tgl_lahir');
            $t->text('alamat')->nullable();
            $t->string('no_telp', 20)->nullable();
            $t->text('alergi')->nullable();
            $t->timestamps();
        });

        Schema::create('dokter', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 120);
            $t->string('spesialisasi', 80);
            $t->unsignedBigInteger('tarif_konsultasi')->default(0);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        Schema::create('jadwal_praktik', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dokter_id')->constrained('dokter')->cascadeOnDelete();
            $t->unsignedTinyInteger('hari'); // 1 = Senin ... 7 = Minggu
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->unique(['dokter_id', 'hari']);
        });

        // Jadwal = rencana mingguan. Kehadiran = fakta per tanggal.
        Schema::create('kehadiran_dokter', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dokter_id')->constrained('dokter')->cascadeOnDelete();
            $t->date('tanggal');
            $t->string('status', 20)->default('Hadir'); // Hadir | Tidak Hadir
            $t->string('keterangan')->nullable();
            $t->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['dokter_id', 'tanggal']);
        });

        Schema::create('diagnosis', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama', 160);
            $t->timestamps();
        });

        Schema::create('tindakan', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama', 160);
            $t->unsignedBigInteger('tarif')->default(0);
            $t->boolean('ditanggung_asuransi')->default(true);
            $t->timestamps();
        });

        Schema::create('obat', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama', 120);
            $t->string('satuan', 20);
            $t->unsignedBigInteger('harga')->default(0);
            $t->integer('stok')->default(0);
            $t->timestamps();
        });

        Schema::create('perusahaan_asuransi', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 120);
            $t->string('kontak', 120)->nullable();
            $t->timestamps();
        });

        // Satu pasien boleh punya dua polis (Primer + Sekunder).
        Schema::create('polis_asuransi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $t->foreignId('perusahaan_asuransi_id')->constrained('perusahaan_asuransi');
            $t->string('no_polis', 40);
            $t->string('prioritas', 10)->default('Primer'); // Primer | Sekunder
            $t->unsignedTinyInteger('persen_tanggungan')->default(80);
            $t->unsignedBigInteger('plafon')->nullable(); // batas per kunjungan
            $t->string('menanggung')->default('Daftar,Periksa,Tindakan,Obat');
            $t->date('berlaku_sampai')->nullable();
            $t->boolean('aktif')->default(true);
            $t->timestamps();
            $t->unique(['pasien_id', 'prioritas']);
        });
    }

    public function down(): void
    {
        foreach (['polis_asuransi', 'perusahaan_asuransi', 'obat', 'tindakan', 'diagnosis', 'kehadiran_dokter', 'jadwal_praktik', 'dokter', 'pasien'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role', 'dokter_id']);
        });
    }
};
