@extends('admin.layouts.app')

@section('page-title', '404 Not Found')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        <div class="at-header">
            <div class="at-header__left">
                <h1 class="at-header__title">
                    Page Not Found
                    <span class="at-header__count">404</span>
                </h1>
            </div>
            <div class="at-header__actions">
                <a href="{{ url('/admin/dashboard') }}" class="at-btn at-btn--primary">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Back to Dashboard
                </a>
            </div>
        </div>

        <div class="af-card text-center mx-auto" style="max-width: 620px; padding: 48px 32px; margin-top: 24px;">
            <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3"
                 style="width: 72px; height: 72px; background: #E6F0FF; color: #2563EB;">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                    <path d="M11 8v3"/>
                    <circle cx="11" cy="14" r=".5" fill="currentColor"/>
                </svg>
            </div>

            <div class="mb-2">
                <span class="d-inline-block px-3 py-1 rounded-pill fw-bold"
                      style="background: #EFF6FF; color: #2563EB; border: 1px solid #DBEAFE; font-size: 13px; letter-spacing: 0.04em;">
                    ERROR 404
                </span>
            </div>

            <h2 class="fw-bold mb-2" style="color: #1E293B; font-size: 24px;">
                We couldn't find that admin page
            </h2>

            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">
                The URL <code class="px-2 py-1 rounded-2" style="background: #F1F5F9; color: #334155;">/{{ request()->path() }}</code>
                does not exist or may have been moved.
            </p>

            <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 mb-4">
                <a href="{{ url('/admin/dashboard') }}" class="at-btn at-btn--primary">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Go to Dashboard
                </a>
                <button type="button" onclick="window.history.back()" class="at-btn"
                        style="background: #F8FAFC; color: #334155; border-color: #E2E8F0;">
                    <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Go Back
                </button>
            </div>

            <div class="pt-3" style="border-top: 1px solid #E2E8F0;">
                <div class="small text-muted fw-semibold mb-2">Quick Links</div>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('pages.index') }}" class="text-decoration-none px-3 py-1 rounded-pill small fw-semibold" style="background: #F8FAFC; color: #2563EB; border: 1px solid #E2E8F0;">Pages</a>
                    <a href="{{ route('templates.index') }}" class="text-decoration-none px-3 py-1 rounded-pill small fw-semibold" style="background: #F8FAFC; color: #2563EB; border: 1px solid #E2E8F0;">Templates</a>
                    <a href="{{ route('section-templates.index') }}" class="text-decoration-none px-3 py-1 rounded-pill small fw-semibold" style="background: #F8FAFC; color: #2563EB; border: 1px solid #E2E8F0;">Sections</a>
                    <a href="{{ route('enquiries.index') }}" class="text-decoration-none px-3 py-1 rounded-pill small fw-semibold" style="background: #F8FAFC; color: #2563EB; border: 1px solid #E2E8F0;">Enquiries</a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
