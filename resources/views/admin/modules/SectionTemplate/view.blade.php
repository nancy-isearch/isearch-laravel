@extends('admin.layouts.app')

@section('page-title', $sectionTemplate->name)

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">{{ $sectionTemplate->name }}</h2>
                <p class="af-header__sub">Section configuration, live preview, fields, and page usage</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('section-templates.edit', $sectionTemplate) }}" class="at-btn at-btn--primary">Edit Section</a>
                <a href="{{ route('section-templates.index') }}" class="at-btn at-btn--outline">Back</a>
            </div>
        </div>

        {{-- Metadata Card --}}
        <div class="af-card">
            <div class="af-card__head">
                <h4 class="af-card__title">Section Details</h4>
            </div>
            <div class="af-card__body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold mb-1">{{ count($sectionTemplate->categoryNames()) > 1 ? 'Categories' : 'Category' }}</div>
                        <div class="fw-semibold">{{ implode(', ', $sectionTemplate->categoryNames()) }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold mb-1">Slug</div>
                        <code>{{ $sectionTemplate->slug }}</code>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted fw-semibold mb-1">Frontend View</div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <code>resources/views/frontend/pages/sections/{{ $sectionTemplate->slug }}.blade.php</code>
                            @if(view()->exists($sectionTemplate->viewName()))
                                <span class="at-status at-status--active">Found</span>
                            @else
                                <span class="at-status at-status--inactive">Missing</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Preview Card --}}
        <div class="af-card">
            @php
                $previewUrl = route('section-templates.preview', $sectionTemplate);
                $previewSources = $sectionTemplate->pageSections
                    ->filter(fn ($ps) => $ps->page)
                    ->map(fn ($ps) => ['label' => $ps->page->name, 'url' => $previewUrl . '?page_section=' . $ps->id]);
            @endphp
            <div class="af-card__head">
                <h4 class="af-card__title">Live Preview</h4>
                @if($previewSources->isNotEmpty())
                    <div class="d-flex align-items-center gap-2 at-filter-field" style="min-width: 240px;">
                        <label for="previewSource" class="small text-muted fw-semibold mb-0 text-nowrap">Content:</label>
                        <select id="previewSource" class="form-select form-select-sm" style="width: 230px;">
                            <option value="{{ $previewUrl }}">Default content</option>
                            @foreach($previewSources as $source)
                                <option value="{{ $source['url'] }}">Page: {{ $source['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
            <div class="af-card__body">
                @include('admin.modules.SectionTemplate._preview-frame', ['frameId' => 'viewPreviewFrame', 'src' => $previewUrl])
            </div>
        </div>

        {{-- Fields Card --}}
        <div class="af-card">
            <div class="af-card__head">
                <h4 class="af-card__title">Fields ({{ $sectionTemplate->sectionFields->count() }})</h4>
            </div>
            <div class="af-card__body">
                <div class="at-table-wrap">
                    <table class="at-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Label</th>
                                <th>Key</th>
                                <th>Type</th>
                                <th style="width: 110px;">Required</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sectionTemplate->sectionFields as $field)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $field->field_label }}</td>
                                    <td><code>{{ $field->field_name }}</code></td>
                                    <td>
                                        <span class="badge" style="background:#E6F0FF; color:#2563EB; font-weight:600;">
                                            {{ \App\Models\SectionTemplate::FIELD_TYPES[$field->field_type] ?? $field->field_type }}
                                        </span>
                                        @if($field->field_type === 'repeater' && $field->sub_fields)
                                            <ul class="small text-muted mb-0 mt-1 ps-3">
                                                @foreach($field->sub_fields as $sub)
                                                    <li>{{ $sub['field_label'] ?? $sub['label'] ?? '' }} (<code>{{ $sub['field_name'] ?? $sub['name'] ?? '' }}</code>, {{ $sub['field_type'] ?? $sub['type'] ?? 'text' }})</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="at-status {{ $field->is_required ? 'at-status--active' : 'at-status--inactive' }}">
                                            {{ $field->is_required ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="at-empty">No fields defined.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Used On Pages Card --}}
        <div class="af-card">
            <div class="af-card__head">
                <h4 class="af-card__title">Used On Pages ({{ $pages->count() }})</h4>
            </div>
            <div class="af-card__body">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($pages as $page)
                        <a href="{{ route('pages.edit', $page) }}" class="at-btn at-btn--outline" style="height:34px; font-size:12.5px;">
                            {{ $page->name }}
                        </a>
                    @empty
                        <p class="text-muted mb-0">Not used on any page yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(function () {
        var $select = $('#previewSource');
        if (!$select.length) return;
        if ($.fn.select2) {
            $select.select2({
                width: '230px',
                minimumResultsForSearch: 6,
                dropdownCssClass: 'at-select2-dropdown'
            });
        }
        $select.on('change', function () {
            window.SectionPreview.load('viewPreviewFrame', $(this).val());
        });
    });
</script>
@endpush
