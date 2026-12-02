@extends('admin.layouts.app')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Testimonials',
            'count' => $testimonials->count(),
            'addUrl' => route('testimonials.create'),
            'addLabel' => 'Add Testimonial',
        ])

        @include('admin.components.table.filter', [
            'mode' => 'client',
            'searchPlaceholder' => 'Search name, designation or city...',
        ])

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="at-card">
            <div class="at-card__body">
                <div class="at-table-wrap">
                    <table class="at-table" data-at-datatable data-date-col="4">
                        <thead>
                            <tr>
                                <th style="width: 65px;">Sr. No.</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Location</th>
                                <th>Created Date</th>
                                <th class="text-end" style="width: 110px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($testimonials as $index => $testimonial)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($testimonial->logo)
                                                <img src="{{ asset('storage/' . $testimonial->logo) }}"
                                                     alt="{{ $testimonial->name }}"
                                                     style="width: 36px; height: 36px; object-fit: cover; border-radius: 50%; border: 1px solid rgba(61,90,46,0.14);">
                                            @endif
                                            <span class="fw-semibold">{{ $testimonial->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $testimonial->designation ?: '—' }}</td>
                                    <td>{{ trim(($testimonial->city ?? '') . ($testimonial->country ? ', ' . $testimonial->country : ''), ', ') ?: '—' }}</td>
                                    <td data-date="{{ $testimonial->created_at ? $testimonial->created_at->format('Y-m-d') : '' }}">
                                        {{ $testimonial->created_at ? $testimonial->created_at->format('d-M-Y') : '—' }}
                                    </td>
                                    <td class="text-end">
                                        <div class="at-actions">
                                            <a href="{{ route('testimonials.edit', $testimonial->id) }}"
                                               class="at-icon-btn at-icon-btn--edit"
                                               title="Edit Testimonial">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form action="{{ route('testimonials.destroy', $testimonial->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="at-icon-btn at-icon-btn--delete" title="Delete Testimonial">
                                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
