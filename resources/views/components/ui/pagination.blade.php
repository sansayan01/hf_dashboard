@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination"
        class="flex flex-col gap-3 border-t border-line px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <p class="text-center text-[11px] font-medium text-muted sm:text-left">
            Showing
            <span class="font-bold text-ink">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-bold text-ink">{{ $paginator->lastItem() }}</span>
            of
            <span class="font-bold text-ink">{{ $paginator->total() }}</span>
        </p>

        <div class="flex items-center justify-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] border border-line text-muted/40">
                    <x-icon name="chevron-right" size="sm" class="rotate-180" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] border border-line text-muted transition hover:bg-surface-2 hover:text-ink"
                    aria-label="Previous page">
                    <x-icon name="chevron-right" size="sm" class="rotate-180" />
                </a>
            @endif

            <span class="px-2 text-[11px] font-semibold text-muted sm:hidden">
                Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                            class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-accent px-2 text-xs font-bold text-white shadow-sm">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] border border-line px-2 text-xs font-semibold text-muted transition hover:bg-surface-2 hover:text-ink">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] border border-line text-muted transition hover:bg-surface-2 hover:text-ink"
                    aria-label="Next page">
                    <x-icon name="chevron-right" size="sm" />
                </a>
            @else
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] border border-line text-muted/40">
                    <x-icon name="chevron-right" size="sm" />
                </span>
            @endif
        </div>
    </nav>
@endif
