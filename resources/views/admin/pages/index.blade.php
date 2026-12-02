@extends('admin.layouts.app')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Pages',
            'count' => $pages->total(),
            'addUrl' => route('pages.create'),
            'addLabel' => 'Add Page',
            'filterActive' => request()->hasAny(['search', 'status', 'date_range']),
        ])

        @include('admin.components.table.filter', [
            'mode' => 'server',
            'action' => route('pages.index'),
            'searchPlaceholder' => 'Search by page name or slug...',
            'selects' => [
                [
                    'name' => 'status',
                    'label' => 'Status',
                    'options' => ['active' => 'Active', 'inactive' => 'Inactive'],
                ],
            ],
        ])

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="at-card">
            <div class="at-card__body">
                <div class="at-table-wrap">
                    <table class="at-table">
                        <thead>
                            <tr>
                                <th style="width: 65px;">Sr. No.</th>
                                <th>Page Name</th>
                                <th>Slug</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pages as $index => $page)
                                <tr>
                                    <td>{{ $pages->firstItem() + $index }}</td>
                                    <td class="fw-semibold">{{ $page->name }}</td>
                                    <td><code>{{ $page->slug }}</code></td>
                                    <td>{{ $page->created_at ? $page->created_at->format('d-M-Y') : '—' }}</td>
                                    <td>
                                        <span class="at-status {{ $page->is_active ? 'at-status--active' : 'at-status--inactive' }}">
                                            {{ $page->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="at-actions">
                                            <button type="button"
                                                    class="at-icon-btn at-icon-btn--copy"
                                                    title="Copy Page"
                                                    onclick="copyPage({{ $page->id }}, '{{ addslashes($page->name) }}')">
                                                <svg viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                            </button>
                                            <a href="{{ route('pages.edit', $page->id) }}"
                                               class="at-icon-btn at-icon-btn--edit"
                                               title="Edit Page">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form action="{{ route('pages.destroy', $page->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this page?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="at-icon-btn at-icon-btn--delete" title="Delete Page">
                                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="at-empty">No pages found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @include('admin.components.table.pagination', ['paginator' => $pages])
            </div>
        </div>
    </div>

    <!-- Copy Page Bootstrap Modal -->
    <div class="modal fade" id="copyPageModal" tabindex="-1" aria-labelledby="copyPageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="copyPageForm" method="POST" action="">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="copyPageModalLabel">Copy Page: <span id="originalPageName" class="text-primary"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="copyInputName" class="form-label">New Page Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="copyInputName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="copyInputSlug" class="form-label">New Page Slug <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="copyInputSlug" name="slug" required>
                            <small class="form-text text-muted">This will be the URL of the new page. Must be unique.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Copy Page</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function copyPage(pageId, pageName) {
        let form = document.getElementById('copyPageForm');
        form.action = '{{ url("admin/pages") }}/' + pageId + '/copy';
        document.getElementById('originalPageName').textContent = pageName;

        let nameInput = document.getElementById('copyInputName');
        let slugInput = document.getElementById('copyInputSlug');
        let newName = pageName + ' Copy';
        nameInput.value = newName;
        slugInput.value = newName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');

        var myModal = new bootstrap.Modal(document.getElementById('copyPageModal'));
        myModal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('copyInputName').addEventListener('input', function() {
            document.getElementById('copyInputSlug').value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        });
    });
    </script>
</section>
@endsection
