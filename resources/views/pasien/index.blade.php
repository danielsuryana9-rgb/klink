@extends('layouts.app')
@section('title', 'Pasien')
@section('judul', 'Pasien')
@section('sub', 'Cari berdasarkan nama atau nomor identitas.')
@section('aksi')<a href="{{ route('pasien.create') }}" class="btn btn-primary"><x-icon name="plus" class="w-4 h-4" /> Pasien baru</a>@endsection
@section('content')
<form method="GET" class="mb-4 flex gap-2 max-w-md">
    <input name="q" value="{{ $q }}" class="input" placeholder="Nama atau nomor identitas">
    <button class="btn btn-ghost"><x-icon name="search" class="w-4 h-4" /> Cari</button>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Pasien</th><th>No. identitas</th><th>Umur</th><th>Telepon</th><th>Kunjungan</th><th></th></tr></thead>
        <tbody>
        @forelse ($pasien as $p)
            <tr>
                <td><a href="{{ route('pasien.show', $p) }}" class="flex items-center gap-3 font-semibold hover:text-brand-700">
                    <span class="grid place-items-center w-9 h-9 rounded-full bg-brand-100 text-brand-800 text-xs font-bold">{{ $p->inisial }}</span>{{ $p->nama }}</a></td>
                <td>{{ $p->no_identitas }}</td>
                <td>{{ $p->umur }} th</td>
                <td>{{ $p->no_telp ?: '-' }}</td>
                <td>{{ $p->kunjungan_count }}×</td>
                <td class="text-right"><a href="{{ route('pasien.edit', $p) }}" class="btn btn-ghost btn-sm">Ubah</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-10">Pasien tidak ditemukan. <a class="text-brand-700 font-semibold" href="{{ route('pasien.create') }}">Buat data pasien baru</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $pasien->links() }}
@endsection
