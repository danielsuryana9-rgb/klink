<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';
    protected $guarded = [];
    protected $casts = ['tgl_lahir' => 'date:Y-m-d'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function polis()
    {
        return $this->hasMany(PolisAsuransi::class);
    }

    public function getUmurAttribute(): ?int
    {
        return $this->tgl_lahir ? $this->tgl_lahir->age : null;
    }

    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama));
        $i = mb_substr($kata[0] ?? '', 0, 1);
        if (count($kata) > 1) {
            $i .= mb_substr(end($kata), 0, 1);
        }

        return mb_strtoupper($i);
    }
}
