@extends('layouts.app')
@section('title', 'Pemeriksaan')
@section('judul', 'Pemeriksaan: ' . $k->pasien->nama)
@section('sub', $k->kode . ' · antrean ' . str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) . ' · ' . $k->pasien->umur . ' th')
@section('aksi')<x-badge :s="$k->status" class="text-sm px-3 py-1" /><a href="{{ route('antrean.index') }}" class="btn btn-ghost">Kembali ke antrean</a>@endsection
@section('content')
@if ($terkunci)
    <div class="mb-5 rounded-xl border border-slate-300 bg-slate-100 px-4 py-3 text-sm">Transaksi sudah ditutup. Data pemeriksaan tidak boleh diubah langsung.</div>
@elseif ($k->tagihan)
    <div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">Tagihan sudah dibuat. Perubahan diagnosis akan dicatat di log audit dan tagihan dihitung ulang sebagai revisi.</div>
@endif

<form method="POST" action="{{ route('pemeriksaan.simpan', $k) }}" class="grid lg:grid-cols-3 gap-6"
      x-data="{
        diag: @js($awal['diagnosis']), tind: @js($awal['tindakan']), obat: @js($awal['obat']),
        meta: @js($obatList->mapWithKeys(fn ($o) => [$o->id => ['stok' => $o->stok, 'satuan' => $o->satuan]])),
        kurang(r) { const m = this.meta[r.obat_id]; return m && Number(r.jumlah || 0) > m.stok; }
      }"
      x-init="if (!diag.length) diag.push({ diagnosis_id: '', jenis: 'Utama' })">
    @csrf
    <fieldset @disabled($terkunci) class="lg:col-span-2 space-y-6 min-w-0">
        <section class="card p-5 space-y-4">
            <h2 class="font-display font-bold text-lg">Anamnesis & pemeriksaan</h2>
            <div>
                <div class="label">Keluhan dari pendaftaran</div>
                <div class="rounded-xl border border-line bg-slate-50 px-3 py-2 text-sm whitespace-pre-line">{{ $k->keluhan ?: 'Belum ada keluhan yang tercatat saat pendaftaran.' }}</div>
            </div>
            <div><label class="label">Hasil pemeriksaan</label><textarea name="hasil_pemeriksaan" rows="3" class="input" required>{{ old('hasil_pemeriksaan', $k->hasil_pemeriksaan) }}</textarea></div>
            <div><label class="label">Catatan tambahan</label><textarea name="catatan_tambahan" rows="2" class="input">{{ old('catatan_tambahan', $k->catatan_tambahan) }}</textarea></div>
        </section>

        <section class="card p-5">
            <div class="flex items-center justify-between mb-3"><h2 class="font-display font-bold text-lg">Diagnosis <span class="text-sm font-normal text-muted">(minimal 1)</span></h2>
                <button type="button" @click="diag.push({ diagnosis_id: '', jenis: 'Sekunder' })" class="btn btn-ghost btn-sm"><x-icon name="plus" class="w-4 h-4" /> Tambah</button></div>
            <div class="space-y-2">
                <template x-for="(row, i) in diag" :key="i">
                    <div class="grid grid-cols-[1fr_120px_36px] gap-2 items-center">
                        <select :name="`diagnosis[${i}][diagnosis_id]`" x-model="row.diagnosis_id" class="input" required>
                            <option value="">Pilih diagnosis…</option>
                            @foreach ($diagnosisList as $d)<option value="{{ $d->id }}">{{ $d->kode }} · {{ $d->nama }}</option>@endforeach
                        </select>
                        <select :name="`diagnosis[${i}][jenis]`" x-model="row.jenis" class="input"><option>Utama</option><option>Sekunder</option></select>
                        <button type="button" @click="diag.splice(i, 1)" x-show="diag.length > 1" class="p-2 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus baris"><x-icon name="x" class="w-4 h-4" /></button>
                    </div>
                </template>
            </div>
            @if ($sudahDiperiksa)
                <div class="mt-4 pt-4 border-t border-line">
                    <label class="label">Alasan perubahan diagnosis <span class="text-muted font-normal">(wajib diisi bila diagnosis diubah)</span></label>
                    <input name="alasan_perubahan" value="{{ old('alasan_perubahan') }}" class="input" placeholder="Contoh: hasil lab menunjukkan diagnosis lain">
                </div>
            @endif
        </section>

        <section class="card p-5">
            <div class="flex items-center justify-between mb-3"><h2 class="font-display font-bold text-lg">Tindakan <span class="text-sm font-normal text-muted">(boleh kosong)</span></h2>
                <button type="button" @click="tind.push({ tindakan_id: '', jumlah: 1 })" class="btn btn-ghost btn-sm"><x-icon name="plus" class="w-4 h-4" /> Tambah</button></div>
            <p x-show="!tind.length" class="text-sm text-muted">Belum ada tindakan.</p>
            <div class="space-y-2">
                <template x-for="(row, i) in tind" :key="i">
                    <div class="grid grid-cols-[1fr_90px_36px] gap-2 items-center">
                        <select :name="`tindakan[${i}][tindakan_id]`" x-model="row.tindakan_id" class="input" required>
                            <option value="">Pilih tindakan…</option>
                            @foreach ($tindakanList as $t)<option value="{{ $t->id }}">{{ $t->nama }} · {{ rupiah($t->tarif) }}{{ $t->ditanggung_asuransi ? '' : ' (non-asuransi)' }}</option>@endforeach
                        </select>
                        <input type="number" min="1" :name="`tindakan[${i}][jumlah]`" x-model="row.jumlah" class="input" aria-label="Jumlah">
                        <button type="button" @click="tind.splice(i, 1)" class="p-2 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus baris"><x-icon name="x" class="w-4 h-4" /></button>
                    </div>
                </template>
            </div>
        </section>

        <section class="card p-5">
            <div class="flex items-center justify-between mb-3"><h2 class="font-display font-bold text-lg">Resep obat <span class="text-sm font-normal text-muted">(boleh kosong)</span></h2>
                @unless ($resepTerkunci)<button type="button" @click="obat.push({ obat_id: '', jumlah: 1, aturan_pakai: '' })" class="btn btn-ghost btn-sm"><x-icon name="plus" class="w-4 h-4" /> Tambah obat</button>@endunless</div>
            @if ($resepTerkunci)
                <div class="rounded-lg bg-slate-100 px-3 py-2 text-sm mb-3">Resep berstatus <b>{{ $k->resep->status }}</b> sehingga tidak bisa diubah. Isian obat di bawah hanya untuk dilihat.</div>
            @endif
            <p x-show="!obat.length" class="text-sm text-muted">Tidak ada resep.</p>
            <div class="space-y-3">
                <template x-for="(row, i) in obat" :key="i">
                    <div class="rounded-xl border border-line p-3" :class="kurang(row) ? 'border-amber-400 bg-amber-50/50' : ''">
                        <div class="grid grid-cols-[1fr_90px_36px] gap-2 items-center">
                            <select :name="`obat[${i}][obat_id]`" x-model="row.obat_id" class="input" required>
                                <option value="">Pilih obat…</option>
                                @foreach ($obatList as $o)<option value="{{ $o->id }}">{{ $o->nama }} · stok {{ $o->stok }}</option>@endforeach
                            </select>
                            <input type="number" min="1" :name="`obat[${i}][jumlah]`" x-model="row.jumlah" class="input" aria-label="Jumlah">
                            <button type="button" @click="obat.splice(i, 1)" class="p-2 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus obat"><x-icon name="x" class="w-4 h-4" /></button>
                        </div>
                        <input :name="`obat[${i}][aturan_pakai]`" x-model="row.aturan_pakai" class="input mt-2" placeholder="Aturan pakai, contoh: 3 × sehari sesudah makan">
                        <p x-show="kurang(row)" x-cloak class="mt-2 flex items-center gap-1.5 text-sm text-amber-800"><x-icon name="alert" class="w-4 h-4" />
                            <span x-text="meta[row.obat_id].stok <= 0 ? 'Stok obat ini habis.' : 'Stok hanya ' + meta[row.obat_id].stok + ' ' + meta[row.obat_id].satuan + '.'"></span> Resep tetap bisa disimpan.</p>
                    </div>
                </template>
            </div>
        </section>

        @unless ($terkunci)
            <div class="flex gap-2"><button class="btn btn-primary px-6">{{ $sudahDiperiksa ? 'Simpan revisi' : 'Simpan pemeriksaan' }}</button></div>
        @endunless
    </fieldset>

    <aside class="space-y-6 self-start">
        <section class="card p-5 text-sm space-y-2">
            <h3 class="font-display font-bold mb-1">Data pasien</h3>
            <div class="flex justify-between"><span class="text-muted">Nama</span><span class="font-semibold text-right">{{ $k->pasien->nama }}</span></div>
            <div class="flex justify-between"><span class="text-muted">Jenis kelamin</span><span>{{ $k->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span></div>
            <div class="flex justify-between"><span class="text-muted">Alergi</span><span class="{{ $k->pasien->alergi ? 'text-rose-700 font-semibold' : '' }}">{{ $k->pasien->alergi ?: 'Tidak ada' }}</span></div>
            <div class="flex justify-between"><span class="text-muted">Asuransi</span><span>{{ $k->pasien->polis->isEmpty() ? 'Tunai' : $k->pasien->polis->map(fn ($p) => $p->perusahaan->nama)->implode(', ') }}</span></div>
        </section>
        @if ($k->pasien->kunjungan->isNotEmpty())
        <section class="card p-5 text-sm">
            <h3 class="font-display font-bold mb-2">Kunjungan sebelumnya</h3>
            @foreach ($k->pasien->kunjungan as $r)<a href="{{ route('kunjungan.show', $r) }}" class="flex justify-between py-1 hover:text-brand-700"><span>{{ tgl($r->tanggal) }}</span><span class="text-muted">{{ $r->kode }}</span></a>@endforeach
        </section>
        @endif
        @if ($k->riwayatDiagnosis->isNotEmpty())
        <section class="card p-5 text-sm">
            <h3 class="font-display font-bold mb-2">Log perubahan diagnosis</h3>
            @foreach ($k->riwayatDiagnosis as $r)<div class="py-2 border-t border-line first:border-0"><div class="text-xs text-muted">{{ tgl($r->waktu_ubah, 'D MMM, HH:mm') }}</div><div>{{ $r->alasan }}</div></div>@endforeach
        </section>
        @endif
    </aside>
</form>
@endsection
