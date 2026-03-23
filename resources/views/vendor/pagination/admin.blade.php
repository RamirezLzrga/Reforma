@if ($paginator->hasPages())
    <nav class="pagination-wrap" style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
        <div class="pg-info" style="font-size: 12px; color: var(--tx3);">
            @if(method_exists($paginator, 'total'))
                Mostrando {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }} de {{ number_format($paginator->total()) }} registros
            @else
                Mostrando {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }}
            @endif
        </div>
        
        <div class="pg-btns" style="display: flex; gap: 5px;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <button class="btn btn-ghost btn-sm" disabled>Anterior</button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost btn-sm">Anterior</a>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost btn-sm">Siguiente</a>
            @else
                <button class="btn btn-ghost btn-sm" disabled>Siguiente</button>
            @endif
        </div>
    </nav>
@endif
