<?php $__env->startSection('title', $dokter->exists ? 'Ubah dokter' : 'Dokter baru'); ?>
<?php $__env->startSection('judul', $dokter->exists ? 'Ubah dokter' : 'Dokter baru'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e($dokter->exists ? route('dokter.update', $dokter) : route('dokter.store')); ?>" class="card p-6 max-w-3xl space-y-6">
    <?php echo csrf_field(); ?> <?php if($dokter->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="grid sm:grid-cols-2 gap-5">
        <div><label class="label">Nama dokter</label><input name="nama" class="input" value="<?php echo e(old('nama', $dokter->nama)); ?>" required></div>
        <div><label class="label">Spesialisasi</label><input name="spesialisasi" class="input" value="<?php echo e(old('spesialisasi', $dokter->spesialisasi)); ?>" required></div>
        <div><label class="label">Tarif konsultasi (Rp)</label><input type="number" min="0" name="tarif_konsultasi" class="input" value="<?php echo e(old('tarif_konsultasi', $dokter->tarif_konsultasi ?? 75000)); ?>" required></div>
        <label class="flex items-center gap-2 text-sm pt-7"><input type="checkbox" name="aktif" value="1" <?php if(old('aktif', $dokter->aktif)): echo 'checked'; endif; ?> class="rounded border-line text-brand-600"> Dokter aktif</label>
    </div>
    <div>
        <h2 class="font-display font-bold mb-3">Jadwal praktik mingguan</h2>
        <div class="space-y-2">
        <?php $__currentLoopData = config('klinik.hari'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $j = $jadwal[$no] ?? null; ?>
            <div class="grid grid-cols-[110px_1fr_1fr] items-center gap-3" x-data="{ on: <?php echo e($j ? 'true' : 'false'); ?> }">
                <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="jadwal[<?php echo e($no); ?>][aktif]" value="1" x-model="on" class="rounded border-line text-brand-600"> <?php echo e($nama); ?></label>
                <input type="time" name="jadwal[<?php echo e($no); ?>][mulai]" value="<?php echo e($j ? jam($j->jam_mulai) : '08:00'); ?>" class="input" :disabled="!on">
                <input type="time" name="jadwal[<?php echo e($no); ?>][selesai]" value="<?php echo e($j ? jam($j->jam_selesai) : '14:00'); ?>" class="input" :disabled="!on">
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php if (! ($dokter->exists)): ?>
        <div class="border-t border-line pt-5">
            <h2 class="font-display font-bold mb-1">Akun login (opsional)</h2>
            <p class="text-sm text-muted mb-3">Isi bila dokter ini perlu masuk ke sistem untuk memeriksa pasien.</p>
            <div class="grid sm:grid-cols-2 gap-5">
                <div><label class="label">Email</label><input type="email" name="email" class="input" value="<?php echo e(old('email')); ?>"></div>
                <div><label class="label">Kata sandi</label><input type="password" name="password" class="input" placeholder="Default: password"></div>
            </div>
        </div>
    <?php endif; ?>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="<?php echo e(route('dokter.index')); ?>" class="btn btn-ghost">Batal</a></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/dokter/form.blade.php ENDPATH**/ ?>