<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTagihan extends Model
{
    protected $table = 'detail_tagihan';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['ditunda' => 'boolean'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function klaimDetail()
    {
        return $this->hasMany(KlaimDetail::class);
    }

    public function sisaPasien(): int
    {
        return max(0, $this->ditanggung_pasien - $this->dibayar_pasien);
    }
}
