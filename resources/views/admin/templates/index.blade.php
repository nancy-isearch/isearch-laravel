@extends('admin.layouts.app')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Templates',
            'count' => $templates->total(),
            'addUrl' => route('templates.create'),
            'addLabel' => 'Add Template',
            'filterActive' => request()->hasAny(['search', 'status', 'date_range']),
        ])

        @include('admin.components.table.filter', [
            'mode' => 'server',
            'action' => route('templates.index'),
            'searchPlaceholder' => 'Search by template name...',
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
                                <th>Preview</th>
                                <th>Template Name</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($templates as $index => $template)
                                <tr>
                                    <td>{{ $templates->firstItem() + $index }}</td>
                                    <td>
                                        @if($template->image)
                                            <img src="{{ Storage::url($template->image) }}" alt="{{ $template->name }}" style="width: 64px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid rgba(61,90,46,0.12);">
                                        @else
                                            <span class="text-muted small">No Image</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $template->name }}</td>
                                    <td>{{ $template->created_at ? $template->created_at->format('d-M-Y') : '—' }}</td>
                                    <td>
                                        <span class="at-status {{ $template->is_active ? 'at-status--active' : 'at-status--inactive' }}">
                                            {{ $template->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="at-actions">
                                            <a href="{{ route('templates.edit', $template->id) }}"
                                               class="at-icon-btn at-icon-btn--edit"
                                               title="Edit Template">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form action="{{ route('templates.destroy', $template->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this template?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="at-icon-btn at-icon-btn--delete" title="Delete Template">
                                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="at-empty">No templates found.</td>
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
@endsection
