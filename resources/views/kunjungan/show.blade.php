@extends('layouts.app')
@section('title', $kunjungan->kode)
@section('judul', 'Kunjungan ' . $kunjungan->kode)
@section('sub', tgl($kunjungan->tanggal, 'dddd, D MMMM Y') . ' · ' . $kunjungan->dokter->nama)
@section('aksi')
    <x-badge :s="$kunjungan->status" class="text-sm px-3 py-1" />
    @if (auth()->user()->role === 'kasir' && in_array($kunjungan->status, ['Diperiksa', 'Selesai']))
        <a href="{{ route('kasir.show', $kunjungan) }}" class="btn btn-primary"><x-icon name="wallet" class="w-4 h-4" /> Buka tagihan</a>
    @endif
@endsection
@section('content')
@php $k = $kunjungan; $role = auth()->user()->role; @endphp
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <section class="card p-5 flex items-center gap-5">
            <div class="tiket w-28 h-20 shrink-0"><div class="no w-full border-0 text-4xl">{{ str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) }}</div></div>
            <div>
                <a href="{{ route('pasien.show', $k->pasien) }}" class="font-display font-bold text-xl hover:text-brand-700">{{ $k->pasien->nama }}</a>
                <div class="text-sm text-muted">{{ $k->pasien->umur }} th · {{ $k->pasien->no_identitas }}</div>
                @if ($k->pasien->alergi)<div class="text-sm text-rose-700 font-semibold mt-1">Alergi: {{ $k->pasien->alergi }}</div>@endif
            </div>
        </section>

        @if ($k->status === 'Batal')
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900"><b>Dibatalkan</b> pada {{ tgl($k->waktu_batal, 'D MMM Y, HH:mm') }}. Alasan: {{ $k->alasan_batal }}. Tidak ada tagihan untuk kunjungan ini.</div>
        @endif

        @if ($k->pemindahan->isNotEmpty())
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Riwayat pemindahan</h2></div>
            <div class="divide-y divide-line">@foreach ($k->pemindahan as $p)
                <div class="px-5 py-3 text-sm"><div class="font-semibold">{{ $p->dokterAsal->nama }} → {{ $p->dokterTujuan->nama }}</div><div class="text-muted">{{ tgl($p->waktu, 'D MMM Y, HH:mm') }} · {{ $p->alasan }}@if($p->petugas) · oleh {{ $p->petugas->name }}@endif</div></div>
            @endforeach</div>
        </section>
        @endif

        @if ($k->waktu_periksa)
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Hasil pemeriksaan</h2></div>
            <div class="p-5 space-y-4 text-sm">
                <div><div class="text-muted text-xs mb-1">Keluhan</div>{{ $k->keluhan }}</div>
                <div><div class="text-muted text-xs mb-1">Hasil pemeriksaan</div>{{ $k->hasil_pemeriksaan }}</div>
                @if ($k->catatan_tambahan)<div><div class="text-muted text-xs mb-1">Catatan tambahan</div>{{ $k->catatan_tambahan }}</div>@endif
                <div><div class="text-muted text-xs mb-1">Diagnosis</div>
                    <ul class="space-y-1">@foreach ($k->diagnosis as $d)<li class="flex items-center gap-2"><span class="font-mono text-xs bg-paper border border-line rounded px-1.5 py-0.5">{{ $d->diagnosis->kode }}</span>{{ $d->diagnosis->nama }}<span class="text-xs text-muted">({{ $d->jenis }})</span></li>@endforeach</ul></div>
                <div><div class="text-muted text-xs mb-1">Tindakan</div>
                    @forelse ($k->tindakan as $t)<div>{{ $t->tindakan->nama }} ×{{ $t->jumlah }} <span class="text-muted">· {{ rupiah($t->tarif_saat_itu) }}</span></div>@empty<span class="text-muted">Tanpa tindakan</span>@endforelse</div>
            </div>
        </section>
        @if ($k->riwayatDiagnosis->isNotEmpty())
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Log perubahan diagnosis</h2></div>
            <div class="divide-y divide-line">@foreach ($k->riwayatDiagnosis as $r)
                <div class="px-5 py-3 text-sm"><div class="text-muted text-xs">{{ tgl($r->waktu_ubah, 'D MMM Y, HH:mm') }} · {{ $r->pengubah?->name }}@if($r->dampak_tagihan) · berdampak ke tagihan (revisi)@endif</div>
                    <div class="mt-1"><span class="text-rose-700 line-through">{{ $r->diagnosis_lama }}</span></div><div class="text-emerald-800">{{ $r->diagnosis_baru }}</div><div class="text-muted mt-1">Alasan: {{ $r->alasan }}</div></div>
            @endforeach</div>
        </section>
        @endif
        @endif

        @if ($k->resep)
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Resep</h2><x-badge :s="$k->resep->status" /></div>
            <table class="tbl"><thead><tr><th>Obat</th><th>Jumlah</th><th>Aturan pakai</th><th>Ketersediaan</th></tr></thead><tbody>
                @foreach ($k->resep->detail as $o)<tr><td class="font-semibold">{{ $o->obat->nama }}</td><td>{{ $o->jumlah }} {{ $o->obat->satuan }}</td><td>{{ $o->aturan_pakai }}</td><td><x-badge :s="$o->ketersediaan" /></td></tr>@endforeach
            </tbody></table>
        </section>
        @endif
    </div>

    <aside class="space-y-6 self-start">
        <section class="card p-5 text-sm space-y-2">
            <div class="flex justify-between"><span class="text-muted">Didaftarkan oleh</span><span>{{ $k->petugas?->name ?? '-' }}</span></div>
            <div class="flex justify-between"><span class="text-muted">Dipanggil</span><span>{{ $k->waktu_panggil ? tgl($k->waktu_panggil, 'HH:mm') : '-' }}</span></div>
            <div class="flex justify-between"><span class="text-muted">Diperiksa</span><span>{{ $k->waktu_periksa ? tgl($k->waktu_periksa, 'HH:mm') : '-' }}</span></div>
            @if ($k->tagihan)<div class="flex justify-between"><span class="text-muted">Tagihan</span><span class="flex items-center gap-2">{{ $k->tagihan->kode }} <x-badge :s="$k->tagihan->status" /></span></div>@endif
        </section>

        @if ($role === 'admin' && $k->isAktif())
        <section class="card p-5" x-data="{ buka: false }">
            <h3 class="font-display font-bold mb-3">Tindakan petugas</h3>
            <button type="button" @click="buka = !buka" class="btn btn-danger w-full">Batalkan kunjungan</button>
            <form x-show="buka" x-cloak method="POST" action="{{ route('kunjungan.batal', $k) }}" class="mt-3 space-y-2">@csrf
                <label class="label">Alasan pembatalan</label><input name="alasan_batal" class="input" required placeholder="Contoh: pasien tidak jadi berobat">
                <p class="text-xs text-muted">Kunjungan batal tidak memiliki tagihan. Biaya pendaftaran: {{ config('klinik.biaya_pendaftaran_batal') ? rupiah(config('klinik.biaya_pendaftaran_batal')) : 'tidak dikenakan' }}.</p>
                <button class="btn btn-danger w-full">Ya, batalkan</button>
            </form>
        </section>
        @endif
    </aside>
</div>
@endsection
