@extends('admin.layouts.app')

@section('page-title', 'Edit Section Category')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Edit Section Category</h2>
                <p class="af-header__sub">Update category name, badge colour, and display order</p>
            </div>
            <a href="{{ route('section-categories.index') }}" class="at-btn at-btn--outline">Back</a>
        </div>

        <form action="{{ route('section-categories.update', $category) }}" method="POST" data-af-validate>
            @csrf
            @method('PUT')
            @include('admin.modules.SectionCategory._form')
        </form>
    </div>
</section>
@endsection
