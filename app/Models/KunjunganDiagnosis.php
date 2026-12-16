<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KunjunganDiagnosis extends Model
{
    protected $table = 'kunjungan_diagnosis';
    protected $guarded = [];
    public $timestamps = false;

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function diagnosis()
    {
        return $this->belongsTo(Diagnosis::class);
    }
}
