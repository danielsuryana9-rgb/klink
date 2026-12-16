<?php $__env->startSection('title', $def['judul']); ?>
<?php $__env->startSection('judul', ($row->exists ? 'Ubah ' : 'Tambah ') . strtolower($def['judul'])); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e($row->exists ? route('master.update', ['jenis' => $jenis, 'id' => $row->id]) : route('master.store', $jenis)); ?>" class="card p-6 max-w-xl space-y-5">
    <?php echo csrf_field(); ?> <?php if($row->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <?php $__currentLoopData = $def['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$nama, $label, $tipe]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($tipe === 'checkbox'): ?>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="<?php echo e($nama); ?>" value="1" <?php if(old($nama, $row->exists ? $row->{$nama} : true)): echo 'checked'; endif; ?> class="rounded border-line text-brand-600"> <?php echo e($label); ?></label>
        <?php else: ?>
            <div><label class="label"><?php echo e($label); ?></label><input type="<?php echo e($tipe); ?>" name="<?php echo e($nama); ?>" value="<?php echo e(old($nama, $row->{$nama})); ?>" class="input" <?php if($tipe === 'number'): ?> min="0" <?php endif; ?>></div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="<?php echo e(route('master.index', $jenis)); ?>" class="btn btn-ghost">Batal</a></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/master/form.blade.php ENDPATH**/ ?>