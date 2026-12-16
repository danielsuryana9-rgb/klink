
<?php if($dokterList->isEmpty()): ?>
    <div class="card p-8 text-center text-muted">Tidak ada dokter yang berjadwal hari ini.</div>
<?php else: ?>
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
    <?php $__currentLoopData = $dokterList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $daftar = ($kunjunganHariIni[$d->id] ?? collect())->where('status', '!=', 'Batal');
            $berikut = $daftar->whereIn('status', ['Terdaftar', 'Dipindahkan'])->first();
        ?>
        <section>
            <div class="flex items-start justify-between gap-2 mb-3">
                <div>
                    <h3 class="font-display font-bold text-lg leading-tight"><?php echo e($d->nama); ?></h3>
                    <p class="text-sm text-muted"><?php echo e($d->spesialisasi); ?> · <?php echo e(jam($d->jadwal_hari?->jam_mulai)); ?>–<?php echo e(jam($d->jadwal_hari?->jam_selesai)); ?></p>
                </div>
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
            <div class="space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $daftar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php $selesai = in_array($k->status, ['Diperiksa', 'Selesai']); $aktif = $berikut && $berikut->id === $k->id && $d->status_hari === 'Hadir'; ?>
                    <a href="<?php echo e(route('kunjungan.show', $k)); ?>" class="tiket <?php echo e($selesai ? 'selesai' : ''); ?> <?php echo e($aktif ? 'aktif berdenyut' : ''); ?> hover:border-brand-500 transition">
                        <div class="no"><?php echo e(str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT)); ?></div>
                        <div class="px-4 py-3 min-w-0 flex-1">
                            <div class="font-semibold truncate"><?php echo e($k->pasien->nama); ?></div>
                            <div class="mt-1"><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?></div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-xl border border-dashed border-line px-4 py-6 text-center text-sm text-muted">
                        <?php echo e($d->status_hari === 'Hadir' ? 'Belum ada pasien terdaftar.' : 'Dokter tidak hadir.'); ?>

                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php /**PATH D:\pictures\SI\klinik\resources\views/partials/board.blade.php ENDPATH**/ ?>