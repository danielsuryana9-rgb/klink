@extends('layouts.app')
@section('title', $pasien->exists ? 'Ubah pasien' : 'Pasien baru')
@section('judul', $pasien->exists ? 'Ubah data pasien' : 'Data pasien baru')
@section('content')
<form method="POST" action="{{ $pasien->exists ? route('pasien.update', $pasien) : route('pasien.store') }}" class="card p-6 max-w-3xl space-y-5">
    @csrf @if ($pasien->exists) @method('PUT') @endif
    @if ($kembali ?? null)<input type="hidden" name="kembali" value="{{ $kembali }}">@endif
    <div class="grid sm:grid-cols-2 gap-5">
        <div><label class="label">Nomor identitas (KTP/NIK)</label><input name="no_identitas" class="input" value="{{ old('no_identitas', $pasien->no_identitas) }}" required></div>
        <div><label class="label">Nama lengkap</label><input name="nama" class="input" value="{{ old('nama', $pasien->nama) }}" required></div>
        <div><label class="label">Jenis kelamin</label>
            <select name="jenis_kelamin" class="input" required>
                @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $v => $l)<option value="{{ $v }}" @selected(old('jenis_kelamin', $pasien->jenis_kelamin) === $v)>{{ $l }}</option>@endforeach
            </select></div>
        <div><label class="label">Tanggal lahir</label><input type="date" name="tgl_lahir" class="input" value="{{ old('tgl_lahir', $pasien->tgl_lahir?->toDateString()) }}" max="{{ today()->toDateString() }}" required></div>
        <div><label class="label">No. telepon</label><input name="no_telp" class="input" value="{{ old('no_telp', $pasien->no_telp) }}"></div>
        <div><label class="label">Alergi (jika ada)</label><input name="alergi" class="input" value="{{ old('alergi', $pasien->alergi) }}" placeholder="Contoh: penisilin"></div>
    </div>
    <div><label class="label">Alamat</label><textarea name="alamat" rows="2" class="input">{{ old('alamat', $pasien->alamat) }}</textarea></div>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan pasien</button><a href="{{ url()->previous() }}" class="btn btn-ghost">Batal</a></div>
</form>
@endsection
