@extends('admin.layouts.app')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Sections',
            'count' => $templates->total(),
            'secondaryUrl' => route('section-categories.index'),
            'secondaryLabel' => 'Manage Categories',
            'addUrl' => route('section-templates.create'),
            'addLabel' => 'Add Section',
            'filterActive' => request()->hasAny(['search', 'category', 'date_range']),
        ])

        @include('admin.components.table.filter', [
            'mode' => 'server',
            'action' => route('section-templates.index'),
            'searchPlaceholder' => 'Search by name or slug...',
            'selects' => [
                [
                    'name' => 'category',
                    'label' => 'Category',
                    'options' => $categories,
                ],
            ],
        ])

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @php
            $catColors = \App\Models\SectionCategory::badgeClasses();
        @endphp

        <div class="at-card">
            <div class="at-card__body">
                <div class="at-table-wrap">
                    <table class="at-table">
                        <thead>
                            <tr>
                                <th style="width: 65px;">Sr. No.</th>
                                <th>Section Name</th>
                                <th>Categories</th>
                                <th>Slug</th>
                                <th>Fields</th>
                                <th>Used On</th>
                                <th class="text-end" style="width: 165px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($templates as $index => $template)
                                <tr>
                                    <td>{{ $templates->firstItem() + $index }}</td>
                                    <td>
                                        <span class="fw-semibold d-block">{{ $template->name }}</span>
                                        @unless(view()->exists($template->viewName()))
                                            <small class="text-danger" title="resources/views/frontend/pages/sections/{{ $template->slug }}.blade.php">Frontend view missing</small>
                                        @endunless
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($template->categoryNames() as $catName)
                                                <span class="badge {{ $catColors[$catName] ?? 'bg-secondary text-white' }} px-2 py-1">
                                                    {{ $catName }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td><code>{{ $template->slug }}</code></td>
                                    <td>{{ $template->section_fields_count }}</td>
                                    <td>{{ $template->pages_count }} page(s)</td>
                                    <td class="text-end">
                                        <div class="at-actions">
                                            <button type="button"
                                                    class="at-icon-btn at-icon-btn--view js-section-preview"
                                                    data-url="{{ route('section-templates.preview', $template) }}"
                                                    data-name="{{ $template->name }}"
                                                    title="Preview Section">
                                                <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            </button>
                                            <a href="{{ route('section-templates.show', $template) }}"
                                               class="at-icon-btn at-icon-btn--copy"
                                               title="View Details">
                                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                            </a>
                                            <a href="{{ route('section-templates.edit', $template) }}"
                                               class="at-icon-btn at-icon-btn--edit"
                                               title="Edit Section">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                                @if($template->pages_count > 0)
                                                    <button type="button"
                                                            class="at-icon-btn at-icon-btn--delete opacity-50"
                                                            title="Used on {{ $template->pages_count }} page(s) — remove it from those pages first"
                                                            data-at-blocked="This section is used on {{ $template->pages_count }} page(s). Please remove it from those pages before deleting.">
                                                        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                    </button>
                                                @else
                                                    <form action="{{ route('section-templates.destroy', $template) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Delete this section and all its fields?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="at-icon-btn at-icon-btn--delete"
                                                                title="Delete Section">
                                                            <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                        </button>
                                                    </form>
                                                @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="at-empty">No sections found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @include('admin.components.table.pagination', ['paginator' => $templates])
            </div>
        </div>
    </div>
</section>

@include('admin.modules.SectionTemplate._preview-modal')
@endsection
