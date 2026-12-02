@extends('admin.layouts.app')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Section Categories',
            'count' => $categories->count(),
            'addUrl' => route('section-categories.create'),
            'addLabel' => 'Add Category',
        ])

        @include('admin.components.table.filter', [
            'mode' => 'client',
            'searchPlaceholder' => 'Search category name...',
            'showDateRange' => false,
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

        <div class="at-card">
            <div class="at-card__body">
                <div class="at-table-wrap">
                    <table class="at-table" data-at-datatable>
                        <thead>
                            <tr>
                                <th style="width: 65px;">Sr. No.</th>
                                <th>Name</th>
                                <th>Badge</th>
                                <th>Sections</th>
                                <th>Order</th>
                                <th class="text-end" style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $index => $category)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold d-block">{{ $category->name }}</span>
                                        @if($category->isProtected())
                                            <small class="text-muted">Built-in</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $category->badgeClass() }} px-2 py-1">{{ $category->name }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('section-templates.index', ['category' => $category->name]) }}" class="text-decoration-none fw-semibold">
                                            {{ $category->section_templates_count }} section(s)
                                        </a>
                                    </td>
                                    <td>{{ $category->sort_order }}</td>
                                    <td class="text-end">
                                        <div class="at-actions">
                                            <a href="{{ route('section-categories.edit', $category) }}"
                                               class="at-icon-btn at-icon-btn--edit"
                                               title="Edit Category">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            @if($category->isProtected())
                                                <button type="button"
                                                        class="at-icon-btn at-icon-btn--delete opacity-50"
                                                        title="Built-in category — cannot be deleted"
                                                        data-at-blocked="This is a built-in category and cannot be deleted.">
                                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            @else
                                                <form action="{{ route('section-categories.destroy', $category) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Delete this category?{{ $category->section_templates_count ? ' Its ' . $category->section_templates_count . ' section(s) lose this category (sections with no other category move to General).' : '' }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="at-icon-btn at-icon-btn--delete"
                                                            title="Delete Category">
                                                        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
