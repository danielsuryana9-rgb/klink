<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolisAsuransi extends Model
{
    protected $table = 'polis_asuransi';
    protected $guarded = [];
    protected $casts = ['berlaku_sampai' => 'date:Y-m-d', 'aktif' => 'boolean'];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function perusahaan()
    {
        return $this->belongsTo(PerusahaanAsuransi::class, 'perusahaan_asuransi_id');
    }

    public function daftarMenanggung(): array
    {
        return array_values(array_filter(explode(',', (string) $this->menanggung)));
    }

    public function masihBerlaku(): bool
    {
        return $this->aktif && (! $this->berlaku_sampai || $this->berlaku_sampai->endOfDay()->isFuture());
    }
}
