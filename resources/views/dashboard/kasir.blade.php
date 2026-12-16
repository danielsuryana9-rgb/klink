@extends('layouts.app')
@section('title', 'Beranda')
@section('judul', 'Kasir hari ini')
@section('sub', 'Pasien yang selesai diperiksa menunggu tagihan, penebusan obat, dan pembayaran.')
@section('aksi')<a href="{{ route('kasir.index') }}" class="btn btn-primary"><x-icon name="wallet" class="w-4 h-4" /> Buka kasir</a>@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach ([['Perlu dibuat tagihan', $perluTagihan->count()], ['Tagihan terbuka', $tagihanTerbuka->count()], ['Menunggu klaim', $menungguKlaim], ['Resep belum ditebus', $resepBelum]] as [$l, $n])
        <div class="card px-5 py-4"><div class="text-sm text-muted">{{ $l }}</div><div class="font-display font-extrabold text-4xl mt-1 {{ $n ? 'text-brand-700' : '' }}">{{ $n }}</div></div>
    @endforeach
</div>
<div class="grid lg:grid-cols-2 gap-6">
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Siap dibuatkan tagihan</h2></div>
        <div class="divide-y divide-line">
            @forelse ($perluTagihan as $k)
                <a href="{{ route('kasir.show', $k) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-paper">
                    <div><div class="font-semibold">{{ $k->pasien->nama }}</div><div class="text-xs text-muted">{{ $k->kode }} · {{ $k->dokter->nama }}</div></div>
                    <x-icon name="arrow" class="w-4 h-4 text-muted" />
                </a>
            @empty
                <p class="px-5 py-8 text-center text-sm text-muted">Belum ada pasien yang menunggu tagihan.</p>
            @endforelse
        </div>
    </section>
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Tagihan terbuka</h2></div>
        <div class="divide-y divide-line">
            @forelse ($tagihanTerbuka as $t)
                <a href="{{ route('kasir.show', $t->kunjungan) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-paper">
                    <div><div class="font-semibold">{{ $t->kunjungan->pasien->nama }}</div><div class="text-xs text-muted">{{ $t->kode }} · {{ rupiah($t->total_biaya) }}</div></div>
                    <x-icon name="arrow" class="w-4 h-4 text-muted" />
                </a>
            @empty
                <p class="px-5 py-8 text-center text-sm text-muted">Tidak ada tagihan terbuka.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
