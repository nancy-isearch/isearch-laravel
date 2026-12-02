{{-- Reusable Server-side Paginator Footer matching DataTables layout 100% --}}
@if ($paginator->total() > 0 || request()->has('per_page'))
    <div class="at-footer">
        <div class="at-footer__left">
            @if ($paginator->total() > 0)
                Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} entries
            @else
                Showing 0 to 0 of 0 entries
            @endif
        </div>

        <div class="at-footer__right">
            <div class="at-length-control">
                <span>Show</span>
                <select data-at-per-page aria-label="Entries per page">
                    @foreach ([10, 20, 50, 100] as $size)
                        <option value="{{ $size }}" {{ (int) request('per_page', $paginator->perPage()) === $size ? 'selected' : '' }}>
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
                <span>entries</span>
            </div>

            @if ($paginator->hasPages())
                @php
                    $current = $paginator->currentPage();
                    $last = $paginator->lastPage();
                    $start = max(1, $current - 2);
                    $end = min($last, $current + 2);
                @endphp
                <div class="at-pagination" role="navigation" aria-label="Pagination">
                    @if ($paginator->onFirstPage())
                        <span class="at-page-btn is-disabled">Previous</span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" class="at-page-btn page-link">Previous</a>
                    @endif

                    @if ($start > 1)
                        <a href="{{ $paginator->url(1) }}" class="at-page-btn page-link">1</a>
                        @if ($start > 2)
                            <span class="at-page-ellipsis">&hellip;</span>
                        @endif
                    @endif

                    @for ($page = $start; $page <= $end; $page++)
                        @if ($page === $current)
                            <span class="at-page-btn is-active">{{ $page }}</span>
                        @else
                            <a href="{{ $paginator->url($page) }}" class="at-page-btn page-link">{{ $page }}</a>
                        @endif
                    @endfor

                    @if ($end < $last)
                        @if ($end < $last - 1)
                            <span class="at-page-ellipsis">&hellip;</span>
                        @endif
                        <a href="{{ $paginator->url($last) }}" class="at-page-btn page-link">{{ $last }}</a>
                    @endif

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" class="at-page-btn page-link">Next</a>
                    @else
                        <span class="at-page-btn is-disabled">Next</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endif
