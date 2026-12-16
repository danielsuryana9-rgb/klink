<?php $__env->startSection('title', $pasien->nama); ?>
<?php $__env->startSection('judul', $pasien->nama); ?>
<?php $__env->startSection('sub', 'No. identitas ' . $pasien->no_identitas); ?>
<?php $__env->startSection('aksi'); ?>
    <?php if(auth()->user()->role === 'admin'): ?>
        <a href="<?php echo e(route('pasien.edit', $pasien)); ?>" class="btn btn-ghost"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Ubah</a>
        <a href="<?php echo e(route('pendaftaran.index', ['no_identitas' => $pasien->no_identitas])); ?>" class="btn btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clipboard','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clipboard','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Daftarkan kunjungan</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="space-y-6">
        <section class="card p-5">
            <div class="flex items-center gap-4 mb-4">
                <span class="grid place-items-center w-14 h-14 rounded-full bg-brand-100 text-brand-800 font-display font-bold text-xl"><?php echo e($pasien->inisial); ?></span>
                <div><div class="font-semibold"><?php echo e($pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?>, <?php echo e($pasien->umur); ?> tahun</div><div class="text-sm text-muted">Lahir <?php echo e(tgl($pasien->tgl_lahir)); ?></div></div>
            </div>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-3"><dt class="text-muted">Telepon</dt><dd><?php echo e($pasien->no_telp ?: '-'); ?></dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Alamat</dt><dd class="text-right"><?php echo e($pasien->alamat ?: '-'); ?></dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Alergi</dt><dd class="text-right <?php echo e($pasien->alergi ? 'text-rose-700 font-semibold' : ''); ?>"><?php echo e($pasien->alergi ?: 'Tidak ada'); ?></dd></div>
            </dl>
        </section>

        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Polis asuransi</h2></div>
            <div class="divide-y divide-line">
                <?php $__empty_1 = true; $__currentLoopData = $pasien->polis->sortBy('prioritas'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="px-5 py-3 flex items-start justify-between gap-3">
                        <div class="text-sm">
                            <div class="flex items-center gap-2 font-semibold"><?php echo e($p->perusahaan->nama); ?> <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $p->prioritas]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p->prioritas)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></div>
                            <div class="text-muted"><?php echo e($p->no_polis); ?> · menanggung <?php echo e($p->persen_tanggungan); ?>%<?php if($p->plafon): ?>, plafon <?php echo e(rupiah($p->plafon)); ?><?php endif; ?></div>
                            <div class="text-xs text-muted">Komponen: <?php echo e(implode(', ', $p->daftarMenanggung())); ?><?php if($p->berlaku_sampai): ?> · s.d. <?php echo e(tgl($p->berlaku_sampai)); ?><?php endif; ?></div>
                        </div>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <form method="POST" action="<?php echo e(route('polis.destroy', $p)); ?>" onsubmit="return confirm('Hapus polis ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="p-1.5 rounded hover:bg-rose-50 text-rose-600" aria-label="Hapus polis"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button></form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-6 text-sm text-muted text-center">Belum ada polis. Pasien membayar tunai.</p>
                <?php endif; ?>
            </div>
            <?php if(auth()->user()->role === 'admin' && $pasien->polis->count() < 2): ?>
                <details class="border-t border-line">
                    <summary class="px-5 py-3 text-sm font-semibold text-brand-700 cursor-pointer">Tambah polis</summary>
                    <form method="POST" action="<?php echo e(route('polis.store', $pasien)); ?>" class="px-5 pb-5 space-y-3"><?php echo csrf_field(); ?>
                        <div><label class="label">Perusahaan asuransi</label><select name="perusahaan_asuransi_id" class="input" required><?php $__currentLoopData = $perusahaan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>"><?php echo e($a->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="label">No. polis</label><input name="no_polis" class="input" required></div>
                            <div><label class="label">Prioritas</label><select name="prioritas" class="input"><?php $__currentLoopData = ['Primer', 'Sekunder']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (! ($pasien->polis->contains('prioritas', $pr))): ?><option><?php echo e($pr); ?></option><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                            <div><label class="label">Tanggungan (%)</label><input type="number" name="persen_tanggungan" value="80" min="1" max="100" class="input" required></div>
                            <div><label class="label">Plafon (Rp)</label><input type="number" name="plafon" min="0" class="input" placeholder="Opsional"></div>
                        </div>
                        <div><label class="label">Komponen yang ditanggung</label>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm"><?php $__currentLoopData = config('klinik.jenis_biaya'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="flex items-center gap-1.5"><input type="checkbox" name="menanggung[]" value="<?php echo e($v); ?>" checked class="rounded border-line text-brand-600"><?php echo e($l); ?></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
                        <div><label class="label">Berlaku sampai</label><input type="date" name="berlaku_sampai" class="input"></div>
                        <button class="btn btn-primary btn-sm">Simpan polis</button>
                    </form>
                </details>
            <?php endif; ?>
        </section>
    </div>

    <section class="card lg:col-span-2 self-start">
        <div class="card-h"><h2 class="font-display font-bold">Riwayat kunjungan</h2><span class="text-sm text-muted"><?php echo e($pasien->kunjungan->count()); ?> kunjungan</span></div>
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>Kode</th><th>Dokter</th><th>Status</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pasien->kunjungan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><?php echo e(tgl($k->tanggal)); ?></td><td><a class="font-semibold text-brand-700" href="<?php echo e(route('kunjungan.show', $k)); ?>"><?php echo e($k->kode); ?></a></td><td><?php echo e($k->dokter->nama); ?></td><td><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $k->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($k->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-muted py-8">Belum pernah berobat.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/pasien/show.blade.php ENDPATH**/ ?>