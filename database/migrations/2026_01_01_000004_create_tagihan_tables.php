<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kunjungan batal tidak punya tagihan, jadi relasinya 0..1.
        Schema::create('tagihan', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 30)->unique();
            $t->foreignId('kunjungan_id')->unique()->constrained('kunjungan')->cascadeOnDelete();
            $t->unsignedBigInteger('total_biaya')->default(0);
            $t->unsignedBigInteger('total_asuransi')->default(0);
            $t->unsignedBigInteger('total_pasien')->default(0);
            $t->string('status', 10)->default('Terbuka'); // Terbuka | Ditutup
            $t->unsignedInteger('revisi')->default(0);
            $t->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('ditutup_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('ditutup_at')->nullable();
            $t->timestamps();
        });

        // Biaya dipecah per komponen supaya klaim sebagian bisa dicatat per item.
        Schema::create('detail_tagihan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $t->string('jenis', 10); // Daftar | Periksa | Tindakan | Obat
            $t->unsignedBigInteger('ref_id')->nullable(); // kunjungan_tindakan.id / detail_resep.id
            $t->string('keterangan');
            $t->unsignedBigInteger('nominal');
            $t->unsignedBigInteger('ditanggung_asuransi')->default(0);
            $t->unsignedBigInteger('ditanggung_pasien')->default(0);
            $t->unsignedBigInteger('dibayar_pasien')->default(0);
            $t->boolean('ditunda')->default(false);
            // Belum Dibayar | Menunggu Klaim | Lunas | Belum Lunas
            $t->string('status_bayar', 20)->default('Belum Dibayar');
        });

        // Pembayaran: jenis Tunai atau Asuransi (subtipe).
        Schema::create('pembayaran', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $t->string('jenis', 10); // Tunai | Asuransi
            $t->unsignedBigInteger('jumlah');
            $t->dateTime('tanggal');
            $t->unsignedBigInteger('klaim_id')->nullable();
            $t->string('catatan')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('klaim_asuransi', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 30)->unique();
            $t->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $t->foreignId('polis_id')->constrained('polis_asuransi');
            $t->date('tgl_klaim');
            $t->unsignedBigInteger('jumlah_diajukan')->default(0);
            $t->unsignedBigInteger('jumlah_disetujui')->default(0);
            $t->string('status', 10)->default('Diajukan'); // Diajukan | Disetujui | Sebagian | Ditolak
            $t->string('catatan')->nullable();
            $t->dateTime('diproses_at')->nullable();
            $t->timestamps();
        });

        // Klaim <-> DetailTagihan (many-to-many): klaim hanya menanggung sebagian item.
        Schema::create('klaim_detail', function (Blueprint $t) {
            $t->id();
            $t->foreignId('klaim_id')->constrained('klaim_asuransi')->cascadeOnDelete();
            $t->foreignId('detail_tagihan_id')->constrained('detail_tagihan')->cascadeOnDelete();
            $t->unsignedBigInteger('jumlah_diajukan');
            $t->unsignedBigInteger('jumlah_disetujui')->default(0);
        });
    }

    public function down(): void
    {
        foreach (['klaim_detail', 'klaim_asuransi', 'pembayaran', 'detail_tagihan', 'tagihan'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
