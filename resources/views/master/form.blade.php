@extends('layouts.app')
@section('title', $def['judul'])
@section('judul', ($row->exists ? 'Ubah ' : 'Tambah ') . strtolower($def['judul']))
@section('content')
<form method="POST" action="{{ $row->exists ? route('master.update', ['jenis' => $jenis, 'id' => $row->id]) : route('master.store', $jenis) }}" class="card p-6 max-w-xl space-y-5">
    @csrf @if ($row->exists) @method('PUT') @endif
    @foreach ($def['fields'] as [$nama, $label, $tipe])
        @if ($tipe === 'checkbox')
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $nama }}" value="1" @checked(old($nama, $row->exists ? $row->{$nama} : true)) class="rounded border-line text-brand-600"> {{ $label }}</label>
        @else
            <div><label class="label">{{ $label }}</label><input type="{{ $tipe }}" name="{{ $nama }}" value="{{ old($nama, $row->{$nama}) }}" class="input" @if($tipe === 'number') min="0" @endif></div>
        @endif
    @endforeach
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('master.index', $jenis) }}" class="btn btn-ghost">Batal</a></div>
</form>
@endsection
