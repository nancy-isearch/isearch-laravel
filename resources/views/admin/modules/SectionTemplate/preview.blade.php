{{--
    Admin-only preview of one section, rendered with the real frontend layout
    (CSS, fonts, enquiry popup) but without header, footer or analytics
    ($bareLayout). Loaded inside an iframe on the Sections list / View page.
--}}
@extends('frontend.layouts.app')

@section('content')
    @php
        $cssPath = 'assets/frontend/css/pages/sections/' . $sectionTemplate->slug . '.css';
    @endphp
    @if(file_exists(public_path($cssPath)))
        @push('styles')
            <link rel="stylesheet" href="{{ asset($cssPath) }}">
        @endpush
    @endif

    <main class="page-content">
        @if(view()->exists($sectionTemplate->viewName()))
            @include($sectionTemplate->viewName(), ['content' => $content])
        @else
            <div class="container py-5 text-center">
                <p class="text-danger mb-1"><strong>No frontend view for this section yet.</strong></p>
                <code>resources/views/frontend/pages/sections/{{ $sectionTemplate->slug }}.blade.php</code>
            </div>
        @endif
    </main>
@endsection
