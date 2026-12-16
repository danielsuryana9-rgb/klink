<?php $__env->startSection('title', 'Antrean saya'); ?>
<?php $__env->startSection('judul', 'Antrean saya'); ?>
<?php $__env->startSection('sub', tgl($tanggal, 'dddd, D MMMM Y')); ?>
<?php $__env->startSection('aksi'); ?><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $status,'class' => 'text-sm px-3 py-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($status),'class' => 'text-sm px-3 py-1']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php if($status === 'Tidak Hadir'): ?>
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">Anda ditandai tidak hadir hari ini, sehingga pasien tidak bisa dipanggil. Pasien dipindahkan oleh petugas administrasi.</div>
<?php endif; ?>

<h2 class="font-display font-bold text-xl mb-4">Menunggu (<?php echo e($aktif->count()); ?>)</h2>
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4 mb-10">
    <?php $__empty_1 = true; $__currentLoopData = $aktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="tiket <?php echo e($i === 0 ? 'aktif' : ''); ?>">
            <div class="no"><?php echo e(str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="px-4 py-3 flex-1 min-w-0">
                <a href="<?php echo e(route('pasien.show', $k->pasien)); ?>" class="font-semibold truncate block hover:text-brand-700"><?php echo e($k->pasien->nama); ?></a>
                <div class="text-xs text-muted mb-2"><?php echo e($k->pasien->umur); ?> th · <?php echo e($k->pasien->jenis_kelamin === 'L' ? 'L' : 'P'); ?> <?php if($k->status === 'Dipindahkan'): ?>· <span class="text-amber-700 font-semibold">pindahan</span><?php endif; ?> <?php if($k->pasien->alergi): ?>· <span class="text-rose-700 font-semibold">alergi</span><?php endif; ?></div>
                <form method="POST" action="<?php echo e(route('antrean.panggil', $k)); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary btn-sm" <?php if($status === 'Tidak Hadir'): echo 'disabled'; endif; ?>>Panggil & periksa</button></form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card p-8 text-center text-muted md:col-span-2 xl:col-span-3">Tidak ada pasien yang menunggu.</div>
    <?php endif; ?>
</div>

<h2 class="font-display font-bold text-xl mb-4">Sudah diperiksa hari ini (<?php echo e($selesai->count()); ?>)</h2>
<div class="card overflow-x-auto mb-10">
    <table class="tbl"><thead><tr><th>Antrean</th><th>Pasien</th><th>Waktu</th><th>Status</th><th></th></tr></thead><tbody>
    <?php $__empty_1 = true; $__currentLoopData = $selesai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td class="font-display font-bold"><?php echo e(str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT)); ?></td><td><?php echo e($k->pasien->nama); ?></td><td><?php echo e($k->waktu_periksa ? tgl($k->waktu_periksa, 'HH:mm') : '-'); ?></td><td><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?></td>
            <td class="text-right"><a href="<?php echo e(route('pemeriksaan.form', $k)); ?>" class="btn btn-ghost btn-sm"><?php echo e($k->status === 'Selesai' ? 'Lihat' : 'Ubah / revisi'); ?></a></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="text-center text-muted py-8">Belum ada pasien yang diperiksa.</td></tr>
    <?php endif; ?>
    </tbody></table>
</div>

<?php if($mendatang->isNotEmpty()): ?>
<h2 class="font-display font-bold text-xl mb-4">Terjadwal hari berikutnya</h2>
<div class="card divide-y divide-line"><?php $__currentLoopData = $mendatang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="px-5 py-3 text-sm flex justify-between"><span><?php echo e($k->pasien->nama); ?></span><span class="text-muted"><?php echo e(tgl($k->tanggal)); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/antrean/index.blade.php ENDPATH**/ ?>