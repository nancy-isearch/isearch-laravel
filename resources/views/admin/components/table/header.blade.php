{{-- Reusable Table Page Header: Title (Count) + Optional Secondary Link + Add Button + Filter Toggle --}}
@props([
    'title',
    'count' => null,
    'addUrl' => null,
    'addLabel' => 'Add New',
    'secondaryUrl' => null,
    'secondaryLabel' => null,
    'showFilter' => true,
    'filterActive' => false,
])

<div class="at-header">
    <div class="at-header__left">
        <h2 class="at-header__title">
            <span>{{ $title }}</span>
            @if (!is_null($count))
                <span class="at-header__count">{{ number_format($count) }}</span>
            @endif
        </h2>
    </div>

    <div class="at-header__actions">
        @if ($secondaryUrl && $secondaryLabel)
            <a href="{{ $secondaryUrl }}" class="at-btn at-btn--outline">
                {{ $secondaryLabel }}
            </a>
        @endif

        @if ($addUrl)
            <a href="{{ $addUrl }}" class="at-btn at-btn--primary">
                <svg viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>{{ $addLabel }}</span>
            </a>
        @endif

        @if ($showFilter)
            <button type="button"
                    class="at-btn at-btn--filter {{ $filterActive ? 'is-open' : '' }}"
                    data-at-filter-toggle
                    aria-expanded="{{ $filterActive ? 'true' : 'false' }}">
                <svg viewBox="0 0 24 24">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
                <span>Filter</span>
                @if ($filterActive)
                    <span class="at-filter-dot" title="Filters active"></span>
                @endif
            </button>
        @endif
    </div>
</div>
