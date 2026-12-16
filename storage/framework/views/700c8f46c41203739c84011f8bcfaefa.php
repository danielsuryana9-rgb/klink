<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('judul', 'Halo, ' . auth()->user()->name); ?>
<?php $__env->startSection('sub', $statusSaya === 'Hadir' ? 'Berikut antrean pasien Anda hari ini.' : 'Anda ditandai tidak hadir hari ini. Pasien Anda dipindahkan oleh petugas administrasi.'); ?>
<?php $__env->startSection('aksi'); ?>
    <a href="<?php echo e(route('antrean.index')); ?>" class="btn btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'stethoscope','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'stethoscope','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Buka antrean</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="grid sm:grid-cols-3 gap-4 mb-8">
    <div class="card px-5 py-4"><div class="text-sm text-muted">Menunggu</div><div class="font-display font-extrabold text-4xl mt-1 text-brand-700"><?php echo e($antrean->count()); ?></div></div>
    <div class="card px-5 py-4"><div class="text-sm text-muted">Sudah diperiksa</div><div class="font-display font-extrabold text-4xl mt-1"><?php echo e($selesaiHariIni); ?></div></div>
    <div class="card px-5 py-4"><div class="text-sm text-muted">Status hari ini</div><div class="mt-2"><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $statusSaya,'class' => 'text-sm px-3 py-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($statusSaya),'class' => 'text-sm px-3 py-1']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></div></div>
</div>

<h2 class="font-display font-bold text-xl mb-4">Antrean Anda</h2>
<div class="grid md:grid-cols-2 gap-4 max-w-4xl">
    <?php $__empty_1 = true; $__currentLoopData = $antrean; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="tiket <?php echo e($i === 0 ? 'aktif' : ''); ?>">
            <div class="no"><?php echo e(str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="px-4 py-3 flex-1 min-w-0">
                <div class="font-semibold truncate"><?php echo e($k->pasien->nama); ?></div>
                <div class="text-xs text-muted mb-2"><?php echo e($k->pasien->umur); ?> th · <?php echo e($k->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></div>
                <form method="POST" action="<?php echo e(route('antrean.panggil', $k)); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary btn-sm">Panggil & periksa</button></form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card p-8 text-center text-muted md:col-span-2">Tidak ada pasien yang menunggu.</div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/dashboard/dokter.blade.php ENDPATH**/ ?>