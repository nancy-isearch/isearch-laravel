@extends('admin.layouts.app')

@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title">
                        <h2>Edit Section: {{ $sectionTemplate->name }}</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper">
                        <a href="{{ route('section-templates.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('section-templates.update', $sectionTemplate) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.modules.SectionTemplate._form')
        </form>
    </div>
</section>
@endsection
