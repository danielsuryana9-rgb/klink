<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KunjunganTindakan extends Model
{
    protected $table = 'kunjungan_tindakan';
    protected $guarded = [];
    public $timestamps = false;

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function tindakan()
    {
        return $this->belongsTo(Tindakan::class);
    }
}
