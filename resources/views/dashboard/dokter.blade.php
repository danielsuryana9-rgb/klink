@extends('layouts.app')
@section('title', 'Beranda')
@section('judul', 'Halo, ' . auth()->user()->name)
@section('sub', $statusSaya === 'Hadir' ? 'Berikut antrean pasien Anda hari ini.' : 'Anda ditandai tidak hadir hari ini. Pasien Anda dipindahkan oleh petugas administrasi.')
@section('aksi')
    <a href="{{ route('antrean.index') }}" class="btn btn-primary"><x-icon name="stethoscope" class="w-4 h-4" /> Buka antrean</a>
@endsection
@section('content')
<div class="grid sm:grid-cols-3 gap-4 mb-8">
    <div class="card px-5 py-4"><div class="text-sm text-muted">Menunggu</div><div class="font-display font-extrabold text-4xl mt-1 text-brand-700">{{ $antrean->count() }}</div></div>
    <div class="card px-5 py-4"><div class="text-sm text-muted">Sudah diperiksa</div><div class="font-display font-extrabold text-4xl mt-1">{{ $selesaiHariIni }}</div></div>
    <div class="card px-5 py-4"><div class="text-sm text-muted">Status hari ini</div><div class="mt-2"><x-badge :s="$statusSaya" class="text-sm px-3 py-1" /></div></div>
</div>

<h2 class="font-display font-bold text-xl mb-4">Antrean Anda</h2>
<div class="grid md:grid-cols-2 gap-4 max-w-4xl">
    @forelse ($antrean as $i => $k)
        <div class="tiket {{ $i === 0 ? 'aktif' : '' }}">
            <div class="no">{{ str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="px-4 py-3 flex-1 min-w-0">
                <div class="font-semibold truncate">{{ $k->pasien->nama }}</div>
                <div class="text-xs text-muted mb-2">{{ $k->pasien->umur }} th · {{ $k->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                <form method="POST" action="{{ route('antrean.panggil', $k) }}">@csrf<button class="btn btn-primary btn-sm">Panggil & periksa</button></form>
            </div>
        </div>
    @empty
        <div class="card p-8 text-center text-muted md:col-span-2">Tidak ada pasien yang menunggu.</div>
    @endforelse
</div>
@endsection
