<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';
    protected $guarded = [];
    protected $casts = ['aktif' => 'boolean'];

    public function jadwal()
    {
        return $this->hasMany(JadwalPraktik::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranDokter::class);
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    /** Status kehadiran pada tanggal tertentu. Tanpa catatan berarti Hadir. */
    public function statusPada($tanggal): string
    {
        return KehadiranDokter::where('dokter_id', $this->id)
            ->whereDate('tanggal', Carbon::parse($tanggal)->toDateString())
            ->value('status') ?? 'Hadir';
    }

    public function punyaJadwalPada($tanggal): bool
    {
        return $this->jadwal()->where('hari', Carbon::parse($tanggal)->dayOfWeekIso)->exists();
    }

    public function jadwalPada($tanggal): ?JadwalPraktik
    {
        return $this->jadwal()->where('hari', Carbon::parse($tanggal)->dayOfWeekIso)->first();
    }
}
