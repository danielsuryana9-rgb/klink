<?php $__env->startSection('title', $pasien->exists ? 'Ubah pasien' : 'Pasien baru'); ?>
<?php $__env->startSection('judul', $pasien->exists ? 'Ubah data pasien' : 'Data pasien baru'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e($pasien->exists ? route('pasien.update', $pasien) : route('pasien.store')); ?>" class="card p-6 max-w-3xl space-y-5">
    <?php echo csrf_field(); ?> <?php if($pasien->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <?php if($kembali ?? null): ?><input type="hidden" name="kembali" value="<?php echo e($kembali); ?>"><?php endif; ?>
    <div class="grid sm:grid-cols-2 gap-5">
        <div><label class="label">Nomor identitas (KTP/NIK)</label><input name="no_identitas" class="input" value="<?php echo e(old('no_identitas', $pasien->no_identitas)); ?>" required></div>
        <div><label class="label">Nama lengkap</label><input name="nama" class="input" value="<?php echo e(old('nama', $pasien->nama)); ?>" required></div>
        <div><label class="label">Jenis kelamin</label>
            <select name="jenis_kelamin" class="input" required>
                <?php $__currentLoopData = ['L' => 'Laki-laki', 'P' => 'Perempuan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($v); ?>" <?php if(old('jenis_kelamin', $pasien->jenis_kelamin) === $v): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select></div>
        <div><label class="label">Tanggal lahir</label><input type="date" name="tgl_lahir" class="input" value="<?php echo e(old('tgl_lahir', $pasien->tgl_lahir?->toDateString())); ?>" max="<?php echo e(today()->toDateString()); ?>" required></div>
        <div><label class="label">No. telepon</label><input name="no_telp" class="input" value="<?php echo e(old('no_telp', $pasien->no_telp)); ?>"></div>
        <div><label class="label">Alergi (jika ada)</label><input name="alergi" class="input" value="<?php echo e(old('alergi', $pasien->alergi)); ?>" placeholder="Contoh: penisilin"></div>
    </div>
    <div><label class="label">Alamat</label><textarea name="alamat" rows="2" class="input"><?php echo e(old('alamat', $pasien->alamat)); ?></textarea></div>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan pasien</button><a href="<?php echo e(url()->previous()); ?>" class="btn btn-ghost">Batal</a></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/pasien/form.blade.php ENDPATH**/ ?>