<?php

namespace App\Services;

use App\Models\Dokter;
use App\Models\KehadiranDokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\PemindahanPasien;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PendaftaranService
{
    /** Dokter yang punya jadwal pada tanggal tersebut (hadir maupun tidak). */
    public function dokterBerjadwal($tanggal): Collection
    {
        $tanggal = Carbon::parse($tanggal);

        return Dokter::where('aktif', true)
            ->whereHas('jadwal', fn ($q) => $q->where('hari', $tanggal->dayOfWeekIso))
            ->orderBy('nama')
            ->get()
            ->each(function (Dokter $d) use ($tanggal) {
                $d->setAttribute('status_hari', $d->statusPada($tanggal));
                $d->setAttribute('jadwal_hari', $d->jadwalPada($tanggal));
                $d->setAttribute('jumlah_antrean', Kunjungan::where('dokter_id', $d->id)
                    ->whereDate('tanggal', $tanggal->toDateString())->aktif()->count());
            });
    }

    /** Dokter pengganti: berjadwal pada hari itu, berstatus Hadir, bukan dokter asal. */
    public function kandidatPengganti(Dokter $asal, $tanggal): Collection
    {
        return $this->dokterBerjadwal($tanggal)
            ->filter(fn ($d) => $d->id !== $asal->id && $d->status_hari === 'Hadir')
            ->values();
    }

    public function daftar(Pasien $pasien, int $dokterId, $tanggal, ?int $userId, string $keluhan): Kunjungan
    {
        $tanggal = Carbon::parse($tanggal)->startOfDay();
        $dokter = Dokter::findOrFail($dokterId);
        $keluhan = trim($keluhan);

        if ($keluhan === '') {
            throw new DomainException('Keluhan pasien harus dicatat saat pendaftaran.');
        }

        if ($tanggal->lt(Carbon::today())) {
            throw new DomainException('Tanggal kunjungan tidak boleh sebelum hari ini.');
        }
        if (! $dokter->punyaJadwalPada($tanggal)) {
            throw new DomainException("{$dokter->nama} tidak memiliki jadwal praktik pada hari " . tgl($tanggal, 'dddd') . '.');
        }
        if ($dokter->statusPada($tanggal) === 'Tidak Hadir') {
            throw new DomainException("{$dokter->nama} tidak hadir pada tanggal tersebut. Pilih dokter lain yang berjadwal.");
        }

        $sudah = Kunjungan::where('pasien_id', $pasien->id)->where('dokter_id', $dokter->id)
            ->whereDate('tanggal', $tanggal->toDateString())->aktif()->exists();
        if ($sudah) {
            throw new DomainException("{$pasien->nama} sudah terdaftar ke {$dokter->nama} pada tanggal tersebut.");
        }

        return DB::transaction(function () use ($pasien, $dokter, $tanggal, $userId, $keluhan) {
            $urut = Kunjungan::whereDate('tanggal', $tanggal->toDateString())->count() + 1;

            return Kunjungan::create([
                'kode' => 'KJ' . $tanggal->format('ymd') . '-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT),
                'pasien_id' => $pasien->id,
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggal->toDateString(),
                'no_antrian' => $this->noAntrianBerikut($dokter->id, $tanggal),
                'status' => 'Terdaftar',
                'keluhan' => $keluhan,
                'didaftarkan_oleh' => $userId,
            ]);
        });
    }

    public function batal(Kunjungan $kunjungan, string $alasan): void
    {
        if (! $kunjungan->isAktif()) {
            throw new DomainException('Hanya kunjungan yang belum diperiksa yang bisa dibatalkan.');
        }

        // Kondisi khusus #5: status Batal + alasan + waktu batal. Tidak ada tagihan dibuat.
        $kunjungan->update([
            'status' => 'Batal',
            'alasan_batal' => $alasan,
            'waktu_batal' => now(),
        ]);
    }

    public function ubahKehadiran(Dokter $dokter, $tanggal, string $status, ?string $keterangan, ?int $userId): void
    {
        $tanggal = Carbon::parse($tanggal);

        if (! $dokter->punyaJadwalPada($tanggal)) {
            throw new DomainException("{$dokter->nama} tidak memiliki jadwal pada tanggal tersebut.");
        }

        KehadiranDokter::updateOrCreate(
            ['dokter_id' => $dokter->id, 'tanggal' => $tanggal->toDateString()],
            ['status' => $status, 'keterangan' => $keterangan, 'diubah_oleh' => $userId]
        );
    }

    /** Kunjungan aktif milik dokter pada tanggal tertentu. */
    public function kunjunganTerdampak(Dokter $dokter, $tanggal): Collection
    {
        return Kunjungan::with('pasien')
            ->where('dokter_id', $dokter->id)
            ->whereDate('tanggal', Carbon::parse($tanggal)->toDateString())
            ->aktif()->orderBy('no_antrian')->get();
    }

    public function pindahkan(Kunjungan $kunjungan, int $dokterTujuanId, ?string $alasan, ?int $userId): void
    {
        if (! $kunjungan->isAktif()) {
            throw new DomainException('Kunjungan ini sudah tidak bisa dipindahkan.');
        }

        $asal = $kunjungan->dokter;
        $tujuan = Dokter::findOrFail($dokterTujuanId);
        $tanggal = Carbon::parse($kunjungan->tanggal);

        if ($tujuan->id === $asal->id) {
            throw new DomainException('Dokter tujuan harus berbeda dari dokter asal.');
        }
        if (! $tujuan->punyaJadwalPada($tanggal)) {
            throw new DomainException("{$tujuan->nama} tidak berjadwal pada tanggal kunjungan.");
        }
        if ($tujuan->statusPada($tanggal) !== 'Hadir') {
            throw new DomainException("{$tujuan->nama} juga tidak hadir pada tanggal tersebut.");
        }
        $bentrok = Kunjungan::where('pasien_id', $kunjungan->pasien_id)->where('dokter_id', $tujuan->id)
            ->whereDate('tanggal', $tanggal->toDateString())->aktif()->where('id', '!=', $kunjungan->id)->exists();
        if ($bentrok) {
            throw new DomainException("Pasien sudah punya antrean aktif di {$tujuan->nama} pada tanggal ini.");
        }

        $alasan = $alasan ?: ($asal->statusPada($tanggal) === 'Tidak Hadir'
            ? "{$asal->nama} tidak hadir"
            : 'Dipindahkan oleh petugas');

        DB::transaction(function () use ($kunjungan, $asal, $tujuan, $tanggal, $alasan, $userId) {
            // Kondisi khusus #1: pemindahan wajib dicatat.
            PemindahanPasien::create([
                'kunjungan_id' => $kunjungan->id,
                'dokter_asal_id' => $asal->id,
                'dokter_tujuan_id' => $tujuan->id,
                'waktu' => now(),
                'alasan' => $alasan,
                'dicatat_oleh' => $userId,
            ]);

            $kunjungan->update([
                'dokter_id' => $tujuan->id,
                'status' => 'Dipindahkan',
                'no_antrian' => $this->noAntrianBerikut($tujuan->id, $tanggal),
            ]);
        });
    }

    public function pindahkanSemua(Dokter $asal, $tanggal, int $tujuanId, ?int $userId): int
    {
        return DB::transaction(function () use ($asal, $tanggal, $tujuanId, $userId) {
            $daftar = $this->kunjunganTerdampak($asal, $tanggal);
            if ($daftar->isEmpty()) {
                throw new DomainException('Tidak ada pasien aktif yang perlu dipindahkan.');
            }
            foreach ($daftar as $k) {
                $this->pindahkan($k, $tujuanId, null, $userId);
            }

            return $daftar->count();
        });
    }

    private function noAntrianBerikut(int $dokterId, Carbon $tanggal): int
    {
        return (int) Kunjungan::where('dokter_id', $dokterId)
            ->whereDate('tanggal', $tanggal->toDateString())->max('no_antrian') + 1;
    }
}
