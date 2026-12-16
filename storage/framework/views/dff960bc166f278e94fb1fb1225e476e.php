<?php if($paginator->hasPages()): ?>
<nav class="flex items-center justify-between gap-3 pt-4" aria-label="Halaman">
    <p class="text-sm text-muted">Menampilkan <?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?> dari <?php echo e($paginator->total()); ?></p>
    <div class="flex items-center gap-1">
        <?php if($paginator->onFirstPage()): ?>
            <span class="btn btn-ghost opacity-40 pointer-events-none">Sebelumnya</span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="btn btn-ghost">Sebelumnya</a>
        <?php endif; ?>
        <span class="px-3 text-sm font-medium">Hal. <?php echo e($paginator->currentPage()); ?> / <?php echo e($paginator->lastPage()); ?></span>
        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="btn btn-ghost">Berikutnya</a>
        <?php else: ?>
            <span class="btn btn-ghost opacity-40 pointer-events-none">Berikutnya</span>
        <?php endif; ?>
    </div>
</nav>
<?php endif; ?>
<?php /**PATH D:\pictures\SI\klinik\resources\views/pagination/klinik.blade.php ENDPATH**/ ?>