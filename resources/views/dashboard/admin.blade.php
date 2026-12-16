@extends('layouts.app')
@section('title', 'Beranda')
@section('judul', 'Selamat bekerja, ' . explode(' ', auth()->user()->name)[0])
@section('sub', 'Ringkasan klinik hari ini. Nomor yang berdenyut adalah pasien berikutnya pada tiap dokter.')
@section('aksi')
    <a href="{{ route('pendaftaran.index') }}" class="btn btn-primary"><x-icon name="plus" class="w-4 h-4" /> Daftarkan pasien</a>
    <a href="{{ route('kehadiran.index') }}" class="btn btn-ghost"><x-icon name="swap" class="w-4 h-4" /> Kehadiran dokter</a>
@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach ([['Terdaftar hari ini', $stat['terdaftar'], 'text-ink'], ['Menunggu dipanggil', $stat['menunggu'], 'text-brand-700'], ['Sudah diperiksa', $stat['diperiksa'], 'text-ink'], ['Dokter tidak hadir', $stat['tidakHadir'], $stat['tidakHadir'] ? 'text-rose-600' : 'text-ink']] as [$label, $nilai, $warna])
        <div class="card px-5 py-4">
            <div class="text-sm text-muted">{{ $label }}</div>
            <div class="font-display font-extrabold text-4xl mt-1 {{ $warna }}">{{ $nilai }}</div>
        </div>
    @endforeach
</div>

@if ($stat['tidakHadir'])
    <div class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
        <span class="flex items-center gap-2"><x-icon name="alert" class="w-5 h-5" /> Ada dokter yang tidak hadir. Pasien yang sudah terdaftar perlu dipindahkan.</span>
        <a href="{{ route('kehadiran.index') }}" class="btn btn-danger btn-sm">Pindahkan pasien</a>
    </div>
@endif

<h2 class="font-display font-bold text-xl mb-4">Papan antrean hari ini</h2>
@include('partials.board')
@endsection
