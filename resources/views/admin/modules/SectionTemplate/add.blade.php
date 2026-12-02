@extends('admin.layouts.app')

@section('page-title', 'Add Section')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Add Section</h2>
                <p class="af-header__sub">Create a reusable CMS section template and its fields</p>
            </div>
            <a href="{{ route('section-templates.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('section-templates.store') }}" method="POST" data-af-validate>
            @csrf
            @include('admin.modules.SectionTemplate._form')
        </form>
    </div>
</section>
@endsection
