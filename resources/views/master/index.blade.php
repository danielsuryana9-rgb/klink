@extends('layouts.app')
@section('title', $def['judul'])
@section('judul', $def['judul'])
@section('sub', $def['desk'])
@section('aksi')<a href="{{ route('master.create', $jenis) }}" class="btn btn-primary"><x-icon name="plus" class="w-4 h-4" /> Tambah</a>@endsection
@section('content')
@php $label = collect($def['fields'])->mapWithKeys(fn ($f) => [$f[0] => $f[1]]); @endphp
<form method="GET" class="mb-4 flex gap-2 max-w-md"><input name="q" value="{{ $q }}" class="input" placeholder="Cari {{ strtolower($def['judul']) }}"><button class="btn btn-ghost"><x-icon name="search" class="w-4 h-4" /> Cari</button></form>
<div class="card overflow-x-auto">
<table class="tbl">
    <thead><tr>@foreach ($def['kolom'] as $c)<th>{{ $label[explode(':', $c)[0]] ?? $c }}</th>@endforeach<th></th></tr></thead>
    <tbody>
    @forelse ($rows as $r)
        <tr>
            @foreach ($def['kolom'] as $c)
                @php [$f, $fmt] = array_pad(explode(':', $c), 2, null); $v = $r->{$f}; @endphp
                <td>
                    @if ($fmt === 'rp'){{ rupiah($v) }}
                    @elseif ($fmt === 'stok')<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $v <= 0 ? 'bg-rose-100 text-rose-700' : ($v < 20 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">{{ $v }}{{ $v <= 0 ? ' · habis' : '' }}</span>
                    @elseif ($fmt === 'bool'){!! $v ? '<span class="text-emerald-700 font-semibold">Ya</span>' : '<span class="text-rose-700 font-semibold">Tidak</span>' !!}
                    @else {{ $v ?: "-" }} @endif
                </td>
            @endforeach
            <td class="text-right whitespace-nowrap">
                <a href="{{ route('master.edit', ['jenis' => $jenis, 'id' => $r->id]) }}" class="btn btn-ghost btn-sm">Ubah</a>
                <form method="POST" action="{{ route('master.destroy', ['jenis' => $jenis, 'id' => $r->id]) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="{{ count($def['kolom']) + 1 }}" class="text-center text-muted py-10">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $rows->links() }}
@endsection
