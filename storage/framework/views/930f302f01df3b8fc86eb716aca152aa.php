<?php $__env->startSection('title', 'Dokter'); ?>
<?php $__env->startSection('judul', 'Dokter & jadwal praktik'); ?>
<?php $__env->startSection('sub', 'Jadwal praktik adalah rencana mingguan. Kehadiran per tanggal diatur di menu Kehadiran dokter.'); ?>
<?php $__env->startSection('aksi'); ?><a href="<?php echo e(route('dokter.create')); ?>" class="btn btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Dokter baru</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
<?php $__currentLoopData = $dokter; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <section class="card p-5 <?php echo e($d->aktif ? '' : 'opacity-60'); ?>">
        <div class="flex items-start justify-between gap-2">
            <div><h2 class="font-display font-bold text-lg leading-tight"><?php echo e($d->nama); ?></h2><p class="text-sm text-muted"><?php echo e($d->spesialisasi); ?> · <?php echo e(rupiah($d->tarif_konsultasi)); ?></p></div>
            <a href="<?php echo e(route('dokter.edit', $d)); ?>" class="btn btn-ghost btn-sm">Ubah</a>
        </div>
        <div class="mt-4 grid grid-cols-7 gap-1 text-center">
            <?php $__currentLoopData = config('klinik.hari'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $j = $d->jadwal->firstWhere('hari', $no); ?>
                <div class="rounded-lg py-1.5 <?php echo e($j ? 'bg-brand-100 text-brand-800' : 'bg-paper text-slate-400'); ?>" title="<?php echo e($j ? jam($j->jam_mulai) . '–' . jam($j->jam_selesai) : 'Libur'); ?>">
                    <div class="text-[11px] font-semibold"><?php echo e(mb_substr($nama, 0, 3)); ?></div>
                    <div class="text-[10px]"><?php echo e($j ? jam($j->jam_mulai) : '–'); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="mt-3 text-xs text-muted"><?php echo e($d->kunjungan_count); ?> kunjungan tercatat<?php echo e($d->aktif ? '' : ' · nonaktif'); ?></p>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/dokter/index.blade.php ENDPATH**/ ?>