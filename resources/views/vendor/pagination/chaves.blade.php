@if ($paginator->hasPages())
    <nav class="page-links" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="page-link page-link-disabled" aria-disabled="true" aria-label="Página anterior">‹</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-ellipsis" aria-disabled="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-link page-link-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}" aria-label="Ir para a página {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Próxima página">›</a>
        @else
            <span class="page-link page-link-disabled" aria-disabled="true" aria-label="Próxima página">›</span>
        @endif
    </nav>
@endif
