<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehadiranDokter extends Model
{
    protected $table = 'kehadiran_dokter';
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date:Y-m-d'];

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }
}
