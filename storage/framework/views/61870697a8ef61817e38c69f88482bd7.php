<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['s']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['s']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
<?php
$warna = [
 'Terdaftar' => 'bg-sky-100 text-sky-800', 'Dipindahkan' => 'bg-amber-100 text-amber-800', 'Diperiksa' => 'bg-teal-100 text-teal-800',
 'Selesai' => 'bg-slate-200 text-slate-700', 'Batal' => 'bg-rose-100 text-rose-700',
 'Hadir' => 'bg-emerald-100 text-emerald-800', 'Tidak Hadir' => 'bg-rose-100 text-rose-700',
 'Dibuat' => 'bg-amber-100 text-amber-800', 'Ditebus' => 'bg-emerald-100 text-emerald-800',
 'Lunas' => 'bg-emerald-100 text-emerald-800', 'Belum Lunas' => 'bg-rose-100 text-rose-700',
 'Menunggu Klaim' => 'bg-amber-100 text-amber-800', 'Belum Dibayar' => 'bg-slate-200 text-slate-700',
 'Terbuka' => 'bg-sky-100 text-sky-800', 'Ditutup' => 'bg-slate-700 text-white',
 'Diajukan' => 'bg-amber-100 text-amber-800', 'Disetujui' => 'bg-emerald-100 text-emerald-800',
 'Sebagian' => 'bg-orange-100 text-orange-800', 'Ditolak' => 'bg-rose-100 text-rose-700',
 'Tersedia' => 'bg-emerald-100 text-emerald-800', 'Tidak Tersedia' => 'bg-rose-100 text-rose-700',
 'Primer' => 'bg-teal-100 text-teal-800', 'Sekunder' => 'bg-violet-100 text-violet-800',
];
?>
<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap ' . ($warna[$s] ?? 'bg-slate-100 text-slate-700')])); ?>><?php echo e($s); ?></span>
<?php /**PATH D:\pictures\SI\klinik\resources\views/components/badge.blade.php ENDPATH**/ ?>