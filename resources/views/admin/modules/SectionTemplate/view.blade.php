@extends('admin.layouts.app')

@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title">
                        <h2>{{ $sectionTemplate->name }}</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper d-flex gap-2 justify-content-end">
                        <a href="{{ route('section-templates.edit', $sectionTemplate) }}" class="btn btn-info text-white">Edit</a>
                        <a href="{{ route('section-templates.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-style mb-30">
            <div class="row">
                <div class="col-md-3 mb-2"><strong>{{ count($sectionTemplate->categoryNames()) > 1 ? 'Categories' : 'Category' }}:</strong> {{ implode(', ', $sectionTemplate->categoryNames()) }}</div>
                <div class="col-md-3 mb-2"><strong>Slug:</strong> <code>{{ $sectionTemplate->slug }}</code></div>
                <div class="col-md-6 mb-2">
                    <strong>Frontend view:</strong>
                    <code>resources/views/frontend/pages/sections/{{ $sectionTemplate->slug }}.blade.php</code>
                    @if(view()->exists($sectionTemplate->viewName()))
                        <span class="badge bg-success">Found</span>
                    @else
                        <span class="badge bg-danger">Missing</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-style mb-30">
            @php
                $previewUrl = route('section-templates.preview', $sectionTemplate);
                // one entry per page that uses this section, with that page's content
                $previewSources = $sectionTemplate->pageSections
                    ->filter(fn ($ps) => $ps->page)
                    ->map(fn ($ps) => ['label' => $ps->page->name, 'url' => $previewUrl . '?page_section=' . $ps->id]);
            @endphp
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <h4 class="mb-0 me-auto">Preview</h4>
                @if($previewSources->isNotEmpty())
                    <label for="previewSource" class="small text-muted mb-0">Content:</label>
                    <select id="previewSource" class="form-select form-select-sm" style="width:auto">
                        <option value="{{ $previewUrl }}">Default content</option>
                        @foreach($previewSources as $source)
                            <option value="{{ $source['url'] }}">Page: {{ $source['label'] }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            @include('admin.modules.SectionTemplate._preview-frame', ['frameId' => 'viewPreviewFrame', 'src' => $previewUrl])
        </div>

        <div class="card-style mb-30">
            <h4 class="mb-3">Fields ({{ $sectionTemplate->sectionFields->count() }})</h4>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Label</th>
                            <th>Key</th>
                            <th>Type</th>
                            <th>Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sectionTemplate->sectionFields as $field)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $field->field_label }}</td>
                                <td><code>{{ $field->field_name }}</code></td>
                                <td>
                                    {{ \App\Models\SectionTemplate::FIELD_TYPES[$field->field_type] ?? $field->field_type }}
                                    @if($field->field_type === 'repeater' && $field->sub_fields)
                                        <ul class="small text-muted mb-0 mt-1 ps-3">
                                            @foreach($field->sub_fields as $sub)
                                                <li>{{ $sub['field_label'] ?? $sub['label'] ?? '' }} (<code>{{ $sub['field_name'] ?? $sub['name'] ?? '' }}</code>, {{ $sub['field_type'] ?? $sub['type'] ?? 'text' }})</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td>{{ $field->is_required ? 'Yes' : 'No' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No fields defined.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-style mb-30">
            <h4 class="mb-3">Used On Pages ({{ $pages->count() }})</h4>
            @forelse($pages as $page)
                <a href="{{ route('pages.edit', $page) }}" class="btn btn-sm btn-outline-primary me-1 mb-1">{{ $page->name }}</a>
            @empty
                <p class="text-muted mb-0">Not used on any page yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var select = document.getElementById('previewSource');
        if (!select) return;
        select.addEventListener('change', function () {
            window.SectionPreview.load('viewPreviewFrame', select.value);
        });
    })();
</script>
@endpush
