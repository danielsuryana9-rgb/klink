@extends('layouts.app')
@section('title', 'Kunjungan')
@section('judul', 'Daftar kunjungan')
@section('aksi')<a href="{{ route('pendaftaran.index') }}" class="btn btn-primary"><x-icon name="plus" class="w-4 h-4" /> Pendaftaran baru</a>@endsection
@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
    <div><label class="label">Tanggal</label><input type="date" name="tanggal" value="{{ $tanggal }}" class="input"></div>
    <div><label class="label">Status</label><select name="status" class="input"><option value="">Semua</option>@foreach (['Terdaftar', 'Dipindahkan', 'Diperiksa', 'Selesai', 'Batal'] as $s)<option @selected($status === $s)>{{ $s }}</option>@endforeach</select></div>
    <button class="btn btn-ghost">Terapkan</button>
</form>
<div class="card overflow-x-auto">
<table class="tbl">
    <thead><tr><th>Antrean</th><th>Kode</th><th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Status</th></tr></thead>
    <tbody>
    @forelse ($kunjungan as $k)
        <tr>
            <td class="font-display font-bold text-lg">{{ str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) }}</td>
            <td><a href="{{ route('kunjungan.show', $k) }}" class="font-semibold text-brand-700">{{ $k->kode }}</a></td>
            <td>{{ $k->pasien->nama }}</td><td>{{ $k->dokter->nama }}</td><td>{{ tgl($k->tanggal) }}</td><td><x-badge :s="$k->status" /></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-10">Tidak ada kunjungan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $kunjungan->links() }}
@endsection
