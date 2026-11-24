@extends('admin.layouts.app')

@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title">
                        <h2>Sections</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper d-flex gap-2 justify-content-end">
                        <a href="{{ route('section-categories.index') }}" class="btn btn-outline-primary">Manage Categories</a>
                        <a href="{{ route('section-templates.create') }}" class="btn btn-primary">+ Add New Section</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card-style mb-30">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- Filters --}}
                    <form method="GET" action="{{ route('section-templates.index') }}" class="row g-2 mb-3">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" placeholder="Search by name or slug..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $key => $catName)
                                    <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $catName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                            @if(request()->hasAny(['search', 'category']))
                                <a href="{{ route('section-templates.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                            @endif
                        </div>
                    </form>

                    @php
                        // Badge colours come from Sections > Categories
                        $catColors = \App\Models\SectionCategory::badgeClasses();
                    @endphp

                    <div class="table-wrapper table-responsive">
                        <table class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th><h6>#</h6></th>
                                    <th><h6>Name</h6></th>
                                    <th><h6>Categories</h6></th>
                                    <th><h6>Slug</h6></th>
                                    <th><h6>Fields</h6></th>
                                    <th><h6>Used On</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $index => $template)
                                    <tr>
                                        <td>{{ $templates->firstItem() + $index }}</td>
                                        <td>
                                            <p class="fw-bold mb-0">{{ $template->name }}</p>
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
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-success js-section-preview"
                                                        data-url="{{ route('section-templates.preview', $template) }}"
                                                        data-name="{{ $template->name }}">Preview</button>
                                                <a href="{{ route('section-templates.show', $template) }}" class="btn btn-sm btn-outline-primary">View</a>
                                                <a href="{{ route('section-templates.edit', $template) }}" class="btn btn-sm btn-info text-white">Edit</a>
                                                <form action="{{ route('section-templates.destroy', $template) }}" method="POST"
                                                      onsubmit="return confirm('Delete this section and all its fields?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                            @if($template->pages_count > 0) disabled title="Used on pages — remove it from those pages first" @endif>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No sections found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="mt-3">
                            {{ $templates->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section preview popup (opened by the Preview buttons above) --}}
@include('admin.modules.SectionTemplate._preview-modal')
@endsection

