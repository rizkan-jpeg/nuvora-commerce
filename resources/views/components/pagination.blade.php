@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4 text-sm">
        <p class="text-muted">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 text-muted/60">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-sm px-3 py-2 hover:bg-paper-deep">Previous</a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-muted">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="rounded-sm bg-ink px-3 py-2 text-paper">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="hidden rounded-sm px-3 py-2 hover:bg-paper-deep sm:inline-block">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-sm px-3 py-2 hover:bg-paper-deep">Next</a>
            @else
                <span class="px-3 py-2 text-muted/60">Next</span>
            @endif
        </div>
    </nav>
@endif
