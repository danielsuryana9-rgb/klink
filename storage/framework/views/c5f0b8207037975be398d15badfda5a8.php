<?php $__env->startSection('title', 'Tagihan ' . $k->kode); ?>
<?php $__env->startSection('judul', $k->pasien->nama); ?>
<?php $__env->startSection('sub', $k->kode . ' · ' . tgl($k->tanggal) . ' · ' . $k->dokter->nama); ?>
<?php $__env->startSection('aksi'); ?>
    <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $k->status,'class' => 'text-sm px-3 py-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($k->status),'class' => 'text-sm px-3 py-1']); ?>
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
    <?php if($t): ?><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $t->status,'class' => 'text-sm px-3 py-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t->status),'class' => 'text-sm px-3 py-1']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?><?php endif; ?>
    <a href="<?php echo e(route('kasir.index')); ?>" class="btn btn-ghost">Kembali</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php $terbuka = $t && $t->status === 'Terbuka'; ?>
<div class="grid xl:grid-cols-[1fr_380px] gap-6 items-start">
<div class="space-y-6 min-w-0">

    
    <?php if (! ($t)): ?>
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Hitung biaya</h2></div>
        <table class="tbl"><tbody>
            <tr><td>Biaya pendaftaran</td><td class="text-right"><?php echo e(rupiah(config('klinik.biaya_pendaftaran'))); ?></td></tr>
            <tr><td>Pemeriksaan <?php echo e($k->dokter->nama); ?></td><td class="text-right"><?php echo e(rupiah($k->dokter->tarif_konsultasi)); ?></td></tr>
            <?php $__currentLoopData = $k->tindakan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($kt->tindakan->nama); ?> ×<?php echo e($kt->jumlah); ?></td><td class="text-right"><?php echo e(rupiah($kt->tarif_saat_itu * $kt->jumlah)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($k->resep): ?>
                <?php $__currentLoopData = $k->resep->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="<?php echo e($o->ditebus ? '' : 'text-muted'); ?>"><td><?php echo e($o->obat->nama); ?> ×<?php echo e($o->jumlah); ?> <?php if (! ($o->ditebus)): ?><span class="text-xs">(belum ditebus, belum masuk tagihan)</span><?php endif; ?></td><td class="text-right"><?php echo e($o->ditebus ? rupiah($o->harga_saat_itu * $o->jumlah) : '-'); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </tbody></table>
        <div class="p-5 border-t border-line">
            <form method="POST" action="<?php echo e(route('kasir.buat', $k)); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary">Buat tagihan</button></form>
            <p class="text-xs text-muted mt-2">Obat yang belum ditebus akan masuk tagihan setelah resep berstatus Ditebus.</p>
        </div>
    </section>
    <?php endif; ?>

    
    <?php if($t): ?>
    <section class="card overflow-hidden">
        <div class="card-h">
            <div><h2 class="font-display font-bold text-lg">Rincian tagihan <?php echo e($t->kode); ?></h2><?php if($t->revisi): ?><p class="text-xs text-amber-700 font-semibold mt-0.5">Revisi ke-<?php echo e($t->revisi); ?> (dihitung ulang karena data pemeriksaan berubah)</p><?php endif; ?></div>
        </div>
        <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Komponen</th><th class="text-right">Biaya</th><th class="text-right">Asuransi</th><th class="text-right">Pasien</th><th class="text-right">Dibayar</th><th>Status</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $t->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><div class="font-medium"><?php echo e($d->keterangan); ?></div><div class="text-xs text-muted"><?php echo e(config('klinik.jenis_biaya')[$d->jenis] ?? $d->jenis); ?></div></td>
                    <td class="text-right"><?php echo e(rupiah($d->nominal)); ?></td>
                    <td class="text-right"><?php echo e($d->ditanggung_asuransi ? rupiah($d->ditanggung_asuransi) : '-'); ?></td>
                    <td class="text-right"><?php echo e(rupiah($d->ditanggung_pasien)); ?></td>
                    <td class="text-right"><?php echo e($d->dibayar_pasien ? rupiah($d->dibayar_pasien) : '-'); ?></td>
                    <td><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $d->status_bayar]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($d->status_bayar)]); ?>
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
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot><tr class="bg-paper font-bold">
                <td class="px-4 py-3">Total</td><td class="px-4 py-3 text-right"><?php echo e(rupiah($t->total_biaya)); ?></td><td class="px-4 py-3 text-right text-brand-700"><?php echo e(rupiah($t->total_asuransi)); ?></td><td class="px-4 py-3 text-right"><?php echo e(rupiah($t->total_pasien)); ?></td><td class="px-4 py-3 text-right"><?php echo e(rupiah($t->detail->sum('dibayar_pasien'))); ?></td><td></td>
            </tr></tfoot>
        </table>
        </div>
    </section>
    <?php endif; ?>

    
    <?php if($k->resep): ?>
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Resep</h2><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
        <table class="tbl"><thead><tr><th>Obat</th><th>Jumlah</th><th>Aturan pakai</th><th>Stok / status</th></tr></thead><tbody>
            <?php $__currentLoopData = $k->resep->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td class="font-semibold"><?php echo e($o->obat->nama); ?></td><td><?php echo e($o->jumlah); ?> <?php echo e($o->obat->satuan); ?></td><td><?php echo e($o->aturan_pakai); ?></td>
                <td><?php if($o->ditebus): ?><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => 'Ditebus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => 'Ditebus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?><?php else: ?><span class="text-sm <?php echo e($o->obat->stok >= $o->jumlah ? 'text-emerald-700' : 'text-rose-700 font-semibold'); ?>">Stok <?php echo e($o->obat->stok); ?></span><?php endif; ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table>
        <?php if($k->resep->status === 'Dibuat' && (! $t || $terbuka)): ?>
        <div class="p-5 border-t border-line flex flex-wrap gap-2">
            <form method="POST" action="<?php echo e(route('kasir.tebus', $k)); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary">Tebus obat</button></form>
            <form method="POST" action="<?php echo e(route('kasir.batal-resep', $k)); ?>" onsubmit="return confirm('Batalkan resep ini?')"><?php echo csrf_field(); ?><button class="btn btn-danger">Batalkan resep</button></form>
            <p class="w-full text-xs text-muted">Obat yang stoknya tidak cukup tidak ditebus dan tidak ditagihkan. Biaya obat masuk tagihan setelah ditebus.</p>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    
    <?php if($t && $t->klaim->isNotEmpty()): ?>
    <section class="space-y-4">
        <h2 class="font-display font-bold text-lg">Klaim asuransi</h2>
        <?php $__currentLoopData = $t->klaim; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card">
            <div class="card-h flex-wrap">
                <div><div class="font-semibold flex items-center gap-2"><?php echo e($kl->polis->perusahaan->nama); ?> <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $kl->polis->prioritas]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kl->polis->prioritas)]); ?>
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
                    <div class="text-xs text-muted"><?php echo e($kl->kode); ?> · polis <?php echo e($kl->polis->no_polis); ?> · diajukan <?php echo e(rupiah($kl->jumlah_diajukan)); ?><?php if($kl->status !== 'Diajukan'): ?> · disetujui <?php echo e(rupiah($kl->jumlah_disetujui)); ?><?php endif; ?></div></div>
                <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $kl->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kl->status)]); ?>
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
            <?php if($kl->status === 'Diajukan' && $terbuka): ?>
            <form method="POST" action="<?php echo e(route('kasir.klaim.proses', $kl)); ?>" class="p-5 space-y-3"><?php echo csrf_field(); ?>
                <p class="text-sm text-muted">Catat keputusan perusahaan asuransi. Untuk persetujuan sebagian, isi jumlah yang disetujui pada tiap item.</p>
                <table class="tbl border border-line rounded-lg overflow-hidden"><thead><tr><th>Item</th><th class="text-right">Diajukan</th><th class="w-40">Disetujui (Rp)</th></tr></thead><tbody>
                <?php $__currentLoopData = $kl->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($kd->detailTagihan->keterangan); ?></td><td class="text-right"><?php echo e(rupiah($kd->jumlah_diajukan)); ?></td>
                        <td><input type="number" min="0" max="<?php echo e($kd->jumlah_diajukan); ?>" name="jumlah[<?php echo e($kd->detail_tagihan_id); ?>]" value="<?php echo e($kd->jumlah_diajukan); ?>" class="input !py-1.5"></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody></table>
                <input name="catatan" class="input" placeholder="Catatan dari asuransi (opsional)">
                <div class="flex flex-wrap gap-2">
                    <button name="keputusan" value="setujui" class="btn btn-primary btn-sm">Setujui penuh</button>
                    <button name="keputusan" value="sebagian" class="btn btn-ghost btn-sm">Setujui sesuai isian</button>
                    <button name="keputusan" value="tolak" class="btn btn-danger btn-sm">Tolak klaim</button>
                </div>
            </form>
            <?php else: ?>
            <table class="tbl"><tbody><?php $__currentLoopData = $kl->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($kd->detailTagihan->keterangan); ?></td><td class="text-right"><?php echo e(rupiah($kd->jumlah_diajukan)); ?></td><td class="text-right <?php echo e($kl->status === 'Diajukan' ? 'text-muted' : 'font-semibold'); ?>"><?php echo e($kl->status === 'Diajukan' ? '-' : rupiah($kd->jumlah_disetujui)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table>
            <?php if($kl->catatan): ?><p class="px-5 py-3 text-sm text-muted border-t border-line">Catatan: <?php echo e($kl->catatan); ?></p><?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
    <?php endif; ?>

    
    <?php if($t && $t->pembayaran->isNotEmpty()): ?>
    <section class="card">
        <div class="card-h"><h2 class="font-display font-bold text-lg">Riwayat pembayaran</h2></div>
        <table class="tbl"><tbody>
        <?php $__currentLoopData = $t->pembayaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(tgl($p->tanggal, 'D MMM Y, HH:mm')); ?></td>
                <td><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700"><?php echo e($p->jenis); ?></span></td>
                <td class="text-muted"><?php echo e($p->catatan ?: ($p->kasir?->name ?? '')); ?></td>
                <td class="text-right font-semibold">
                    <?php echo e(rupiah($p->jumlah)); ?>

                    <?php if($p->jenis === 'Tunai' && $p->uang_diterima !== null): ?>
                        <div class="text-xs text-muted font-normal">Uang diterima <?php echo e(rupiah($p->uang_diterima)); ?> · Kembalian <?php echo e(rupiah($p->kembalian)); ?></div>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table>
    </section>
    <?php endif; ?>
</div>


<?php if($t): ?>
<aside class="space-y-6 xl:sticky xl:top-20">
    <section class="rounded-2xl bg-pine text-white p-5">
        <div class="text-sm text-white/60">Sisa yang harus dibayar pasien</div>
        <div class="font-display font-extrabold text-4xl mt-1"><?php echo e(rupiah($t->sisaPasien())); ?></div>
        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
            <div><div class="text-white/60 text-xs">Total biaya</div><?php echo e(rupiah($t->total_biaya)); ?></div>
            <div><div class="text-white/60 text-xs">Ditanggung asuransi</div><?php echo e(rupiah($t->total_asuransi)); ?></div>
        </div>
    </section>

    <?php if($terbuka): ?>
    <section class="card p-5 space-y-3">
        <h3 class="font-display font-bold">Pembayaran tunai</h3>
        <?php if(session()->has('kembalian')): ?>
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2 text-sm text-emerald-900">
                Kembalian: <strong><?php echo e(rupiah(session('kembalian'))); ?></strong>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('kasir.bayar', $k)); ?>" class="space-y-2"><?php echo csrf_field(); ?>
            <label class="label">Uang diterima (Rp)</label>
            <input type="number" min="1" name="jumlah" value="<?php echo e($t->sisaPasien() ?: ''); ?>" class="input" required>
            <button class="btn btn-primary w-full" <?php if($t->sisaPasien() <= 0): echo 'disabled'; endif; ?>>Catat pembayaran</button>
        </form>
        <form method="POST" action="<?php echo e(route('kasir.tunda', $k)); ?>"><?php echo csrf_field(); ?><button class="btn btn-ghost w-full btn-sm">Tandai biaya yang belum dibayar sebagai Belum Lunas</button></form>
    </section>

    <section class="card p-5 space-y-3">
        <h3 class="font-display font-bold">Pembayaran asuransi</h3>
        <?php $__empty_1 = true; $__currentLoopData = $polisList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $sudah = $t->klaim->contains('polis_id', $p->id); ?>
            <div class="rounded-xl border border-line p-3">
                <div class="flex items-center justify-between gap-2"><div class="text-sm font-semibold"><?php echo e($p->perusahaan->nama); ?></div><?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['s' => $p->prioritas]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['s' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p->prioritas)]); ?>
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
                <div class="text-xs text-muted mt-0.5"><?php echo e($p->no_polis); ?> · <?php echo e($p->persen_tanggungan); ?>% · <?php echo e(implode(', ', $p->daftarMenanggung())); ?><?php if (! ($p->masihBerlaku())): ?> · <span class="text-rose-600">tidak berlaku</span><?php endif; ?></div>
                <?php if($sudah): ?><div class="text-xs text-emerald-700 mt-2">Sudah diklaim pada tagihan ini.</div>
                <?php else: ?>
                <form method="POST" action="<?php echo e(route('kasir.klaim.ajukan', $k)); ?>" class="mt-2"><?php echo csrf_field(); ?><input type="hidden" name="polis_id" value="<?php echo e($p->id); ?>"><button class="btn btn-ghost btn-sm w-full">Ajukan klaim ke polis <?php echo e(strtolower($p->prioritas)); ?></button></form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-muted">Pasien tidak memiliki polis asuransi.</p>
        <?php endif; ?>
        <?php if($polisList->count() > 1): ?><p class="text-xs text-muted">Dua asuransi: klaim ke primer lebih dulu, sisanya baru ke sekunder.</p><?php endif; ?>
    </section>
    <?php endif; ?>

    <section class="card p-5">
        <h3 class="font-display font-bold mb-3">Syarat tutup transaksi</h3>
        <ul class="space-y-2 text-sm">
            <?php $__currentLoopData = $syarat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $ok]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="flex items-start gap-2"><span class="mt-0.5 grid place-items-center w-5 h-5 rounded-full shrink-0 <?php echo e($ok ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $ok ? 'check' : 'x','class' => 'w-3 h-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ok ? 'check' : 'x'),'class' => 'w-3 h-3']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span><?php echo e($label); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <?php if($terbuka): ?>
            <form method="POST" action="<?php echo e(route('kasir.tutup', $k)); ?>" class="mt-4" onsubmit="return confirm('Tutup transaksi? Setelah ditutup, data tidak boleh diubah langsung.')"><?php echo csrf_field(); ?>
                <button class="btn btn-amber w-full" <?php if(collect($syarat)->contains(fn ($s) => ! $s[1])): echo 'disabled'; endif; ?>>Tutup transaksi</button>
            </form>
        <?php else: ?>
            <p class="mt-4 text-sm text-muted">Ditutup <?php echo e(tgl($t->ditutup_at, 'D MMM Y, HH:mm')); ?>.</p>
        <?php endif; ?>
    </section>
</aside>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/kasir/show.blade.php ENDPATH**/ ?>