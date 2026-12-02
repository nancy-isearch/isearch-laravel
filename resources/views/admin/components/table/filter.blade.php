{{-- Reusable Collapsible Filter Panel with Search, Select Filters, and DateRangePicker --}}
@php
    $mode = $mode ?? 'server'; // 'server' (GET form) or 'client' (DataTable JS)
    $action = $action ?? url()->current();
    $resetUrl = $resetUrl ?? $action;
    $searchPlaceholder = $searchPlaceholder ?? 'Search...';
    $selects = $selects ?? []; // [['name' => 'status', 'label' => 'Status', 'options' => [...], 'col' => 3]]
    $showDateRange = $showDateRange ?? true;
    $dateLabel = $dateLabel ?? 'Date Range';

    $isOpen = $isOpen ?? (
        request()->filled('search') ||
        request()->filled('date_range') ||
        collect($selects)->contains(fn ($s) => request()->filled($s['name']))
    );
@endphp

<div class="at-filter-panel {{ $isOpen ? 'is-open' : '' }}" data-at-filter-panel>
    <form method="GET"
          action="{{ $action }}"
          {!! $mode === 'client' ? 'data-at-client-filter' : 'data-at-filter-form' !!}>
        @if (request()->filled('per_page') && $mode === 'server')
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif

        <div class="at-filter-grid">
            <div class="at-filter-field">
                <label for="at-search">Search By</label>
                <input type="text"
                       id="at-search"
                       name="search"
                       class="form-control"
                       placeholder="{{ $searchPlaceholder }}"
                       value="{{ $mode === 'server' ? request('search') : '' }}">
            </div>

            @foreach ($selects as $select)
                <div class="at-filter-field">
                    <label>{{ $select['label'] }}</label>
                    <select id="at-select-{{ $select['name'] }}"
                            name="{{ $select['name'] }}"
                            class="at-select2-native"
                            tabindex="-1"
                            data-at-select2
                            data-placeholder="Select {{ $select['label'] }}"
                            @if ($mode === 'client' && isset($select['col'])) data-col-filter="{{ $select['col'] }}" @endif>
                        <option value=""></option>
                        @foreach ($select['options'] as $optValue => $optLabel)
                            <option value="{{ $optValue }}"
                                {{ ($mode === 'server' && (string) request($select['name']) === (string) $optValue) ? 'selected' : '' }}>
                                {{ $optLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            @if ($showDateRange)
                <div class="at-filter-field">
                    <label for="at-daterange">{{ $dateLabel }}</label>
                    <div class="at-date-input-wrap">
                        <svg class="at-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <input type="text"
                               id="at-daterange"
                               name="date_range"
                               class="form-control"
                               placeholder="DD-MM-YYYY - DD-MM-YYYY"
                               autocomplete="off"
                               data-at-daterange
                               value="{{ $mode === 'server' ? request('date_range') : '' }}">
                        <button type="button" class="at-date-clear" data-at-date-clear title="Clear date range" aria-label="Clear date range">&times;</button>
                    </div>
                </div>
            @endif

            <div class="at-filter-field">
                <label class="d-none d-md-block">&nbsp;</label>
                <div class="at-filter-actions">
                    <button type="submit" class="at-btn at-btn--primary">Search</button>
                    @if ($mode === 'client')
                        <button type="button" class="at-btn at-btn--outline" data-at-reset>Reset</button>
                    @else
                        <a href="{{ $resetUrl }}" class="at-btn at-btn--outline">Reset</a>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
