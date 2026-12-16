<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $guarded = [];
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'waktu_panggil' => 'datetime',
        'waktu_periksa' => 'datetime',
        'waktu_batal' => 'datetime',
    ];

    public const AKTIF = ['Terdaftar', 'Dipindahkan'];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'didaftarkan_oleh');
    }

    public function pemindahan()
    {
        return $this->hasMany(PemindahanPasien::class)->orderBy('waktu');
    }

    public function diagnosis()
    {
        return $this->hasMany(KunjunganDiagnosis::class);
    }

    public function tindakan()
    {
        return $this->hasMany(KunjunganTindakan::class);
    }

    public function riwayatDiagnosis()
    {
        return $this->hasMany(RiwayatPerubahanDiagnosis::class)->orderByDesc('waktu_ubah');
    }

    public function resep()
    {
        return $this->hasOne(Resep::class);
    }

    public function tagihan()
    {
        return $this->hasOne(Tagihan::class);
    }

    public function scopeAktif($q)
    {
        return $q->whereIn('status', self::AKTIF);
    }

    public function isAktif(): bool
    {
        return in_array($this->status, self::AKTIF, true);
    }
}
