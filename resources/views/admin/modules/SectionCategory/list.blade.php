@extends('admin.layouts.app')

@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title">
                        <h2>Section Categories</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper d-flex gap-2 justify-content-end">
                        <a href="{{ route('section-templates.index') }}" class="btn btn-outline-primary">Back to Sections</a>
                        <a href="{{ route('section-categories.create') }}" class="btn btn-primary">+ Add New Category</a>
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

                    <p class="text-muted mb-3">
                        Categories group sections in the page builder's section picker.
                        <strong>Common</strong> sections show under every category;
                        <strong>General</strong> is where sections go when their category is deleted.
                    </p>

                    <div class="table-wrapper table-responsive">
                        <table class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th><h6>#</h6></th>
                                    <th><h6>Name</h6></th>
                                    <th><h6>Badge</h6></th>
                                    <th><h6>Sections</h6></th>
                                    <th><h6>Order</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $index => $category)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <p class="fw-bold mb-0">{{ $category->name }}</p>
                                            @if($category->isProtected())
                                                <small class="text-muted">Built-in</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $category->badgeClass() }} px-2 py-1">{{ $category->name }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('section-templates.index', ['category' => $category->name]) }}">
                                                {{ $category->section_templates_count }} section(s)
                                            </a>
                                        </td>
                                        <td>{{ $category->sort_order }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('section-categories.edit', $category) }}" class="btn btn-sm btn-info text-white">Edit</a>
                                                <form action="{{ route('section-categories.destroy', $category) }}" method="POST"
                                                      onsubmit="return confirm('Delete this category?{{ $category->section_templates_count ? ' Its ' . $category->section_templates_count . ' section(s) lose this category (sections with no other category move to General).' : '' }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                            @if($category->isProtected()) disabled title="Built-in category - can't be deleted" @endif>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
