@extends('layouts.app')
@section('title', 'Kehadiran dokter')
@section('judul', 'Kehadiran dokter')
@section('sub', 'Jadwal praktik adalah rencana. Kehadiran adalah fakta pada tanggal tersebut. Ubah status di sini bila dokter berhalangan.')
@section('content')
<form method="GET" class="mb-6 flex items-end gap-2">
    <div><label class="label">Tanggal</label><input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" class="input" onchange="this.form.submit()"></div>
    <div class="pb-2 text-sm text-muted">{{ tgl($tanggal, 'dddd') }}</div>
</form>

@if ($dokterList->isEmpty())
    <div class="card p-8 text-center text-muted">Tidak ada dokter berjadwal pada hari {{ tgl($tanggal, 'dddd') }}.</div>
@endif

<div class="space-y-5">
@foreach ($dokterList as $d)
    @php $absen = $d->status_hari === 'Tidak Hadir'; $info = $terdampak[$d->id] ?? null; @endphp
    <section class="card {{ $absen ? 'border-rose-300' : '' }}">
        <div class="card-h flex-wrap">
            <div>
                <h2 class="font-display font-bold text-lg flex items-center gap-2">{{ $d->nama }} <x-badge :s="$d->status_hari" /></h2>
                <p class="text-sm text-muted">{{ $d->spesialisasi }} · {{ jam($d->jadwal_hari?->jam_mulai) }}–{{ jam($d->jadwal_hari?->jam_selesai) }} · {{ $d->jumlah_antrean }} pasien aktif</p>
            </div>
            <form method="POST" action="{{ route('kehadiran.update') }}" class="flex flex-wrap items-center gap-2">@csrf
                <input type="hidden" name="dokter_id" value="{{ $d->id }}"><input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
                @if ($absen)
                    <input type="hidden" name="status" value="Hadir"><button class="btn btn-ghost btn-sm">Tandai hadir</button>
                @else
                    <input type="hidden" name="status" value="Tidak Hadir"><input name="keterangan" class="input !w-48 !py-1.5" placeholder="Alasan (opsional)"><button class="btn btn-danger btn-sm">Tandai tidak hadir</button>
                @endif
            </form>
        </div>

        @if ($absen && $info)
            <div class="p-5">
                @if ($info['pasien']->isEmpty())
                    <p class="text-sm text-muted">Tidak ada pasien aktif yang perlu dipindahkan.</p>
                @else
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <p class="text-sm"><b>{{ $info['pasien']->count() }} pasien</b> sudah terdaftar dan harus dipindahkan ke dokter lain yang berjadwal hari ini.</p>
                        @if ($info['pengganti']->isNotEmpty())
                        <form method="POST" action="{{ route('kehadiran.pindah-semua') }}" class="flex items-center gap-2">@csrf
                            <input type="hidden" name="dokter_asal_id" value="{{ $d->id }}"><input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
                            <select name="dokter_tujuan_id" class="input !py-1.5">@foreach ($info['pengganti'] as $g)<option value="{{ $g->id }}">{{ $g->nama }} ({{ $g->jumlah_antrean }} antrean)</option>@endforeach</select>
                            <button class="btn btn-primary btn-sm"><x-icon name="swap" class="w-4 h-4" /> Pindahkan semua</button>
                        </form>
                        @endif
                    </div>
                    @if ($info['pengganti']->isEmpty())
                        <div class="rounded-lg bg-amber-50 border border-amber-200 px-3 py-2 text-sm text-amber-900 mb-3">Tidak ada dokter pengganti yang berjadwal dan hadir pada hari ini.</div>
                    @endif
                    <div class="divide-y divide-line border border-line rounded-xl">
                    @foreach ($info['pasien'] as $kj)
                        <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                            <div><div class="font-semibold">{{ $kj->pasien->nama }}</div><div class="text-xs text-muted">{{ $kj->kode }} · antrean {{ $kj->no_antrian }}</div></div>
                            @if ($info['pengganti']->isNotEmpty())
                            <form method="POST" action="{{ route('kunjungan.pindah', $kj) }}" class="flex items-center gap-2">@csrf
                                <select name="dokter_tujuan_id" class="input !py-1.5 !w-56">@foreach ($info['pengganti'] as $g)<option value="{{ $g->id }}">{{ $g->nama }}</option>@endforeach</select>
                                <button class="btn btn-ghost btn-sm">Pindahkan</button>
                            </form>
                            @endif
                        </div>
                    @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>
@endforeach
</div>
@endsection
