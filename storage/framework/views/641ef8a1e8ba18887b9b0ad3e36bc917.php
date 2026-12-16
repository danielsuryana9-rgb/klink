<?php $__env->startSection('title', 'Pendaftaran'); ?>
<?php $__env->startSection('judul', 'Pendaftaran kunjungan'); ?>
<?php $__env->startSection('sub', 'Mulai dari nomor identitas. Sistem mencari apakah pasien sudah pernah berobat.'); ?>
<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-[360px_1fr] gap-6 items-start">
    <section class="card p-5">
        <div class="flex items-center gap-2 mb-3"><span class="grid place-items-center w-7 h-7 rounded-full bg-pine text-white text-sm font-bold">1</span><h2 class="font-display font-bold">Cari pasien</h2></div>
        <form method="GET" class="space-y-3">
            <div><label class="label">Nomor identitas</label><input name="no_identitas" value="<?php echo e($noId); ?>" class="input" placeholder="Masukkan NIK/KTP" autofocus></div>
            <div><label class="label">Tanggal kunjungan</label><input type="date" name="tanggal" value="<?php echo e($tanggal->toDateString()); ?>" min="<?php echo e(today()->toDateString()); ?>" class="input"></div>
            <button class="btn btn-primary w-full"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Cari pasien</button>
        </form>

        <?php if($noId !== '' && $pasien): ?>
            <div class="mt-5 rounded-xl bg-brand-50 border border-brand-100 p-4">
                <div class="flex items-center justify-between mb-2"><span class="text-xs font-semibold text-brand-700">Pasien lama</span><a href="<?php echo e(route('pasien.show', $pasien)); ?>" class="text-xs text-brand-700 underline">Lihat data</a></div>
                <div class="font-display font-bold text-lg"><?php echo e($pasien->nama); ?></div>
                <div class="text-sm text-muted"><?php echo e($pasien->umur); ?> th · <?php echo e($pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?> · <?php echo e($pasien->no_telp ?: 'tanpa telepon'); ?></div>
                <?php if($pasien->alergi): ?><div class="mt-2 text-sm text-rose-700 font-semibold">Alergi: <?php echo e($pasien->alergi); ?></div><?php endif; ?>
                <div class="mt-2 flex flex-wrap gap-1.5"><?php $__empty_1 = true; $__currentLoopData = $pasien->polis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><span class="text-xs text-muted">Tanpa asuransi</span><?php endif; ?></div>
            </div>
            <?php if($riwayat->isNotEmpty()): ?>
                <div class="mt-4"><div class="text-xs font-semibold text-muted mb-2">Kunjungan terakhir</div>
                    <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="text-sm flex justify-between py-1"><span><?php echo e(tgl($r->tanggal)); ?> · <?php echo e($r->dokter->nama); ?></span><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $r->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <section>
        <?php if($noId === ''): ?>
            <div class="card p-10 text-center text-muted">Masukkan nomor identitas untuk memulai pendaftaran.</div>
        <?php elseif(! $pasien): ?>
            <div class="card p-6">
                <div class="flex items-center gap-2 mb-1"><span class="rounded-full bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5">Pasien baru</span></div>
                <h2 class="font-display font-bold text-xl">Nomor <?php echo e($noId); ?> belum terdaftar</h2>
                <p class="text-muted mt-1 mb-5">Buat data pasien terlebih dahulu. Setelah tersimpan, Anda kembali ke halaman ini untuk memilih dokter.</p>
                <a href="<?php echo e(route('pasien.create', ['no_identitas' => $noId, 'kembali' => 'pendaftaran'])); ?>" class="btn btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Buat data pasien</a>
            </div>
        <?php else: ?>
            <div class="flex items-center gap-2 mb-3"><span class="grid place-items-center w-7 h-7 rounded-full bg-pine text-white text-sm font-bold">2</span><h2 class="font-display font-bold">Pilih dokter · <?php echo e(tgl($tanggal, 'dddd, D MMMM Y')); ?></h2></div>
            <?php if($dokterList->isEmpty()): ?>
                <div class="card p-8 text-center text-muted">Tidak ada dokter berjadwal pada tanggal ini. Pilih tanggal lain.</div>
            <?php else: ?>
            <form method="POST" action="<?php echo e(route('pendaftaran.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="pasien_id" value="<?php echo e($pasien->id); ?>">
                <input type="hidden" name="tanggal" value="<?php echo e($tanggal->toDateString()); ?>">
                <div class="card p-4">
                    <label for="keluhan" class="label">Keluhan pasien saat ini</label>
                    <textarea id="keluhan" name="keluhan" rows="3" maxlength="2000" class="input" placeholder="Tuliskan keluhan untuk kunjungan ini, bukan riwayat sebelumnya" required><?php echo e(old('keluhan')); ?></textarea>
                    <p class="text-xs text-muted mt-1">Keluhan ini disimpan pada kunjungan baru untuk dilihat dokter saat pemeriksaan.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <?php $__currentLoopData = $dokterList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $hadir = $d->status_hari === 'Hadir'; ?>
                        <div class="card p-4 <?php echo e($hadir ? '' : 'opacity-70'); ?>">
                            <div class="flex items-start justify-between gap-2">
                                <div><div class="font-display font-bold leading-tight"><?php echo e($d->nama); ?></div><div class="text-sm text-muted"><?php echo e($d->spesialisasi); ?></div></div>
                                <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $d->status_hari]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($d->status_hari)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
                            </div>
                            <div class="mt-3 text-sm text-muted"><?php echo e(jam($d->jadwal_hari?->jam_mulai)); ?>–<?php echo e(jam($d->jadwal_hari?->jam_selesai)); ?> · <?php echo e($d->jumlah_antrean); ?> antrean · <?php echo e(rupiah($d->tarif_konsultasi)); ?></div>
                            <button type="submit" name="dokter_id" value="<?php echo e($d->id); ?>" class="btn btn-primary w-full mt-3" <?php if(! $hadir): echo 'disabled'; endif; ?>><?php echo e($hadir ? 'Daftarkan ke dokter ini' : 'Dokter tidak hadir'); ?></button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </form>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/pendaftaran/index.blade.php ENDPATH**/ ?>