@if ($paginator->hasPages())
    <nav class="pagination" aria-label="{{ $label ?? 'Navigasi halaman' }}">
        @if ($paginator->onFirstPage())
            <span class="pagination__btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                <i class="ph ph-caret-left" aria-hidden="true"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination__btn" rel="prev"
                aria-label="Halaman sebelumnya">
                <i class="ph ph-caret-left" aria-hidden="true"></i>
            </a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="pagination__btn pagination__btn--active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="pagination__btn" aria-label="Halaman {{ $page }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination__btn" rel="next"
                aria-label="Halaman berikutnya">
                <i class="ph ph-caret-right" aria-hidden="true"></i>
            </a>
        @else
            <span class="pagination__btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                <i class="ph ph-caret-right" aria-hidden="true"></i>
            </span>
        @endif
    </nav>
@endif
