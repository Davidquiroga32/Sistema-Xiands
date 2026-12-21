@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3" aria-label="Páginas">
        @if ($paginator->onFirstPage())
            <span class="btn btn-secondary opacity-50" aria-disabled="true">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary" rel="prev">Anterior</a>
        @endif

        <span class="text-sm text-muted">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary" rel="next">Siguiente</a>
        @else
            <span class="btn btn-secondary opacity-50" aria-disabled="true">Siguiente</span>
        @endif
    </nav>
@endif
