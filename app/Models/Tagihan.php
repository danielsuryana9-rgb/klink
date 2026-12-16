<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $guarded = [];
    protected $casts = ['ditutup_at' => 'datetime'];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailTagihan::class)->orderBy('id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class)->orderBy('tanggal');
    }

    public function klaim()
    {
        return $this->hasMany(KlaimAsuransi::class)->orderBy('id');
    }

    public function isTerbuka(): bool
    {
        return $this->status === 'Terbuka';
    }

    /** Sisa yang masih harus dibayar pasien (tidak termasuk item yang menunggu klaim). */
    public function sisaPasien(): int
    {
        return (int) $this->detail->where('status_bayar', '!=', 'Menunggu Klaim')
            ->sum(fn ($d) => max(0, $d->ditanggung_pasien - $d->dibayar_pasien));
    }
}
