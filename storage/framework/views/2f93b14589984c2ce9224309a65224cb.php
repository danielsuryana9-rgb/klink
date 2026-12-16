<?php $__env->startSection('title', $def['judul']); ?>
<?php $__env->startSection('judul', $def['judul']); ?>
<?php $__env->startSection('sub', $def['desk']); ?>
<?php $__env->startSection('aksi'); ?><a href="<?php echo e(route('master.create', $jenis)); ?>" class="btn btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Tambah</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php $label = collect($def['fields'])->mapWithKeys(fn ($f) => [$f[0] => $f[1]]); ?>
<form method="GET" class="mb-4 flex gap-2 max-w-md"><input name="q" value="<?php echo e($q); ?>" class="input" placeholder="Cari <?php echo e(strtolower($def['judul'])); ?>"><button class="btn btn-ghost"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Cari</button></form>
<div class="card overflow-x-auto">
<table class="tbl">
    <thead><tr><?php $__currentLoopData = $def['kolom']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($label[explode(':', $c)[0]] ?? $c); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th></th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <?php $__currentLoopData = $def['kolom']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php [$f, $fmt] = array_pad(explode(':', $c), 2, null); $v = $r->{$f}; ?>
                <td>
                    <?php if($fmt === 'rp'): ?><?php echo e(rupiah($v)); ?>

                    <?php elseif($fmt === 'stok'): ?><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold <?php echo e($v <= 0 ? 'bg-rose-100 text-rose-700' : ($v < 20 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800')); ?>"><?php echo e($v); ?><?php echo e($v <= 0 ? ' · habis' : ''); ?></span>
                    <?php elseif($fmt === 'bool'): ?><?php echo $v ? '<span class="text-emerald-700 font-semibold">Ya</span>' : '<span class="text-rose-700 font-semibold">Tidak</span>'; ?>

                    <?php else: ?> <?php echo e($v ?: "-"); ?> <?php endif; ?>
                </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <td class="text-right whitespace-nowrap">
                <a href="<?php echo e(route('master.edit', ['jenis' => $jenis, 'id' => $r->id])); ?>" class="btn btn-ghost btn-sm">Ubah</a>
                <form method="POST" action="<?php echo e(route('master.destroy', ['jenis' => $jenis, 'id' => $r->id])); ?>" class="inline" onsubmit="return confirm('Hapus data ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">Hapus</button></form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e(count($def['kolom']) + 1); ?>" class="text-center text-muted py-10">Belum ada data.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php echo e($rows->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/master/index.blade.php ENDPATH**/ ?>