<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Resep bergantung pada Kunjungan (composition): 0..1 per kunjungan.
        Schema::create('resep', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kunjungan_id')->unique()->constrained('kunjungan')->cascadeOnDelete();
            $t->date('tanggal');
            $t->string('status', 10)->default('Dibuat'); // Dibuat | Ditebus | Batal
            $t->dateTime('ditebus_at')->nullable();
            $t->timestamps();
        });

        Schema::create('detail_resep', function (Blueprint $t) {
            $t->id();
            $t->foreignId('resep_id')->constrained('resep')->cascadeOnDelete();
            $t->foreignId('obat_id')->constrained('obat');
            $t->unsignedInteger('jumlah');
            $t->string('aturan_pakai');
            $t->string('ketersediaan', 20)->default('Tersedia'); // Tersedia | Tidak Tersedia
            $t->unsignedBigInteger('harga_saat_itu')->default(0);
            $t->boolean('ditebus')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_resep');
        Schema::dropIfExists('resep');
    }
};
