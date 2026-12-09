@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="pagination no-print" aria-label="Pagination">
        <p>Showing {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }}</p>
        <div class="pagination-links">
            <x-button :href="$paginator->previousPageUrl()" variant="secondary" :disabled="$paginator->onFirstPage()" rel="prev">Previous</x-button>
            <div class="pagination-numbers">
                @foreach ($paginator->linkCollection()->slice(1, -1) as $link)
                    @if ($link['active'])
                        <span class="button pagination-current" aria-current="page" aria-label="Page {{ $link['label'] }}">{{ $link['label'] }}</span>
                    @elseif ($link['url'])
                        <x-button :href="$link['url']" variant="secondary" aria-label="Page {{ $link['label'] }}">{{ $link['label'] }}</x-button>
                    @else
                        <span class="pagination-gap" aria-hidden="true">{{ $link['label'] }}</span>
                    @endif
                @endforeach
            </div>
            <x-button :href="$paginator->nextPageUrl()" variant="secondary" :disabled="! $paginator->hasMorePages()" rel="next">Next</x-button>
        </div>
    </nav>
@endif
