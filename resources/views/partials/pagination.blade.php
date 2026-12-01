@if ($paginator->hasPages())
    <nav class="mt-4 flex items-center justify-between gap-3 text-[15px]" aria-label="Pagination">
        <p class="text-graphite">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn-quiet btn-sm pointer-events-none opacity-40">Previous</span>
            @else
                <a class="btn btn-quiet btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
            @endif
            @if ($paginator->hasMorePages())
                <a class="btn btn-quiet btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
            @else
                <span class="btn btn-quiet btn-sm pointer-events-none opacity-40">Next</span>
            @endif
        </div>
    </nav>
@endif
