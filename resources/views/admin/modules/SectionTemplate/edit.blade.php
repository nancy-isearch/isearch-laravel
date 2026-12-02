@extends('admin.layouts.app')

@section('page-title', 'Edit Section')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Edit Section: {{ $sectionTemplate->name }}</h2>
                <p class="af-header__sub">Update section configuration and field definitions</p>
            </div>
            <a href="{{ route('section-templates.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('section-templates.update', $sectionTemplate) }}" method="POST" data-af-validate>
            @csrf
            @method('PUT')
            @include('admin.modules.SectionTemplate._form')
        </form>
    </div>
</section>
@endsection
