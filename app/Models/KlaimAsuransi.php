<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlaimAsuransi extends Model
{
    protected $table = 'klaim_asuransi';
    protected $guarded = [];
    protected $casts = ['tgl_klaim' => 'date:Y-m-d', 'diproses_at' => 'datetime'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function polis()
    {
        return $this->belongsTo(PolisAsuransi::class, 'polis_id');
    }

    public function detail()
    {
        return $this->hasMany(KlaimDetail::class, 'klaim_id');
    }
}
