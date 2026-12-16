@extends('layouts.app')
@section('title', 'Dokter')
@section('judul', 'Dokter & jadwal praktik')
@section('sub', 'Jadwal praktik adalah rencana mingguan. Kehadiran per tanggal diatur di menu Kehadiran dokter.')
@section('aksi')<a href="{{ route('dokter.create') }}" class="btn btn-primary"><x-icon name="plus" class="w-4 h-4" /> Dokter baru</a>@endsection
@section('content')
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
@foreach ($dokter as $d)
    <section class="card p-5 {{ $d->aktif ? '' : 'opacity-60' }}">
        <div class="flex items-start justify-between gap-2">
            <div><h2 class="font-display font-bold text-lg leading-tight">{{ $d->nama }}</h2><p class="text-sm text-muted">{{ $d->spesialisasi }} · {{ rupiah($d->tarif_konsultasi) }}</p></div>
            <a href="{{ route('dokter.edit', $d) }}" class="btn btn-ghost btn-sm">Ubah</a>
        </div>
        <div class="mt-4 grid grid-cols-7 gap-1 text-center">
            @foreach (config('klinik.hari') as $no => $nama)
                @php $j = $d->jadwal->firstWhere('hari', $no); @endphp
                <div class="rounded-lg py-1.5 {{ $j ? 'bg-brand-100 text-brand-800' : 'bg-paper text-slate-400' }}" title="{{ $j ? jam($j->jam_mulai) . '–' . jam($j->jam_selesai) : 'Libur' }}">
                    <div class="text-[11px] font-semibold">{{ mb_substr($nama, 0, 3) }}</div>
                    <div class="text-[10px]">{{ $j ? jam($j->jam_mulai) : '–' }}</div>
                </div>
            @endforeach
        </div>
        <p class="mt-3 text-xs text-muted">{{ $d->kunjungan_count }} kunjungan tercatat{{ $d->aktif ? '' : ' · nonaktif' }}</p>
    </section>
@endforeach
</div>
@endsection
