@extends('layouts.app')
@section('title', $pasien->nama)
@section('judul', $pasien->nama)
@section('sub', 'No. identitas ' . $pasien->no_identitas)
@section('aksi')
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-ghost"><x-icon name="edit" class="w-4 h-4" /> Ubah</a>
        <a href="{{ route('pendaftaran.index', ['no_identitas' => $pasien->no_identitas]) }}" class="btn btn-primary"><x-icon name="clipboard" class="w-4 h-4" /> Daftarkan kunjungan</a>
    @endif
@endsection
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="space-y-6">
        <section class="card p-5">
            <div class="flex items-center gap-4 mb-4">
                <span class="grid place-items-center w-14 h-14 rounded-full bg-brand-100 text-brand-800 font-display font-bold text-xl">{{ $pasien->inisial }}</span>
                <div><div class="font-semibold">{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}, {{ $pasien->umur }} tahun</div><div class="text-sm text-muted">Lahir {{ tgl($pasien->tgl_lahir) }}</div></div>
            </div>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-3"><dt class="text-muted">Telepon</dt><dd>{{ $pasien->no_telp ?: '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Alamat</dt><dd class="text-right">{{ $pasien->alamat ?: '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Alergi</dt><dd class="text-right {{ $pasien->alergi ? 'text-rose-700 font-semibold' : '' }}">{{ $pasien->alergi ?: 'Tidak ada' }}</dd></div>
            </dl>
        </section>

        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Polis asuransi</h2></div>
            <div class="divide-y divide-line">
                @forelse ($pasien->polis->sortBy('prioritas') as $p)
                    <div class="px-5 py-3 flex items-start justify-between gap-3">
                        <div class="text-sm">
                            <div class="flex items-center gap-2 font-semibold">{{ $p->perusahaan->nama }} <x-badge :s="$p->prioritas" /></div>
                            <div class="text-muted">{{ $p->no_polis }} · menanggung {{ $p->persen_tanggungan }}%@if($p->plafon), plafon {{ rupiah($p->plafon) }}@endif</div>
                            <div class="text-xs text-muted">Komponen: {{ implode(', ', $p->daftarMenanggung()) }}@if($p->berlaku_sampai) · s.d. {{ tgl($p->berlaku_sampai) }}@endif</div>
                        </div>
                        @if (auth()->user()->role === 'admin')
                            <form method="POST" action="{{ route('polis.destroy', $p) }}" onsubmit="return confirm('Hapus polis ini?')">@csrf @method('DELETE')<button class="p-1.5 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus polis"><x-icon name="trash" class="w-4 h-4" /></button></form>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-6 text-sm text-muted text-center">Belum ada polis. Pasien membayar tunai.</p>
                @endforelse
            </div>
            @if (auth()->user()->role === 'admin' && $pasien->polis->count() < 2)
                <details class="border-t border-line">
                    <summary class="px-5 py-3 text-sm font-semibold text-brand-700 cursor-pointer">Tambah polis</summary>
                    <form method="POST" action="{{ route('polis.store', $pasien) }}" class="px-5 pb-5 space-y-3">@csrf
                        <div><label class="label">Perusahaan asuransi</label><select name="perusahaan_asuransi_id" class="input" required>@foreach ($perusahaan as $a)<option value="{{ $a->id }}">{{ $a->nama }}</option>@endforeach</select></div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="label">No. polis</label><input name="no_polis" class="input" required></div>
                            <div><label class="label">Prioritas</label><select name="prioritas" class="input">@foreach (['Primer', 'Sekunder'] as $pr)@unless($pasien->polis->contains('prioritas', $pr))<option>{{ $pr }}</option>@endunless @endforeach</select></div>
                            <div><label class="label">Tanggungan (%)</label><input type="number" name="persen_tanggungan" value="80" min="1" max="100" class="input" required></div>
                            <div><label class="label">Plafon (Rp)</label><input type="number" name="plafon" min="0" class="input" placeholder="Opsional"></div>
                        </div>
                        <div><label class="label">Komponen yang ditanggung</label>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm">@foreach (config('klinik.jenis_biaya') as $v => $l)<label class="flex items-center gap-1.5"><input type="checkbox" name="menanggung[]" value="{{ $v }}" checked class="rounded border-line text-brand-600">{{ $l }}</label>@endforeach</div></div>
                        <div><label class="label">Berlaku sampai</label><input type="date" name="berlaku_sampai" class="input"></div>
                        <button class="btn btn-primary btn-sm">Simpan polis</button>
                    </form>
                </details>
            @endif
        </section>
    </div>

    <section class="card lg:col-span-2 self-start">
        <div class="card-h"><h2 class="font-display font-bold">Riwayat kunjungan</h2><span class="text-sm text-muted">{{ $pasien->kunjungan->count() }} kunjungan</span></div>
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>Kode</th><th>Dokter</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($pasien->kunjungan as $k)
                <tr><td>{{ tgl($k->tanggal) }}</td><td><a class="font-semibold text-brand-700" href="{{ route('kunjungan.show', $k) }}">{{ $k->kode }}</a></td><td>{{ $k->dokter->nama }}</td><td><x-badge :s="$k->status" /></td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-8">Belum pernah berobat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
