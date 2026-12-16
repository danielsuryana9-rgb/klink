@if ($paginator->hasPages())
<nav class="flex items-center justify-between gap-3 pt-4" aria-label="Halaman">
    <p class="text-sm text-muted">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>
    <div class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost opacity-40 pointer-events-none">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost">Sebelumnya</a>
        @endif
        <span class="px-3 text-sm font-medium">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost">Berikutnya</a>
        @else
            <span class="btn btn-ghost opacity-40 pointer-events-none">Berikutnya</span>
        @endif
    </div>
</nav>
@endif
