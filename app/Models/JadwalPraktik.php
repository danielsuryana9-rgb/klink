<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPraktik extends Model
{
    protected $table = 'jadwal_praktik';
    protected $guarded = [];
    public $timestamps = false;

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }
}
