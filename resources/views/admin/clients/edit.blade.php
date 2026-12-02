@extends('admin.layouts.app')

@section('page-title', 'Edit Client')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Edit Client</h2>
                <p class="af-header__sub">Update client company details and logo</p>
            </div>
            <a href="{{ route('clients.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data" data-af-validate>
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
                    <h4 class="af-card__title">Client Details</h4>
                </div>
                <div class="af-card__body">
                    <div class="row">
                        <div class="col-md-6 af-field">
                            <label for="company_name">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" data-af-label="Company Name" value="{{ old('company_name', $client->company_name) }}" required>
                            @error('company_name')<div class="af-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="logo">Company Logo</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*" data-af-image-input="clientLogoPreview">
                            <div id="clientLogoPreview" class="af-image-preview {{ $client->logo ? '' : 'd-none' }}">
                                <img src="{{ $client->logo ? asset('storage/' . $client->logo) : '' }}" alt="Preview" class="af-image-preview__thumb" data-af-preview-img>
                                <div class="af-image-preview__meta">
                                    <div class="af-image-preview__name" data-af-preview-name>{{ $client->logo ? basename($client->logo) : '' }}</div>
                                    <div class="af-image-preview__sub" data-af-preview-sub>{{ $client->logo ? 'Current logo' : '' }}</div>
                                </div>
                                <button type="button" class="af-image-preview__clear" data-af-preview-clear title="Clear preview">&times;</button>
                            </div>
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="city">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $client->city) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country" value="{{ old('country', $client->country) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="industry">Industry</label>
                            <input type="text" class="form-control" id="industry" name="industry" value="{{ old('industry', $client->industry) }}">
                        </div>
                        <div class="col-md-6 af-field">
                            <label for="service">Service</label>
                            <input type="text" class="form-control" id="service" name="service" value="{{ old('service', $client->service) }}">
                        </div>
                    </div>

                    <div class="af-actions-inline">
                        <button type="submit" class="at-btn at-btn--primary">Update</button>
                        <a href="{{ route('clients.index') }}" class="at-btn at-btn--outline">Back</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
