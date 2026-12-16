@extends('layouts.app')
@section('title', $dokter->exists ? 'Ubah dokter' : 'Dokter baru')
@section('judul', $dokter->exists ? 'Ubah dokter' : 'Dokter baru')
@section('content')
<form method="POST" action="{{ $dokter->exists ? route('dokter.update', $dokter) : route('dokter.store') }}" class="card p-6 max-w-3xl space-y-6">
    @csrf @if ($dokter->exists) @method('PUT') @endif
    <div class="grid sm:grid-cols-2 gap-5">
        <div><label class="label">Nama dokter</label><input name="nama" class="input" value="{{ old('nama', $dokter->nama) }}" required></div>
        <div><label class="label">Spesialisasi</label><input name="spesialisasi" class="input" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required></div>
        <div><label class="label">Tarif konsultasi (Rp)</label><input type="number" min="0" name="tarif_konsultasi" class="input" value="{{ old('tarif_konsultasi', $dokter->tarif_konsultasi ?? 75000) }}" required></div>
        <label class="flex items-center gap-2 text-sm pt-7"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $dokter->aktif)) class="rounded border-line text-brand-600"> Dokter aktif</label>
    </div>
    <div>
        <h2 class="font-display font-bold mb-3">Jadwal praktik mingguan</h2>
        <div class="space-y-2">
        @foreach (config('klinik.hari') as $no => $nama)
            @php $j = $jadwal[$no] ?? null; @endphp
            <div class="grid grid-cols-[110px_1fr_1fr] items-center gap-3" x-data="{ on: {{ $j ? 'true' : 'false' }} }">
                <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="jadwal[{{ $no }}][aktif]" value="1" x-model="on" class="rounded border-line text-brand-600"> {{ $nama }}</label>
                <input type="time" name="jadwal[{{ $no }}][mulai]" value="{{ $j ? jam($j->jam_mulai) : '08:00' }}" class="input" :disabled="!on">
                <input type="time" name="jadwal[{{ $no }}][selesai]" value="{{ $j ? jam($j->jam_selesai) : '14:00' }}" class="input" :disabled="!on">
            </div>
        @endforeach
        </div>
    </div>
    @unless ($dokter->exists)
        <div class="border-t border-line pt-5">
            <h2 class="font-display font-bold mb-1">Akun login (opsional)</h2>
            <p class="text-sm text-muted mb-3">Isi bila dokter ini perlu masuk ke sistem untuk memeriksa pasien.</p>
            <div class="grid sm:grid-cols-2 gap-5">
                <div><label class="label">Email</label><input type="email" name="email" class="input" value="{{ old('email') }}"></div>
                <div><label class="label">Kata sandi</label><input type="password" name="password" class="input" placeholder="Default: password"></div>
            </div>
        </div>
    @endunless
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('dokter.index') }}" class="btn btn-ghost">Batal</a></div>
</form>
@endsection
