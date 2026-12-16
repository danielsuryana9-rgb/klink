<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlaimDetail extends Model
{
    protected $table = 'klaim_detail';
    protected $guarded = [];
    public $timestamps = false;

    public function klaim()
    {
        return $this->belongsTo(KlaimAsuransi::class, 'klaim_id');
    }

    public function detailTagihan()
    {
        return $this->belongsTo(DetailTagihan::class);
    }
}
