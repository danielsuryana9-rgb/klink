<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date:Y-m-d', 'ditebus_at' => 'datetime'];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailResep::class);
    }
}
