{{--
    Section picker used on page create/edit.
    Step 1: pick a category chip -> Step 2: the dropdown only lists that category's sections.
    Sections already picked from other categories stay selected while switching.
--}}
@php
    $selectableSections = $allSections->reject(function ($section) {
        // by slug, so renaming a section in the admin doesn't change this
        return in_array($section->slug, ['breadcrumb', 'cta', 'footer'], true);
    });

    $categoryOrder = array_keys(\App\Models\SectionCategory::options());
    $byCategoryOrder = function ($sections, $catName) use ($categoryOrder) {
        $pos = array_search($catName, $categoryOrder, true);
        return $pos === false ? PHP_INT_MAX : $pos;
    };

    // Each option sits once in the dropdown, under its primary category...
    $groupedSections = $selectableSections
        ->groupBy(fn ($section) => $section->category ?: 'General')
        ->sortBy($byCategoryOrder);

    // ...but a section with several categories counts (and filters) under each of them
    $sectionsPerCategory = $selectableSections
        ->flatMap(fn ($section) => collect($section->categoryNames())->map(fn ($cat) => ['cat' => $cat, 'id' => $section->id]))
        ->groupBy('cat')
        ->sortBy($byCategoryOrder);
@endphp

<label>Page Sections</label>

{{-- Quick search across every category; Add/Remove updates the selector below --}}
<div class="section-search mb-3">
    <div class="section-search__box">
        <span class="section-search__icon" aria-hidden="true">&#128269;</span>
        <input type="search" id="sectionSearchInput" class="form-control" autocomplete="off"
               placeholder="Search sections by name, category or slug..." aria-label="Search sections"
               aria-controls="sectionSearchResults">
    </div>
    <div id="sectionSearchResults" class="section-search__results d-none" role="listbox" aria-label="Matching sections"></div>
</div>

<div class="section-category-step mb-2">
    <small class="text-muted d-block mb-2">
        <strong>Step 1:</strong> Choose a category &nbsp;&rarr;&nbsp; <strong>Step 2:</strong> select its sections below
    </small>
    <div class="d-flex flex-wrap gap-2" id="sectionCategoryChips">
        <button type="button" class="btn btn-sm section-cat-chip active" data-category="all">
            All <span class="chip-count">({{ $selectableSections->count() }})</span>
            <span class="chip-selected badge rounded-pill d-none"></span>
        </button>
        @php $commonCount = $sectionsPerCategory->get('Common', collect())->count(); @endphp
        @foreach($sectionsPerCategory as $catName => $sections)
            <button type="button" class="btn btn-sm section-cat-chip" data-category="{{ $catName }}"
                    @if($catName === 'Common') title="Shown under every category" @endif>
                {{ $catName }}
                <span class="chip-count">({{ $sections->count() }}@if($catName !== 'Common' && $commonCount) + {{ $commonCount }} common @endif)</span>
                <span class="chip-selected badge rounded-pill d-none"></span>
            </button>
        @endforeach
    </div>
</div>

<div style="width: 100%; display: block;">
    <select id="customSectionSelector" class="form-control select2 w-100" multiple="multiple" style="width: 100% !important;">
        @foreach($groupedSections as $catName => $sections)
            <optgroup label="📁 {{ strtoupper($catName) }}" data-category="{{ $catName }}">
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" data-category="{{ $section->category }}" data-categories="{{ implode('|', $section->categoryNames()) }}" data-slug="{{ $section->slug }}">{{ $section->name }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
</div>
<small class="text-muted mt-1 d-block">
    Showing: <strong id="activeSectionCategoryLabel">All categories</strong>.
    Common sections are listed under every category. Selected sections from other categories stay on the page.
    Not sure how a section looks? Search it above and click <strong>Preview</strong>.
</small>

{{-- Preview popup for the search results and the sections added below --}}
@include('admin.modules.SectionTemplate._preview-modal')

@push('styles')
<style>
    .section-cat-chip {
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #1E293B;
        border-radius: 999px;
        padding: 5px 13px;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.18s ease;
    }
    .section-cat-chip:hover {
        border-color: #60A5FA;
        color: #2563EB;
        background: #E6F0FF;
    }
    .section-cat-chip.active {
        background: #60A5FA;
        border-color: #60A5FA;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(96, 165, 250, 0.25);
    }
    .section-cat-chip .chip-count {
        opacity: 0.75;
        font-size: 11.5px;
    }
    .section-cat-chip .chip-selected {
        background: #f97316;
        color: #ffffff;
        font-size: 10px;
        margin-left: 4px;
    }

    .section-search { position: relative; }
    .section-search__box { position: relative; }
    .section-search__icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 14px;
        opacity: 0.6;
        pointer-events: none;
    }
    .section-search__box input { padding-left: 36px; }
    .section-search__results {
        position: absolute;
        z-index: 1060;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        max-height: 320px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
    }
    .section-search__row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
    }
    .section-search__row:last-child { border-bottom: 0; }
    .section-search__row:hover,
    .section-search__row.is-active { background: #f1f5ff; }
    .section-search__name { font-weight: 600; color: #0f172a; }
    .section-search__meta { font-size: 12px; color: #64748b; }
    .section-search__cat {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 10px;
        background: #eef2ff;
        color: #074fae;
        white-space: nowrap;
    }
    .section-search__btn { margin-left: auto; white-space: nowrap; }
    .section-search__empty { padding: 12px; color: #64748b; font-size: 14px; }
</style>
@endpush

@push('scripts')
<script>
    // Current category chosen in Step 1 ('all' = no filter). Read by the select2 templateResult.
    window.activeSectionCategory = 'all';

    // Every category of a section (from allSections JSON), main category first
    window.sectionCategoryNames = function (section) {
        const primary = (section && section.category) || 'General';
        const linked = ((section && section.categories) || []).map((c) => c.name);
        return [primary].concat(linked.filter((name) => name !== primary));
    };

    // Frontend preview of a section with its default content (used by the Preview buttons)
    window.sectionPreviewUrl = function (id) {
        return @json(route('section-templates.preview', '__ID__')).replace('__ID__', encodeURIComponent(id));
    };

    // Returning null from select2's templateResult hides that row, so this filters the dropdown.
    // A section matches every category it belongs to; 'Common' sections are shown under every category.
    window.sectionCategoriesOf = function (el) {
        const list = (el.getAttribute('data-categories') || '').split('|').filter(Boolean);
        return list.length ? list : [el.getAttribute('data-category') || 'General'];
    };

    window.sectionMatchesActiveCategory = function (item) {
        if (window.activeSectionCategory === 'all' || !item.element) {
            return true;
        }
        // Optgroup headers carry the single data-category they group by
        if (item.element.tagName === 'OPTGROUP') {
            const group = item.element.getAttribute('data-category');
            return group === window.activeSectionCategory || group === 'Common' ||
                Array.from(item.element.children).some((opt) => {
                    const cats = window.sectionCategoriesOf(opt);
                    return cats.includes(window.activeSectionCategory) || cats.includes('Common');
                });
        }
        const categories = window.sectionCategoriesOf(item.element);
        return categories.includes(window.activeSectionCategory) || categories.includes('Common');
    };

    $(function () {
        const $selector = $('#customSectionSelector');
        const $chips = $('#sectionCategoryChips .section-cat-chip');

        function refreshSelectedCounts() {
            const counts = {};
            let total = 0;
            $selector.find('option:selected').each(function () {
                window.sectionCategoriesOf(this).forEach((cat) => { counts[cat] = (counts[cat] || 0) + 1; });
                total++;
            });
            $chips.each(function () {
                const cat = $(this).data('category');
                const n = cat === 'all' ? total : (counts[cat] || 0);
                $(this).find('.chip-selected').text(n + ' selected').toggleClass('d-none', n === 0);
            });
        }

        $chips.on('click', function () {
            const cat = $(this).data('category');
            window.activeSectionCategory = cat;
            $chips.removeClass('active');
            $(this).addClass('active');
            $('#activeSectionCategoryLabel').text(cat === 'all' ? 'All categories' : cat);

            // Re-open so select2 re-renders the result list with the new filter
            if ($selector.data('select2')) {
                $selector.select2('close');
                $selector.select2('open');
            }
        });

        $selector.on('change', refreshSelectedCounts);
        // Edit page pre-selects sections on ready; count after that has run
        setTimeout(refreshSelectedCounts, 0);

        // ---- Quick search (all categories) -------------------------------
        const $search = $('#sectionSearchInput');
        const $results = $('#sectionSearchResults');
        const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c]));
        let activeIndex = 0;

        function matches() {
            const words = $search.val().toLowerCase().trim().split(/\s+/).filter(Boolean);
            if (!words.length) return null;
            const found = [];
            $selector.find('option').each(function () {
                const name = $(this).text();
                const category = window.sectionCategoriesOf(this).join(', ');
                const slug = $(this).data('slug') || '';
                const haystack = (name + ' ' + category + ' ' + slug).toLowerCase();
                if (words.every((w) => haystack.includes(w))) {
                    found.push({ id: this.value, name, category, slug, selected: this.selected });
                }
            });
            return found;
        }

        function renderResults() {
            const found = matches();
            if (found === null) {
                $results.addClass('d-none').empty();
                return;
            }
            activeIndex = Math.min(activeIndex, Math.max(found.length - 1, 0));
            if (!found.length) {
                $results.html('<div class="section-search__empty">No section matches "' + esc($search.val().trim()) + '"</div>').removeClass('d-none');
                return;
            }
            $results.html(found.slice(0, 50).map((s, i) => `
                <div class="section-search__row${i === activeIndex ? ' is-active' : ''}" role="option" aria-selected="${s.selected}" data-id="${esc(s.id)}">
                    <div>
                        <div class="section-search__name">${esc(s.name)}</div>
                        <div class="section-search__meta">${esc(s.slug)}</div>
                    </div>
                    <span class="section-search__cat">${esc(s.category)}</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary section-search__btn js-section-preview" tabindex="-1"
                            data-url="${esc(window.sectionPreviewUrl(s.id))}" data-name="${esc(s.name)}">Preview</button>
                    <button type="button" class="btn btn-sm text-nowrap ${s.selected ? 'btn-success' : 'btn-outline-primary'}" tabindex="-1">
                        ${s.selected ? '&#10003; Added' : '+ Add'}
                    </button>
                </div>`).join('')).removeClass('d-none');
        }

        // Add or remove one section through the selector, exactly like picking it there
        function toggleSection(id) {
            const values = ($selector.val() || []).map(String);
            const next = values.includes(String(id)) ? values.filter((v) => v !== String(id)) : values.concat(String(id));
            $selector.val(next).trigger('change');
            renderResults();
        }

        $search.on('input focus', function () { activeIndex = 0; renderResults(); });

        $search.on('keydown', function (e) {
            const $rows = $results.find('.section-search__row');
            if (e.key === 'Enter') {
                // never submit the page form from the search box
                e.preventDefault();
                if ($rows.length) toggleSection($rows.eq(activeIndex).data('id'));
            } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (!$rows.length) return;
                activeIndex = (activeIndex + (e.key === 'ArrowDown' ? 1 : -1) + $rows.length) % $rows.length;
                $rows.removeClass('is-active').eq(activeIndex).addClass('is-active')[0].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Escape') {
                $search.val('');
                renderResults();
            }
        });

        $results.on('mousedown', '.section-search__row', function (e) {
            e.preventDefault(); // keep focus in the search box
            if ($(e.target).closest('.js-section-preview').length) {
                $results.addClass('d-none'); // the list sits above the popup otherwise
                return; // Preview opens the popup instead
            }
            toggleSection($(this).data('id'));
        });

        // keep Added/Add states right when sections change in the selector itself
        $selector.on('change', function () { if (!$results.hasClass('d-none')) renderResults(); });

        $(document).on('mousedown', function (e) {
            if (!$(e.target).closest('.section-search').length) $results.addClass('d-none');
        });
    });
</script>
@endpush
