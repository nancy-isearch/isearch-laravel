@extends('admin.layouts.app')

@section('page-title', 'Add Section Category')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Add Section Category</h2>
                <p class="af-header__sub">Create a category to group CMS sections in the page builder</p>
            </div>
            <a href="{{ route('section-categories.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('section-categories.store') }}" method="POST" data-af-validate>
            @csrf
            @include('admin.modules.SectionCategory._form')
        </form>
    </div>
</section>
@endsection
