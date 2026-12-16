<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $guarded = [];
    protected $casts = ['tanggal' => 'datetime'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function klaim()
    {
        return $this->belongsTo(KlaimAsuransi::class, 'klaim_id');
    }
}
