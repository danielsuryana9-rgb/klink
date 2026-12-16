<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemindahanPasien extends Model
{
    protected $table = 'pemindahan_pasien';
    protected $guarded = [];
    protected $casts = ['waktu' => 'datetime'];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function dokterAsal()
    {
        return $this->belongsTo(Dokter::class, 'dokter_asal_id');
    }

    public function dokterTujuan()
    {
        return $this->belongsTo(Dokter::class, 'dokter_tujuan_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
