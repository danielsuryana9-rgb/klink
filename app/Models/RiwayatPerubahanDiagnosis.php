<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPerubahanDiagnosis extends Model
{
    protected $table = 'riwayat_perubahan_diagnosis';
    protected $guarded = [];
    protected $casts = ['waktu_ubah' => 'datetime', 'dampak_tagihan' => 'boolean'];

    public function pengubah()
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
