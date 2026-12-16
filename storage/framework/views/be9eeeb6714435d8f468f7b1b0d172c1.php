<?php $__env->startSection('title', 'Pemeriksaan'); ?>
<?php $__env->startSection('judul', 'Pemeriksaan: ' . $k->pasien->nama); ?>
<?php $__env->startSection('sub', $k->kode . ' · antrean ' . str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT) . ' · ' . $k->pasien->umur . ' th'); ?>
<?php $__env->startSection('aksi'); ?><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $k->status,'class' => 'text-sm px-3 py-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($k->status),'class' => 'text-sm px-3 py-1']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?><a href="<?php echo e(route('antrean.index')); ?>" class="btn btn-ghost">Kembali ke antrean</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php if($terkunci): ?>
    <div class="mb-5 rounded-xl border border-slate-300 bg-slate-100 px-4 py-3 text-sm">Transaksi sudah ditutup. Data pemeriksaan tidak boleh diubah langsung.</div>
<?php elseif($k->tagihan): ?>
    <div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">Tagihan sudah dibuat. Perubahan diagnosis akan dicatat di log audit dan tagihan dihitung ulang sebagai revisi.</div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('pemeriksaan.simpan', $k)); ?>" class="grid lg:grid-cols-3 gap-6"
      x-data="{
        diag: <?php echo \Illuminate\Support\Js::from($awal['diagnosis'])->toHtml() ?>, tind: <?php echo \Illuminate\Support\Js::from($awal['tindakan'])->toHtml() ?>, obat: <?php echo \Illuminate\Support\Js::from($awal['obat'])->toHtml() ?>,
        meta: <?php echo \Illuminate\Support\Js::from($obatList->mapWithKeys(fn ($o) => [$o->id => ['stok' => $o->stok, 'satuan' => $o->satuan]]))->toHtml() ?>,
        kurang(r) { const m = this.meta[r.obat_id]; return m && Number(r.jumlah || 0) > m.stok; }
      }"
      x-init="if (!diag.length) diag.push({ diagnosis_id: '', jenis: 'Utama' })">
    <?php echo csrf_field(); ?>
    <fieldset <?php if($terkunci): echo 'disabled'; endif; ?> class="lg:col-span-2 space-y-6 min-w-0">
        <section class="card p-5 space-y-4">
            <h2 class="font-display font-bold text-lg">Anamnesis & pemeriksaan</h2>
            <div>
                <div class="label">Keluhan dari pendaftaran</div>
                <div class="rounded-xl border border-line bg-slate-50 px-3 py-2 text-sm whitespace-pre-line"><?php echo e($k->keluhan ?: 'Belum ada keluhan yang tercatat saat pendaftaran.'); ?></div>
            </div>
            <div><label class="label">Hasil pemeriksaan</label><textarea name="hasil_pemeriksaan" rows="3" class="input" required><?php echo e(old('hasil_pemeriksaan', $k->hasil_pemeriksaan)); ?></textarea></div>
            <div><label class="label">Catatan tambahan</label><textarea name="catatan_tambahan" rows="2" class="input"><?php echo e(old('catatan_tambahan', $k->catatan_tambahan)); ?></textarea></div>
        </section>

        <section class="card p-5">
            <div class="flex items-center justify-between mb-3"><h2 class="font-display font-bold text-lg">Diagnosis <span class="text-sm font-normal text-muted">(minimal 1)</span></h2>
                <button type="button" @click="diag.push({ diagnosis_id: '', jenis: 'Sekunder' })" class="btn btn-ghost btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Tambah</button></div>
            <div class="space-y-2">
                <template x-for="(row, i) in diag" :key="i">
                    <div class="grid grid-cols-[1fr_120px_36px] gap-2 items-center">
                        <select :name="`diagnosis[${i}][diagnosis_id]`" x-model="row.diagnosis_id" class="input" required>
                            <option value="">Pilih diagnosis…</option>
                            <?php $__currentLoopData = $diagnosisList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->id); ?>"><?php echo e($d->kode); ?> · <?php echo e($d->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select :name="`diagnosis[${i}][jenis]`" x-model="row.jenis" class="input"><option>Utama</option><option>Sekunder</option></select>
                        <button type="button" @click="diag.splice(i, 1)" x-show="diag.length > 1" class="p-2 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus baris"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                    </div>
                </template>
            </div>
            <?php if($sudahDiperiksa): ?>
                <div class="mt-4 pt-4 border-t border-line">
                    <label class="label">Alasan perubahan diagnosis <span class="text-muted font-normal">(wajib diisi bila diagnosis diubah)</span></label>
                    <input name="alasan_perubahan" value="<?php echo e(old('alasan_perubahan')); ?>" class="input" placeholder="Contoh: hasil lab menunjukkan diagnosis lain">
                </div>
            <?php endif; ?>
        </section>

        <section class="card p-5">
            <div class="flex items-center justify-between mb-3"><h2 class="font-display font-bold text-lg">Tindakan <span class="text-sm font-normal text-muted">(boleh kosong)</span></h2>
                <button type="button" @click="tind.push({ tindakan_id: '', jumlah: 1 })" class="btn btn-ghost btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Tambah</button></div>
            <p x-show="!tind.length" class="text-sm text-muted">Belum ada tindakan.</p>
            <div class="space-y-2">
                <template x-for="(row, i) in tind" :key="i">
                    <div class="grid grid-cols-[1fr_90px_36px] gap-2 items-center">
                        <select :name="`tindakan[${i}][tindakan_id]`" x-model="row.tindakan_id" class="input" required>
                            <option value="">Pilih tindakan…</option>
                            <?php $__currentLoopData = $tindakanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>"><?php echo e($t->nama); ?> · <?php echo e(rupiah($t->tarif)); ?><?php echo e($t->ditanggung_asuransi ? '' : ' (non-asuransi)'); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <input type="number" min="1" :name="`tindakan[${i}][jumlah]`" x-model="row.jumlah" class="input" aria-label="Jumlah">
                        <button type="button" @click="tind.splice(i, 1)" class="p-2 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus baris"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                    </div>
                </template>
            </div>
        </section>

        <section class="card p-5">
            <div class="flex items-center justify-between mb-3"><h2 class="font-display font-bold text-lg">Resep obat <span class="text-sm font-normal text-muted">(boleh kosong)</span></h2>
                <?php if (! ($resepTerkunci)): ?><button type="button" @click="obat.push({ obat_id: '', jumlah: 1, aturan_pakai: '' })" class="btn btn-ghost btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Tambah obat</button><?php endif; ?></div>
            <?php if($resepTerkunci): ?>
                <div class="rounded-lg bg-slate-100 px-3 py-2 text-sm mb-3">Resep berstatus <b><?php echo e($k->resep->status); ?></b> sehingga tidak bisa diubah. Isian obat di bawah hanya untuk dilihat.</div>
            <?php endif; ?>
            <p x-show="!obat.length" class="text-sm text-muted">Tidak ada resep.</p>
            <div class="space-y-3">
                <template x-for="(row, i) in obat" :key="i">
                    <div class="rounded-xl border border-line p-3" :class="kurang(row) ? 'border-amber-400 bg-amber-50/50' : ''">
                        <div class="grid grid-cols-[1fr_90px_36px] gap-2 items-center">
                            <select :name="`obat[${i}][obat_id]`" x-model="row.obat_id" class="input" required>
                                <option value="">Pilih obat…</option>
                                <?php $__currentLoopData = $obatList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($o->id); ?>"><?php echo e($o->nama); ?> · stok <?php echo e($o->stok); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <input type="number" min="1" :name="`obat[${i}][jumlah]`" x-model="row.jumlah" class="input" aria-label="Jumlah">
                            <button type="button" @click="obat.splice(i, 1)" class="p-2 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus obat"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                        </div>
                        <input :name="`obat[${i}][aturan_pakai]`" x-model="row.aturan_pakai" class="input mt-2" placeholder="Aturan pakai, contoh: 3 × sehari sesudah makan">
                        <p x-show="kurang(row)" x-cloak class="mt-2 flex items-center gap-1.5 text-sm text-amber-800"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                            <span x-text="meta[row.obat_id].stok <= 0 ? 'Stok obat ini habis.' : 'Stok hanya ' + meta[row.obat_id].stok + ' ' + meta[row.obat_id].satuan + '.'"></span> Resep tetap bisa disimpan.</p>
                    </div>
                </template>
            </div>
        </section>

        <?php if (! ($terkunci)): ?>
            <div class="flex gap-2"><button class="btn btn-primary px-6"><?php echo e($sudahDiperiksa ? 'Simpan revisi' : 'Simpan pemeriksaan'); ?></button></div>
        <?php endif; ?>
    </fieldset>

    <aside class="space-y-6 self-start">
        <section class="card p-5 text-sm space-y-2">
            <h3 class="font-display font-bold mb-1">Data pasien</h3>
            <div class="flex justify-between"><span class="text-muted">Nama</span><span class="font-semibold text-right"><?php echo e($k->pasien->nama); ?></span></div>
            <div class="flex justify-between"><span class="text-muted">Jenis kelamin</span><span><?php echo e($k->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></span></div>
            <div class="flex justify-between"><span class="text-muted">Alergi</span><span class="<?php echo e($k->pasien->alergi ? 'text-rose-700 font-semibold' : ''); ?>"><?php echo e($k->pasien->alergi ?: 'Tidak ada'); ?></span></div>
            <div class="flex justify-between"><span class="text-muted">Asuransi</span><span><?php echo e($k->pasien->polis->isEmpty() ? 'Tunai' : $k->pasien->polis->map(fn ($p) => $p->perusahaan->nama)->implode(', ')); ?></span></div>
        </section>
        <?php if($k->pasien->kunjungan->isNotEmpty()): ?>
        <section class="card p-5 text-sm">
            <h3 class="font-display font-bold mb-2">Kunjungan sebelumnya</h3>
            <?php $__currentLoopData = $k->pasien->kunjungan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('kunjungan.show', $r)); ?>" class="flex justify-between py-1 hover:text-brand-700"><span><?php echo e(tgl($r->tanggal)); ?></span><span class="text-muted"><?php echo e($r->kode); ?></span></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
        <?php endif; ?>
        <?php if($k->riwayatDiagnosis->isNotEmpty()): ?>
        <section class="card p-5 text-sm">
            <h3 class="font-display font-bold mb-2">Log perubahan diagnosis</h3>
            <?php $__currentLoopData = $k->riwayatDiagnosis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="py-2 border-t border-line first:border-0"><div class="text-xs text-muted"><?php echo e(tgl($r->waktu_ubah, 'D MMM, HH:mm')); ?></div><div><?php echo e($r->alasan); ?></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
        <?php endif; ?>
    </aside>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/pemeriksaan/form.blade.php ENDPATH**/ ?>