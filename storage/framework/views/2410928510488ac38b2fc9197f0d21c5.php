<?php $__env->startSection('title', 'Kehadiran dokter'); ?>
<?php $__env->startSection('judul', 'Kehadiran dokter'); ?>
<?php $__env->startSection('sub', 'Jadwal praktik adalah rencana. Kehadiran adalah fakta pada tanggal tersebut. Ubah status di sini bila dokter berhalangan.'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="mb-6 flex items-end gap-2">
    <div><label class="label">Tanggal</label><input type="date" name="tanggal" value="<?php echo e($tanggal->toDateString()); ?>" class="input" onchange="this.form.submit()"></div>
    <div class="pb-2 text-sm text-muted"><?php echo e(tgl($tanggal, 'dddd')); ?></div>
</form>

<?php if($dokterList->isEmpty()): ?>
    <div class="card p-8 text-center text-muted">Tidak ada dokter berjadwal pada hari <?php echo e(tgl($tanggal, 'dddd')); ?>.</div>
<?php endif; ?>

<div class="space-y-5">
<?php $__currentLoopData = $dokterList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $absen = $d->status_hari === 'Tidak Hadir'; $info = $terdampak[$d->id] ?? null; ?>
    <section class="card <?php echo e($absen ? 'border-rose-300' : ''); ?>">
        <div class="card-h flex-wrap">
            <div>
                <h2 class="font-display font-bold text-lg flex items-center gap-2"><?php echo e($d->nama); ?> <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?></h2>
                <p class="text-sm text-muted"><?php echo e($d->spesialisasi); ?> · <?php echo e(jam($d->jadwal_hari?->jam_mulai)); ?>–<?php echo e(jam($d->jadwal_hari?->jam_selesai)); ?> · <?php echo e($d->jumlah_antrean); ?> pasien aktif</p>
            </div>
            <form method="POST" action="<?php echo e(route('kehadiran.update')); ?>" class="flex flex-wrap items-center gap-2"><?php echo csrf_field(); ?>
                <input type="hidden" name="dokter_id" value="<?php echo e($d->id); ?>"><input type="hidden" name="tanggal" value="<?php echo e($tanggal->toDateString()); ?>">
                <?php if($absen): ?>
                    <input type="hidden" name="status" value="Hadir"><button class="btn btn-ghost btn-sm">Tandai hadir</button>
                <?php else: ?>
                    <input type="hidden" name="status" value="Tidak Hadir"><input name="keterangan" class="input !w-48 !py-1.5" placeholder="Alasan (opsional)"><button class="btn btn-danger btn-sm">Tandai tidak hadir</button>
                <?php endif; ?>
            </form>
        </div>

        <?php if($absen && $info): ?>
            <div class="p-5">
                <?php if($info['pasien']->isEmpty()): ?>
                    <p class="text-sm text-muted">Tidak ada pasien aktif yang perlu dipindahkan.</p>
                <?php else: ?>
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <p class="text-sm"><b><?php echo e($info['pasien']->count()); ?> pasien</b> sudah terdaftar dan harus dipindahkan ke dokter lain yang berjadwal hari ini.</p>
                        <?php if($info['pengganti']->isNotEmpty()): ?>
                        <form method="POST" action="<?php echo e(route('kehadiran.pindah-semua')); ?>" class="flex items-center gap-2"><?php echo csrf_field(); ?>
                            <input type="hidden" name="dokter_asal_id" value="<?php echo e($d->id); ?>"><input type="hidden" name="tanggal" value="<?php echo e($tanggal->toDateString()); ?>">
                            <select name="dokter_tujuan_id" class="input !py-1.5"><?php $__currentLoopData = $info['pengganti']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>"><?php echo e($g->nama); ?> (<?php echo e($g->jumlah_antrean); ?> antrean)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                            <button class="btn btn-primary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'swap','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'swap','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Pindahkan semua</button>
                        </form>
                        <?php endif; ?>
                    </div>
                    <?php if($info['pengganti']->isEmpty()): ?>
                        <div class="rounded-lg bg-amber-50 border border-amber-200 px-3 py-2 text-sm text-amber-900 mb-3">Tidak ada dokter pengganti yang berjadwal dan hadir pada hari ini.</div>
                    <?php endif; ?>
                    <div class="divide-y divide-line border border-line rounded-xl">
                    <?php $__currentLoopData = $info['pasien']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                            <div><div class="font-semibold"><?php echo e($kj->pasien->nama); ?></div><div class="text-xs text-muted"><?php echo e($kj->kode); ?> · antrean <?php echo e($kj->no_antrian); ?></div></div>
                            <?php if($info['pengganti']->isNotEmpty()): ?>
                            <form method="POST" action="<?php echo e(route('kunjungan.pindah', $kj)); ?>" class="flex items-center gap-2"><?php echo csrf_field(); ?>
                                <select name="dokter_tujuan_id" class="input !py-1.5 !w-56"><?php $__currentLoopData = $info['pengganti']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>"><?php echo e($g->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                <button class="btn btn-ghost btn-sm">Pindahkan</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/kehadiran/index.blade.php ENDPATH**/ ?>