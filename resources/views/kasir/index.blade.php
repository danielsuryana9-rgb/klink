@extends('layouts.app')
@section('title', 'Kasir')
@section('judul', 'Kasir & tagihan')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="inline-flex rounded-xl bg-white border border-line p-1">
        @foreach (['perlu' => 'Perlu tagihan', 'terbuka' => 'Tagihan terbuka', 'selesai' => 'Selesai'] as $v => $l)
            <a href="{{ route('kasir.index', ['tab' => $v]) }}" class="px-4 py-1.5 rounded-lg text-sm font-semibold {{ $tab === $v ? 'bg-pine text-white' : 'text-muted hover:text-ink' }}">{{ $l }}</a>
        @endforeach
    </div>
    <form method="GET" class="flex gap-2"><input type="hidden" name="tab" value="{{ $tab }}"><input name="q" value="{{ $q }}" class="input" placeholder="Nama / No. identitas"><button class="btn btn-ghost"><x-icon name="search" class="w-4 h-4" /></button></form>
</div>
<div class="card overflow-x-auto">
<table class="tbl">
    <thead><tr><th>Kunjungan</th><th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Resep</th><th>Tagihan</th><th></th></tr></thead>
    <tbody>
    @forelse ($rows as $k)
        <tr>
            <td class="font-semibold">{{ $k->kode }}</td><td>{{ $k->pasien->nama }}</td><td>{{ $k->dokter->nama }}</td><td>{{ tgl($k->tanggal) }}</td>
            <td>@if($k->resep)<x-badge :s="$k->resep->status" />@else<span class="text-muted">-</span>@endif</td>
            <td>@if($k->tagihan)<div class="flex items-center gap-2"><x-badge :s="$k->tagihan->status" /><span class="text-xs text-muted">{{ rupiah($k->tagihan->total_biaya) }}</span></div>@else<span class="text-muted">Belum dibuat</span>@endif</td>
            <td class="text-right"><a href="{{ route('kasir.show', $k) }}" class="btn btn-primary btn-sm">Buka</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-10">Tidak ada data pada tab ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $rows->links() }}
@endsection
