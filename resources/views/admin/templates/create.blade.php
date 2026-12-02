@extends('admin.layouts.app')

@section('page-title', 'Create Template')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Create Template</h2>
                <p class="af-header__sub">Define a reusable page layout with pre-selected sections</p>
            </div>
            <a href="{{ route('templates.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data" data-af-validate>
            @csrf

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="af-card">
                <div class="af-card__head">
                    <h4 class="af-card__title">Template Details</h4>
                </div>
                <div class="af-card__body">
                    <div class="row">
                        <div class="col-md-6 af-field">
                            <label for="tplName">Template Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="tplName"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   data-af-label="Template Name"
                                   required
                                   placeholder="e.g. SEO Landing Page"
                                   value="{{ old('name') }}">
                            @error('name')
                                <div class="af-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 af-field">
                            <label for="tplImage">Template Image (Preview)</label>
                            <input type="file"
                                   id="tplImage"
                                   name="image"
                                   class="form-control"
                                   accept="image/*"
                                   data-af-image-input="tplImagePreview">
                            <div id="tplImagePreview" class="af-image-preview d-none">
                                <img src="" alt="Preview" class="af-image-preview__thumb" data-af-preview-img>
                                <div class="af-image-preview__meta">
                                    <div class="af-image-preview__name" data-af-preview-name></div>
                                    <div class="af-image-preview__sub" data-af-preview-sub></div>
                                </div>
                                <button type="button" class="af-image-preview__clear" data-af-preview-clear title="Remove image">&times;</button>
                            </div>
                        </div>

                        <div class="col-md-12 af-field">
                            <label for="tplDesc">Description</label>
                            <textarea id="tplDesc" name="description" class="form-control" rows="3" placeholder="Short description of this template...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-12 af-field">
                            <label>Select Sections for this Template</label>
                            <p class="text-muted small mb-2">Search and select the sections you want included in this template.</p>
                            <div class="af-check-box">
                                <input type="search"
                                       class="form-control af-check-search"
                                       placeholder="Search sections..."
                                       data-af-check-search="tplSectionGrid">
                                <div class="af-check-grid" id="tplSectionGrid">
                                    @foreach($sectionTemplates as $sectionTemplate)
                                        <label class="af-check-item" for="section{{ $sectionTemplate->id }}">
                                            <input class="form-check-input" type="checkbox" name="sections[]" value="{{ $sectionTemplate->id }}" id="section{{ $sectionTemplate->id }}">
                                            <span>{{ $sectionTemplate->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="af-switch-wrap form-check form-switch">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">Is Active?</label>
                            </div>
                        </div>
                    </div>

                    <div class="af-actions-inline">
                        <button type="submit" class="at-btn at-btn--primary">Submit</button>
                        <a href="{{ route('templates.index') }}" class="at-btn at-btn--outline">Back</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
