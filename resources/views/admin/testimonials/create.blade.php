@extends('admin.layouts.app')

@section('page-title', 'Add Testimonial')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Add Testimonial</h2>
                <p class="af-header__sub">Add a new client testimonial to display on the website</p>
            </div>
            <a href="{{ route('testimonials.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data" data-af-validate>
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="af-card">
                <div class="af-card__head">
                    <h4 class="af-card__title">Testimonial Details</h4>
                </div>
                <div class="af-card__body">
                    <div class="row">
                        <div class="col-md-6 af-field">
                            <label for="name">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" data-af-label="Name" value="{{ old('name') }}" required placeholder="e.g. Rahul Sharma">
                            @error('name')<div class="af-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="designation">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation') }}" placeholder="e.g. Marketing Director">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="city">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city') }}" placeholder="e.g. Mumbai">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country" value="{{ old('country') }}" placeholder="e.g. India">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="industry">Industry</label>
                            <input type="text" class="form-control" id="industry" name="industry" value="{{ old('industry') }}" placeholder="e.g. Healthcare">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="service">Service</label>
                            <input type="text" class="form-control" id="service" name="service" value="{{ old('service') }}" placeholder="e.g. Enterprise SEO">
                        </div>
                        <div class="col-md-12 af-field">
                            <label for="logo">Logo / Image</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*" data-af-image-input="testimonialLogoPreview">
                            <div id="testimonialLogoPreview" class="af-image-preview d-none">
                                <img src="" alt="Preview" class="af-image-preview__thumb" data-af-preview-img>
                                <div class="af-image-preview__meta">
                                    <div class="af-image-preview__name" data-af-preview-name></div>
                                    <div class="af-image-preview__sub" data-af-preview-sub></div>
                                </div>
                                <button type="button" class="af-image-preview__clear" data-af-preview-clear title="Remove image">&times;</button>
                            </div>
                        </div>
                        <div class="col-md-12 af-field">
                            <label for="testimonial">Testimonial <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('testimonial') is-invalid @enderror" id="testimonial" name="testimonial" data-af-label="Testimonial" rows="4" required placeholder="Write client feedback...">{{ old('testimonial') }}</textarea>
                            @error('testimonial')<div class="af-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="af-actions-inline">
                        <button type="submit" class="at-btn at-btn--primary">Submit</button>
                        <a href="{{ route('testimonials.index') }}" class="at-btn at-btn--outline">Back</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
