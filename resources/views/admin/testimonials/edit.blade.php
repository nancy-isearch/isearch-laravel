@extends('admin.layouts.app')

@section('page-title', 'Edit Testimonial')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Edit Testimonial</h2>
                <p class="af-header__sub">Update testimonial details and client logo</p>
            </div>
            <a href="{{ route('testimonials.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" data-af-validate>
            @csrf
            @method('PUT')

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
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" data-af-label="Name" value="{{ old('name', $testimonial->name) }}" required>
                            @error('name')<div class="af-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="designation">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $testimonial->designation) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="city">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $testimonial->city) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country" value="{{ old('country', $testimonial->country) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="industry">Industry</label>
                            <input type="text" class="form-control" id="industry" name="industry" value="{{ old('industry', $testimonial->industry) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="service">Service</label>
                            <input type="text" class="form-control" id="service" name="service" value="{{ old('service', $testimonial->service) }}">
                        </div>
                        <div class="col-md-12 af-field">
                            <label for="logo">Logo / Image</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*" data-af-image-input="testimonialLogoPreview">
                            <div id="testimonialLogoPreview" class="af-image-preview {{ $testimonial->logo ? '' : 'd-none' }}">
                                <img src="{{ $testimonial->logo ? asset('storage/' . $testimonial->logo) : '' }}" alt="Preview" class="af-image-preview__thumb" data-af-preview-img>
                                <div class="af-image-preview__meta">
                                    <div class="af-image-preview__name" data-af-preview-name>{{ $testimonial->logo ? basename($testimonial->logo) : '' }}</div>
                                    <div class="af-image-preview__sub" data-af-preview-sub>{{ $testimonial->logo ? 'Current image' : '' }}</div>
                                </div>
                                <button type="button" class="af-image-preview__clear" data-af-preview-clear title="Clear preview">&times;</button>
                            </div>
                        </div>
                        <div class="col-md-12 af-field">
                            <label for="testimonial">Testimonial <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('testimonial') is-invalid @enderror" id="testimonial" name="testimonial" data-af-label="Testimonial" rows="4" required>{{ old('testimonial', $testimonial->testimonial) }}</textarea>
                            @error('testimonial')<div class="af-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="af-actions-inline">
                        <button type="submit" class="at-btn at-btn--primary">Update</button>
                        <a href="{{ route('testimonials.index') }}" class="at-btn at-btn--outline">Back</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
