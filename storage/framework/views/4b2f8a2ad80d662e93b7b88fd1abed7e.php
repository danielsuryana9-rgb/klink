<?php $__env->startSection('title', $kunjungan->kode); ?>
<?php $__env->startSection('judul', 'Kunjungan ' . $kunjungan->kode); ?>
<?php $__env->startSection('sub', tgl($kunjungan->tanggal, 'dddd, D MMMM Y') . ' · ' . $kunjungan->dokter->nama); ?>
<?php $__env->startSection('aksi'); ?>
    <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $kunjungan->status,'class' => 'text-sm px-3 py-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kunjungan->status),'class' => 'text-sm px-3 py-1']); ?>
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
    <?php if(auth()->user()->role === 'kasir' && in_array($kunjungan->status, ['Diperiksa', 'Selesai'])): ?>
        <a href="<?php echo e(route('kasir.show', $kunjungan)); ?>" class="btn btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Buka tagihan</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php $k = $kunjungan; $role = auth()->user()->role; ?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <section class="card p-5 flex items-center gap-5">
            <div class="tiket w-28 h-20 shrink-0"><div class="no w-full border-0 text-4xl"><?php echo e(str_pad($k->no_antrian, 2, '0', STR_PAD_LEFT)); ?></div></div>
            <div>
                <a href="<?php echo e(route('pasien.show', $k->pasien)); ?>" class="font-display font-bold text-xl hover:text-brand-700"><?php echo e($k->pasien->nama); ?></a>
                <div class="text-sm text-muted"><?php echo e($k->pasien->umur); ?> th · <?php echo e($k->pasien->no_identitas); ?></div>
                <?php if($k->pasien->alergi): ?><div class="text-sm text-rose-700 font-semibold mt-1">Alergi: <?php echo e($k->pasien->alergi); ?></div><?php endif; ?>
            </div>
        </section>

        <?php if($k->status === 'Batal'): ?>
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900"><b>Dibatalkan</b> pada <?php echo e(tgl($k->waktu_batal, 'D MMM Y, HH:mm')); ?>. Alasan: <?php echo e($k->alasan_batal); ?>. Tidak ada tagihan untuk kunjungan ini.</div>
        <?php endif; ?>

        <?php if($k->pemindahan->isNotEmpty()): ?>
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Riwayat pemindahan</h2></div>
            <div class="divide-y divide-line"><?php $__currentLoopData = $k->pemindahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-5 py-3 text-sm"><div class="font-semibold"><?php echo e($p->dokterAsal->nama); ?> → <?php echo e($p->dokterTujuan->nama); ?></div><div class="text-muted"><?php echo e(tgl($p->waktu, 'D MMM Y, HH:mm')); ?> · <?php echo e($p->alasan); ?><?php if($p->petugas): ?> · oleh <?php echo e($p->petugas->name); ?><?php endif; ?></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </section>
        <?php endif; ?>

        <?php if($k->waktu_periksa): ?>
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Hasil pemeriksaan</h2></div>
            <div class="p-5 space-y-4 text-sm">
                <div><div class="text-muted text-xs mb-1">Keluhan</div><?php echo e($k->keluhan); ?></div>
                <div><div class="text-muted text-xs mb-1">Hasil pemeriksaan</div><?php echo e($k->hasil_pemeriksaan); ?></div>
                <?php if($k->catatan_tambahan): ?><div><div class="text-muted text-xs mb-1">Catatan tambahan</div><?php echo e($k->catatan_tambahan); ?></div><?php endif; ?>
                <div><div class="text-muted text-xs mb-1">Diagnosis</div>
                    <ul class="space-y-1"><?php $__currentLoopData = $k->diagnosis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li class="flex items-center gap-2"><span class="font-mono text-xs bg-paper border border-line rounded px-1.5 py-0.5"><?php echo e($d->diagnosis->kode); ?></span><?php echo e($d->diagnosis->nama); ?><span class="text-xs text-muted">(<?php echo e($d->jenis); ?>)</span></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
                <div><div class="text-muted text-xs mb-1">Tindakan</div>
                    <?php $__empty_1 = true; $__currentLoopData = $k->tindakan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div><?php echo e($t->tindakan->nama); ?> ×<?php echo e($t->jumlah); ?> <span class="text-muted">· <?php echo e(rupiah($t->tarif_saat_itu)); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><span class="text-muted">Tanpa tindakan</span><?php endif; ?></div>
            </div>
        </section>
        <?php if($k->riwayatDiagnosis->isNotEmpty()): ?>
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Log perubahan diagnosis</h2></div>
            <div class="divide-y divide-line"><?php $__currentLoopData = $k->riwayatDiagnosis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-5 py-3 text-sm"><div class="text-muted text-xs"><?php echo e(tgl($r->waktu_ubah, 'D MMM Y, HH:mm')); ?> · <?php echo e($r->pengubah?->name); ?><?php if($r->dampak_tagihan): ?> · berdampak ke tagihan (revisi)<?php endif; ?></div>
                    <div class="mt-1"><span class="text-rose-700 line-through"><?php echo e($r->diagnosis_lama); ?></span></div><div class="text-emerald-800"><?php echo e($r->diagnosis_baru); ?></div><div class="text-muted mt-1">Alasan: <?php echo e($r->alasan); ?></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </section>
        <?php endif; ?>
        <?php endif; ?>

        <?php if($k->resep): ?>
        <section class="card">
            <div class="card-h"><h2 class="font-display font-bold">Resep</h2><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $k->resep->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($k->resep->status)]); ?>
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
            <table class="tbl"><thead><tr><th>Obat</th><th>Jumlah</th><th>Aturan pakai</th><th>Ketersediaan</th></tr></thead><tbody>
                <?php $__currentLoopData = $k->resep->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="font-semibold"><?php echo e($o->obat->nama); ?></td><td><?php echo e($o->jumlah); ?> <?php echo e($o->obat->satuan); ?></td><td><?php echo e($o->aturan_pakai); ?></td><td><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $o->ketersediaan]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($o->ketersediaan)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody></table>
        </section>
        <?php endif; ?>
    </div>

    <aside class="space-y-6 self-start">
        <section class="card p-5 text-sm space-y-2">
            <div class="flex justify-between"><span class="text-muted">Didaftarkan oleh</span><span><?php echo e($k->petugas?->name ?? '-'); ?></span></div>
            <div class="flex justify-between"><span class="text-muted">Dipanggil</span><span><?php echo e($k->waktu_panggil ? tgl($k->waktu_panggil, 'HH:mm') : '-'); ?></span></div>
            <div class="flex justify-between"><span class="text-muted">Diperiksa</span><span><?php echo e($k->waktu_periksa ? tgl($k->waktu_periksa, 'HH:mm') : '-'); ?></span></div>
            <?php if($k->tagihan): ?><div class="flex justify-between"><span class="text-muted">Tagihan</span><span class="flex items-center gap-2"><?php echo e($k->tagihan->kode); ?> <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $k->tagihan->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($k->tagihan->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?></span></div><?php endif; ?>
        </section>

        <?php if($role === 'admin' && $k->isAktif()): ?>
        <section class="card p-5" x-data="{ buka: false }">
            <h3 class="font-display font-bold mb-3">Tindakan petugas</h3>
            <button type="button" @click="buka = !buka" class="btn btn-danger w-full">Batalkan kunjungan</button>
            <form x-show="buka" x-cloak method="POST" action="<?php echo e(route('kunjungan.batal', $k)); ?>" class="mt-3 space-y-2"><?php echo csrf_field(); ?>
                <label class="label">Alasan pembatalan</label><input name="alasan_batal" class="input" required placeholder="Contoh: pasien tidak jadi berobat">
                <p class="text-xs text-muted">Kunjungan batal tidak memiliki tagihan. Biaya pendaftaran: <?php echo e(config('klinik.biaya_pendaftaran_batal') ? rupiah(config('klinik.biaya_pendaftaran_batal')) : 'tidak dikenakan'); ?>.</p>
                <button class="btn btn-danger w-full">Ya, batalkan</button>
            </form>
        </section>
        <?php endif; ?>
    </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/kunjungan/show.blade.php ENDPATH**/ ?>