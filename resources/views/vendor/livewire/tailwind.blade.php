<div>
@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3" aria-label="Páginas">
        @if ($paginator->onFirstPage())
            <span class="btn btn-secondary opacity-50" aria-disabled="true">Anterior</span>
        @else
            <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" class="btn btn-secondary">Anterior</button>
        @endif

        <span class="text-sm text-muted">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled" class="btn btn-secondary">Siguiente</button>
        @else
            <span class="btn btn-secondary opacity-50" aria-disabled="true">Siguiente</span>
        @endif
    </nav>
@endif
</div>
