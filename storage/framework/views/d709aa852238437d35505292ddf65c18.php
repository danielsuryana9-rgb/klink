<?php
    $u = auth()->user();
    $menu = match ($u->role) {
        'admin' => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
            ['Pendaftaran', 'pendaftaran.index', 'clipboard', 'pendaftaran.*'],
            ['Kunjungan', 'kunjungan.index', 'calendar', 'kunjungan.*'],
            ['Kehadiran dokter', 'kehadiran.index', 'swap', 'kehadiran.*'],
            ['Pasien', 'pasien.index', 'users', 'pasien.*'],
            ['Dokter & jadwal', 'dokter.index', 'stethoscope', 'dokter.*'],
        ],
        'dokter' => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
            ['Antrean saya', 'antrean.index', 'stethoscope', ['antrean.*', 'pemeriksaan.*']],
        ],
        default => [
            ['Beranda', 'dashboard', 'home', 'dashboard'],
            ['Kasir & tagihan', 'kasir.index', 'wallet', 'kasir.*'],
        ],
    };
    $master = $u->role === 'admin' ? [['Obat', 'obat', 'pill'], ['Tindakan', 'tindakan', 'bandage'], ['Diagnosis', 'diagnosis', 'clipboard'], ['Asuransi', 'asuransi', 'shield']] : [];
?>

<?php $__env->startSection('body'); ?>
<div x-data="{ buka: false }" class="min-h-screen">
    
    <div x-show="buka" x-cloak @click="buka = false" class="fixed inset-0 bg-pine/60 z-30 lg:hidden"></div>
    <aside :class="buka ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-40 w-64 bg-pine text-white flex flex-col transition-transform">
        <div class="px-5 py-5 flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-kunyit-500 text-pine">
                <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <div class="leading-tight">
                <div class="font-display font-extrabold text-lg">Sehat Bersama</div>
                <div class="text-xs text-white/60">Sistem informasi klinik</div>
            </div>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-2 space-y-1">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $rute, $ikon, $pola]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $aktif = request()->routeIs($pola); ?>
                <a href="<?php echo e(route($rute)); ?>" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition <?php echo e($aktif ? 'bg-white/[0.12] text-white ring-1 ring-white/15' : 'text-white/70 hover:bg-white/[0.08] hover:text-white'); ?>">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $ikon,'class' => 'w-5 h-5 '.e($aktif ? 'text-kunyit-400' : '').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ikon),'class' => 'w-5 h-5 '.e($aktif ? 'text-kunyit-400' : '').'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($master): ?>
                <div class="pt-5 pb-1 px-3 text-xs font-semibold text-white/40">Data master</div>
                <?php $__currentLoopData = $master; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $jenis, $ikon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $aktif = request()->route('jenis') === $jenis; ?>
                    <a href="<?php echo e(route('master.index', $jenis)); ?>" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition <?php echo e($aktif ? 'bg-white/[0.12] text-white ring-1 ring-white/15' : 'text-white/70 hover:bg-white/[0.08] hover:text-white'); ?>">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $ikon,'class' => 'w-5 h-5 '.e($aktif ? 'text-kunyit-400' : '').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ikon),'class' => 'w-5 h-5 '.e($aktif ? 'text-kunyit-400' : '').'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($label); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </nav>
        <div class="p-3 border-t border-white/10">
            <div class="flex items-center gap-3 px-2 py-2">
                <span class="grid place-items-center w-9 h-9 rounded-full bg-brand-600 font-bold text-sm"><?php echo e(mb_strtoupper(mb_substr($u->name, 0, 1))); ?></span>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold truncate"><?php echo e($u->name); ?></div>
                    <div class="text-xs text-white/60"><?php echo e($u->label_peran); ?></div>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                <button class="w-full flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-white/70 hover:bg-white/[0.08] hover:text-white"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'logout','class' => 'w-5 h-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'logout','class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Keluar</button>
            </form>
        </div>
    </aside>

    
    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 bg-paper/90 backdrop-blur border-b border-line">
            <div class="flex items-center gap-3 px-4 sm:px-8 h-14">
                <button @click="buka = true" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-white" aria-label="Buka menu"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'menu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'menu']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                <div class="text-sm text-muted"><?php echo e(tgl(now(), 'dddd, D MMMM Y')); ?></div>
                <div class="ml-auto text-sm font-medium text-brand-700 hidden sm:block"><?php echo e(config('klinik.nama')); ?></div>
            </div>
        </header>

        <main class="px-4 sm:px-8 py-6 max-w-7xl">
            
            <div class="space-y-2 mb-5">
                <?php if(session('success')): ?>
                    <div x-data="{ s: true }" x-show="s" x-init="setTimeout(() => s = false, 6000)" class="flex items-start gap-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'w-5 h-5 mt-0.5 text-emerald-600 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'w-5 h-5 mt-0.5 text-emerald-600 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span><?php echo e(session('success')); ?></span></div>
                <?php endif; ?>
                <?php if(session('warning')): ?>
                    <div class="flex items-start gap-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 text-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'w-5 h-5 mt-0.5 text-amber-600 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'w-5 h-5 mt-0.5 text-amber-600 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span><?php echo e(session('warning')); ?></span></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="flex items-start gap-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'w-5 h-5 mt-0.5 text-rose-600 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'w-5 h-5 mt-0.5 text-rose-600 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span><?php echo e(session('error')); ?></span></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm">
                        <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
                        <ul class="list-disc pl-5 space-y-0.5"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
                <div>
                    <h1 class="font-display font-bold text-2xl sm:text-3xl tracking-tight"><?php echo $__env->yieldContent('judul'); ?></h1>
                    <?php if (! empty(trim($__env->yieldContent('sub')))): ?><p class="text-muted mt-1 max-w-2xl"><?php echo $__env->yieldContent('sub'); ?></p><?php endif; ?>
                </div>
                <div class="flex flex-wrap gap-2"><?php echo $__env->yieldContent('aksi'); ?></div>
            </div>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pictures\SI\klinik\resources\views/layouts/app.blade.php ENDPATH**/ ?>