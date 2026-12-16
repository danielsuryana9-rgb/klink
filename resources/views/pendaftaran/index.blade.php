@extends('layouts.app')
@section('title', 'Pendaftaran')
@section('judul', 'Pendaftaran kunjungan')
@section('sub', 'Mulai dari nomor identitas. Sistem mencari apakah pasien sudah pernah berobat.')
@section('content')
<div class="grid lg:grid-cols-[360px_1fr] gap-6 items-start">
    <section class="card p-5">
        <div class="flex items-center gap-2 mb-3"><span class="grid place-items-center w-7 h-7 rounded-full bg-pine text-white text-sm font-bold">1</span><h2 class="font-display font-bold">Cari pasien</h2></div>
        <form method="GET" class="space-y-3">
            <div><label class="label">Nomor identitas</label><input name="no_identitas" value="{{ $noId }}" class="input" placeholder="Masukkan NIK/KTP" autofocus></div>
            <div><label class="label">Tanggal kunjungan</label><input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" min="{{ today()->toDateString() }}" class="input"></div>
            <button class="btn btn-primary w-full"><x-icon name="search" class="w-4 h-4" /> Cari pasien</button>
        </form>

        @if ($noId !== '' && $pasien)
            <div class="mt-5 rounded-xl bg-brand-50 border border-brand-100 p-4">
                <div class="flex items-center justify-between mb-2"><span class="text-xs font-semibold text-brand-700">Pasien lama</span><a href="{{ route('pasien.show', $pasien) }}" class="text-xs text-brand-700 underline">Lihat data</a></div>
                <div class="font-display font-bold text-lg">{{ $pasien->nama }}</div>
                <div class="text-sm text-muted">{{ $pasien->umur }} th · {{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} · {{ $pasien->no_telp ?: 'tanpa telepon' }}</div>
                @if ($pasien->alergi)<div class="mt-2 text-sm text-rose-700 font-semibold">Alergi: {{ $pasien->alergi }}</div>@endif
                <div class="mt-2 flex flex-wrap gap-1.5">@forelse ($pasien->polis as $p)<x-badge :s="$p->prioritas" />@empty<span class="text-xs text-muted">Tanpa asuransi</span>@endforelse</div>
            </div>
            @if ($riwayat->isNotEmpty())
                <div class="mt-4"><div class="text-xs font-semibold text-muted mb-2">Kunjungan terakhir</div>
                    @foreach ($riwayat as $r)<div class="text-sm flex justify-between py-1"><span>{{ tgl($r->tanggal) }} · {{ $r->dokter->nama }}</span><x-badge :s="$r->status" /></div>@endforeach</div>
            @endif
        @endif
    </section>

    <section>
        @if ($noId === '')
            <div class="card p-10 text-center text-muted">Masukkan nomor identitas untuk memulai pendaftaran.</div>
        @elseif (! $pasien)
            <div class="card p-6">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-full bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5">Pasien baru</span></div>
                <h2 class="font-display font-bold text-xl">Nomor {{ $noId }} belum terdaftar</h2>
                <p class="text-muted mt-1 mb-5">Buat data pasien terlebih dahulu. Setelah tersimpan, Anda kembali ke halaman ini untuk memilih dokter.</p>
                <a href="{{ route('pasien.create', ['no_identitas' => $noId, 'kembali' => 'pendaftaran']) }}" class="btn btn-primary"><x-icon name="plus" class="w-4 h-4" /> Buat data pasien</a>
            </div>
        @else
            <div class="flex items-center gap-2 mb-3"><span class="grid place-items-center w-7 h-7 rounded-full bg-pine text-white text-sm font-bold">2</span><h2 class="font-display font-bold">Pilih dokter · {{ tgl($tanggal, 'dddd, D MMMM Y') }}</h2></div>
            @if ($dokterList->isEmpty())
                <div class="card p-8 text-center text-muted">Tidak ada dokter berjadwal pada tanggal ini. Pilih tanggal lain.</div>
            @else
            <form method="POST" action="{{ route('pendaftaran.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="pasien_id" value="{{ $pasien->id }}">
                <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
                <div class="card p-4">
                    <label for="keluhan" class="label">Keluhan pasien saat ini</label>
                    <textarea id="keluhan" name="keluhan" rows="3" maxlength="2000" class="input" placeholder="Tuliskan keluhan untuk kunjungan ini, bukan riwayat sebelumnya" required>{{ old('keluhan') }}</textarea>
                    <p class="text-xs text-muted mt-1">Keluhan ini disimpan pada kunjungan baru untuk dilihat dokter saat pemeriksaan.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($dokterList as $d)
                        @php $hadir = $d->status_hari === 'Hadir'; @endphp
                        <div class="card p-4 {{ $hadir ? '' : 'opacity-70' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div><div class="font-display font-bold leading-tight">{{ $d->nama }}</div><div class="text-sm text-muted">{{ $d->spesialisasi }}</div></div>
                                <x-badge :s="$d->status_hari" />
                            </div>
                            <div class="mt-3 text-sm text-muted">{{ jam($d->jadwal_hari?->jam_mulai) }}–{{ jam($d->jadwal_hari?->jam_selesai) }} · {{ $d->jumlah_antrean }} antrean · {{ rupiah($d->tarif_konsultasi) }}</div>
                            <button type="submit" name="dokter_id" value="{{ $d->id }}" class="btn btn-primary w-full mt-3" @disabled(! $hadir)>{{ $hadir ? 'Daftarkan ke dokter ini' : 'Dokter tidak hadir' }}</button>
                        </div>
                    @endforeach
                </div>
            </form>
            @endif
        @endif
    </section>
</div>
@endsection
