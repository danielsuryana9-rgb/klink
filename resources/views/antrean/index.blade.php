@extends('layouts.app')
@section('title', 'Antrean saya')
@section('judul', 'Antrean saya')
@section('sub', tgl($tanggal, 'dddd, D MMMM Y'))
@section('aksi')<x-badge :s="$status" class="text-sm px-3 py-1" />@endsection
@section('content')
@if ($status === 'Tidak Hadir')
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">Anda ditandai tidak hadir hari ini, sehingga pasien tidak bisa dipanggil. Pasien dipindahkan oleh petugas administrasi.</div>
@endif

<h2 class="font-display font-bold text-xl mb-4">Menunggu ({{ $aktif->count() }})</h2>
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4 mb-10">
    @forelse ($aktif as $i => $k)
        <div class="tiket {{ $i === 0 ? 'aktif' : '' }}">
            <div class="no">{{ str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="px-4 py-3 flex-1 min-w-0">
                <a href="{{ route('pasien.show', $k->pasien) }}" class="font-semibold truncate block hover:text-brand-700">{{ $k->pasien->nama }}</a>
                <div class="text-xs text-muted mb-2">{{ $k->pasien->umur }} th · {{ $k->pasien->jenis_kelamin === 'L' ? 'L' : 'P' }} @if($k->status === 'Dipindahkan')· <span class="text-amber-700 font-semibold">pindahan</span>@endif @if($k->pasien->alergi)· <span class="text-rose-700 font-semibold">alergi</span>@endif</div>
                <form method="POST" action="{{ route('antrean.panggil', $k) }}">@csrf<button class="btn btn-primary btn-sm" @disabled($status === 'Tidak Hadir')>Panggil & periksa</button></form>
            </div>
        </div>
    @empty
        <div class="card p-8 text-center text-muted md:col-span-2 xl:col-span-3">Tidak ada pasien yang menunggu.</div>
    @endforelse
</div>

<h2 class="font-display font-bold text-xl mb-4">Sudah diperiksa hari ini ({{ $selesai->count() }})</h2>
<div class="card overflow-x-auto mb-10">
    <table class="tbl"><thead><tr><th>Antrean</th><th>Pasien</th><th>Waktu</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse ($selesai as $k)
        <tr><td class="font-display font-bold">{{ str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) }}</td><td>{{ $k->pasien->nama }}</td><td>{{ $k->waktu_periksa ? tgl($k->waktu_periksa, 'HH:mm') : '-' }}</td><td><x-badge :s="$k->status" /></td>
            <td class="text-right"><a href="{{ route('pemeriksaan.form', $k) }}" class="btn btn-ghost btn-sm">{{ $k->status === 'Selesai' ? 'Lihat' : 'Ubah / revisi' }}</a></td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-8">Belum ada pasien yang diperiksa.</td></tr>
    @endforelse
    </tbody></table>
</div>

@if ($mendatang->isNotEmpty())
<h2 class="font-display font-bold text-xl mb-4">Terjadwal hari berikutnya</h2>
<div class="card divide-y divide-line">@foreach ($mendatang as $k)<div class="px-5 py-3 text-sm flex justify-between"><span>{{ $k->pasien->nama }}</span><span class="text-muted">{{ tgl($k->tanggal) }}</span></div>@endforeach</div>
@endif
@endsection
