@extends('layouts.app')
@section('title', 'Tagihan ' . $k->kode)
@section('judul', $k->pasien->nama)
@section('sub', $k->kode . ' · ' . tgl($k->tanggal) . ' · ' . $k->dokter->nama)
@section('aksi')
    <x-badge :s="$k->status" class="text-sm px-3 py-1" />
    @if ($t)<x-badge :s="$t->status" class="text-sm px-3 py-1" />@endif
    <a href="{{ route('kasir.index') }}" class="btn btn-ghost">Kembali</a>
@endsection
@section('content')
@php $terbuka = $t && $t->status === 'Terbuka'; @endphp
<div class="grid xl:grid-cols-[1fr_380px] gap-6 items-start">
<div class="space-y-6 min-w-0">

    {{-- ===== Belum ada tagihan: pratinjau biaya ===== --}}
    @unless ($t)
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Hitung biaya</h2></div>
        <table class="tbl"><tbody>
            <tr><td>Biaya pendaftaran</td><td class="text-right">{{ rupiah(config('klinik.biaya_pendaftaran')) }}</td></tr>
            <tr><td>Pemeriksaan {{ $k->dokter->nama }}</td><td class="text-right">{{ rupiah($k->dokter->tarif_konsultasi) }}</td></tr>
            @foreach ($k->tindakan as $kt)<tr><td>{{ $kt->tindakan->nama }} ×{{ $kt->jumlah }}</td><td class="text-right">{{ rupiah($kt->tarif_saat_itu * $kt->jumlah) }}</td></tr>@endforeach
            @if ($k->resep)
                @foreach ($k->resep->detail as $o)
                    <tr class="{{ $o->ditebus ? '' : 'text-muted' }}"><td>{{ $o->obat->nama }} ×{{ $o->jumlah }} @unless($o->ditebus)<span class="text-xs">(belum ditebus, belum masuk tagihan)</span>@endunless</td><td class="text-right">{{ $o->ditebus ? rupiah($o->harga_saat_itu * $o->jumlah) : '-' }}</td></tr>
                @endforeach
            @endif
        </tbody></table>
        <div class="p-5 border-t border-line">
            <form method="POST" action="{{ route('kasir.buat', $k) }}">@csrf<button class="btn btn-primary">Buat tagihan</button></form>
            <p class="text-xs text-muted mt-2">Obat yang belum ditebus akan masuk tagihan setelah resep berstatus Ditebus.</p>
        </div>
    </section>
    @endunless

    {{-- ===== Rincian tagihan ===== --}}
    @if ($t)
    <section class="card overflow-hidden">
        <div class="card-h">
            <div><h2 class="font-display font-bold text-lg">Rincian tagihan {{ $t->kode }}</h2>@if($t->revisi)<p class="text-xs text-amber-700 font-semibold mt-0.5">Revisi ke-{{ $t->revisi }} (dihitung ulang karena data pemeriksaan berubah)</p>@endif</div>
        </div>
        <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Komponen</th><th class="text-right">Biaya</th><th class="text-right">Asuransi</th><th class="text-right">Pasien</th><th class="text-right">Dibayar</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($t->detail as $d)
                <tr>
                    <td><div class="font-medium">{{ $d->keterangan }}</div><div class="text-xs text-muted">{{ config('klinik.jenis_biaya')[$d->jenis] ?? $d->jenis }}</div></td>
                    <td class="text-right">{{ rupiah($d->nominal) }}</td>
                    <td class="text-right">{{ $d->ditanggung_asuransi ? rupiah($d->ditanggung_asuransi) : '-' }}</td>
                    <td class="text-right">{{ rupiah($d->ditanggung_pasien) }}</td>
                    <td class="text-right">{{ $d->dibayar_pasien ? rupiah($d->dibayar_pasien) : '-' }}</td>
                    <td><x-badge :s="$d->status_bayar" /></td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr class="bg-paper font-bold">
                <td class="px-4 py-3">Total</td><td class="px-4 py-3 text-right">{{ rupiah($t->total_biaya) }}</td><td class="px-4 py-3 text-right text-brand-700">{{ rupiah($t->total_asuransi) }}</td><td class="px-4 py-3 text-right">{{ rupiah($t->total_pasien) }}</td><td class="px-4 py-3 text-right">{{ rupiah($t->detail->sum('dibayar_pasien')) }}</td><td></td>
            </tr></tfoot>
        </table>
        </div>
    </section>
    @endif

    {{-- ===== Resep ===== --}}
    @if ($k->resep)
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Resep</h2><x-badge :s="$k->resep->status" /></div>
        <table class="tbl"><thead><tr><th>Obat</th><th>Jumlah</th><th>Aturan pakai</th><th>Stok / status</th></tr></thead><tbody>
            @foreach ($k->resep->detail as $o)
            <tr><td class="font-semibold">{{ $o->obat->nama }}</td><td>{{ $o->jumlah }} {{ $o->obat->satuan }}</td><td>{{ $o->aturan_pakai }}</td>
                <td>@if($o->ditebus)<x-badge s="Ditebus" />@else<span class="text-sm {{ $o->obat->stok >= $o->jumlah ? 'text-emerald-700' : 'text-rose-700 font-semibold' }}">Stok {{ $o->obat->stok }}</span>@endif</td></tr>
            @endforeach
        </tbody></table>
        @if ($k->resep->status === 'Dibuat' && (! $t || $terbuka))
        <div class="p-5 border-t border-line flex flex-wrap gap-2">
            <form method="POST" action="{{ route('kasir.tebus', $k) }}">@csrf<button class="btn btn-primary">Tebus obat</button></form>
            <form method="POST" action="{{ route('kasir.batal-resep', $k) }}" onsubmit="return confirm('Batalkan resep ini?')">@csrf<button class="btn btn-danger">Batalkan resep</button></form>
            <p class="w-full text-xs text-muted">Obat yang stoknya tidak cukup tidak ditebus dan tidak ditagihkan. Biaya obat masuk tagihan setelah ditebus.</p>
        </div>
        @endif
    </section>
    @endif

    {{-- ===== Klaim asuransi ===== --}}
    @if ($t && $t->klaim->isNotEmpty())
    <section class="space-y-4">
        <h2 class="font-display font-bold text-lg">Klaim asuransi</h2>
        @foreach ($t->klaim as $kl)
        <div class="card">
            <div class="card-h flex-wrap">
                <div><div class="font-semibold flex items-center gap-2">{{ $kl->polis->perusahaan->nama }} <x-badge :s="$kl->polis->prioritas" /></div>
                    <div class="text-xs text-muted">{{ $kl->kode }} · polis {{ $kl->polis->no_polis }} · diajukan {{ rupiah($kl->jumlah_diajukan) }}@if($kl->status !== 'Diajukan') · disetujui {{ rupiah($kl->jumlah_disetujui) }}@endif</div></div>
                <x-badge :s="$kl->status" />
            </div>
            @if ($kl->status === 'Diajukan' && $terbuka)
            <form method="POST" action="{{ route('kasir.klaim.proses', $kl) }}" class="p-5 space-y-3">@csrf
                <p class="text-sm text-muted">Catat keputusan perusahaan asuransi. Untuk persetujuan sebagian, isi jumlah yang disetujui pada tiap item.</p>
                <table class="tbl border border-line rounded-lg overflow-hidden"><thead><tr><th>Item</th><th class="text-right">Diajukan</th><th class="w-40">Disetujui (Rp)</th></tr></thead><tbody>
                @foreach ($kl->detail as $kd)
                    <tr><td>{{ $kd->detailTagihan->keterangan }}</td><td class="text-right">{{ rupiah($kd->jumlah_diajukan) }}</td>
                        <td><input type="number" min="0" max="{{ $kd->jumlah_diajukan }}" name="jumlah[{{ $kd->detail_tagihan_id }}]" value="{{ $kd->jumlah_diajukan }}" class="input !py-1.5"></td></tr>
                @endforeach
                </tbody></table>
                <input name="catatan" class="input" placeholder="Catatan dari asuransi (opsional)">
                <div class="flex flex-wrap gap-2">
                    <button name="keputusan" value="setujui" class="btn btn-primary btn-sm">Setujui penuh</button>
                    <button name="keputusan" value="sebagian" class="btn btn-ghost btn-sm">Setujui sesuai isian</button>
                    <button name="keputusan" value="tolak" class="btn btn-danger btn-sm">Tolak klaim</button>
                </div>
            </form>
            @else
            <table class="tbl"><tbody>@foreach ($kl->detail as $kd)<tr><td>{{ $kd->detailTagihan->keterangan }}</td><td class="text-right">{{ rupiah($kd->jumlah_diajukan) }}</td><td class="text-right {{ $kl->status === 'Diajukan' ? 'text-muted' : 'font-semibold' }}">{{ $kl->status === 'Diajukan' ? '-' : rupiah($kd->jumlah_disetujui) }}</td></tr>@endforeach</tbody></table>
            @if ($kl->catatan)<p class="px-5 py-3 text-sm text-muted border-t border-line">Catatan: {{ $kl->catatan }}</p>@endif
            @endif
        </div>
        @endforeach
    </section>
    @endif

    {{-- ===== Riwayat pembayaran ===== --}}
    @if ($t && $t->pembayaran->isNotEmpty())
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Riwayat pembayaran</h2></div>
        <table class="tbl"><tbody>
        @foreach ($t->pembayaran as $p)
            <tr>
                <td>{{ tgl($p->tanggal, 'D MMM Y, HH:mm') }}</td>
                <td><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700">{{ $p->jenis }}</span></td>
                <td class="text-muted">{{ $p->catatan ?: ($p->kasir?->name ?? '') }}</td>
                <td class="text-right font-semibold">
                    {{ rupiah($p->jumlah) }}
                    @if ($p->jenis === 'Tunai' && $p->uang_diterima !== null)
                        <div class="text-xs text-muted font-normal">Uang diterima {{ rupiah($p->uang_diterima) }} · Kembalian {{ rupiah($p->kembalian) }}</div>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody></table>
    </section>
    @endif
</div>

{{-- ===== Panel kanan ===== --}}
@if ($t)
<aside class="space-y-6 xl:sticky xl:top-20">
    <section class="rounded-2xl bg-pine text-white p-5">
        <div class="text-sm text-white/60">Sisa yang harus dibayar pasien</div>
        <div class="font-display font-extrabold text-4xl mt-1">{{ rupiah($t->sisaPasien()) }}</div>
        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
            <div><div class="text-white/60 text-xs">Total biaya</div>{{ rupiah($t->total_biaya) }}</div>
            <div><div class="text-white/60 text-xs">Ditanggung asuransi</div>{{ rupiah($t->total_asuransi) }}</div>
        </div>
    </section>

    @if ($terbuka)
    <section class="card p-5 space-y-3">
        <h3 class="font-display font-bold">Pembayaran tunai</h3>
        @if (session()->has('kembalian'))
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2 text-sm text-emerald-900">
                Kembalian: <strong>{{ rupiah(session('kembalian')) }}</strong>
            </div>
        @endif
        <form method="POST" action="{{ route('kasir.bayar', $k) }}" class="space-y-2">@csrf
            <label class="label">Uang diterima (Rp)</label>
            <input type="number" min="1" name="jumlah" value="{{ $t->sisaPasien() ?: '' }}" class="input" required>
            <button class="btn btn-primary w-full" @disabled($t->sisaPasien() <= 0)>Catat pembayaran</button>
        </form>
        <form method="POST" action="{{ route('kasir.tunda', $k) }}">@csrf<button class="btn btn-ghost w-full btn-sm">Tandai biaya yang belum dibayar sebagai Belum Lunas</button></form>
    </section>

    <section class="card p-5 space-y-3">
        <h3 class="font-display font-bold">Pembayaran asuransi</h3>
        @forelse ($polisList as $p)
            @php $sudah = $t->klaim->contains('polis_id', $p->id); @endphp
            <div class="rounded-xl border border-line p-3">
                <div class="flex items-center justify-between gap-2"><div class="text-sm font-semibold">{{ $p->perusahaan->nama }}</div><x-badge :s="$p->prioritas" /></div>
                <div class="text-xs text-muted mt-0.5">{{ $p->no_polis }} · {{ $p->persen_tanggungan }}% · {{ implode(', ', $p->daftarMenanggung()) }}@unless($p->masihBerlaku()) · <span class="text-rose-600">tidak berlaku</span>@endunless</div>
                @if ($sudah)<div class="text-xs text-emerald-700 mt-2">Sudah diklaim pada tagihan ini.</div>
                @else
                <form method="POST" action="{{ route('kasir.klaim.ajukan', $k) }}" class="mt-2">@csrf<input type="hidden" name="polis_id" value="{{ $p->id }}"><button class="btn btn-ghost btn-sm w-full">Ajukan klaim ke polis {{ strtolower($p->prioritas) }}</button></form>
                @endif
            </div>
        @empty
            <p class="text-sm text-muted">Pasien tidak memiliki polis asuransi.</p>
        @endforelse
        @if ($polisList->count() > 1)<p class="text-xs text-muted">Dua asuransi: klaim ke primer lebih dulu, sisanya baru ke sekunder.</p>@endif
    </section>
    @endif

    <section class="card p-5">
        <h3 class="font-display font-bold mb-3">Syarat tutup transaksi</h3>
        <ul class="space-y-2 text-sm">
            @foreach ($syarat as [$label, $ok])
                <li class="flex items-start gap-2"><span class="mt-0.5 grid place-items-center w-5 h-5 rounded-full shrink-0 {{ $ok ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}"><x-icon :name="$ok ? 'check' : 'x'" class="w-3 h-3" /></span>{{ $label }}</li>
            @endforeach
        </ul>
        @if ($terbuka)
            <form method="POST" action="{{ route('kasir.tutup', $k) }}" class="mt-4" onsubmit="return confirm('Tutup transaksi? Setelah ditutup, data tidak boleh diubah langsung.')">@csrf
                <button class="btn btn-amber w-full" @disabled(collect($syarat)->contains(fn ($s) => ! $s[1]))>Tutup transaksi</button>
            </form>
        @else
            <p class="mt-4 text-sm text-muted">Ditutup {{ tgl($t->ditutup_at, 'D MMM Y, HH:mm') }}.</p>
        @endif
    </section>
</aside>
@endif
</div>
@endsection
