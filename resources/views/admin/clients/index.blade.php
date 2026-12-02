@extends('admin.layouts.app')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Clients',
            'count' => $clients->count(),
            'addUrl' => route('clients.create'),
            'addLabel' => 'Add Client',
        ])

        @php
            $industries = $clients->pluck('industry')->filter()->unique()->sort()->mapWithKeys(fn ($v) => [$v => $v])->all();
        @endphp

        @include('admin.components.table.filter', [
            'mode' => 'client',
            'searchPlaceholder' => 'Search company, city or industry...',
            'selects' => count($industries) ? [
                ['name' => 'industry', 'label' => 'Industry', 'options' => $industries, 'col' => 3],
            ] : [],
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
                                <th>Company</th>
                                <th>Location</th>
                                <th>Industry</th>
                                <th>Created Date</th>
                                <th class="text-end" style="width: 110px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $index => $client)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($client->logo)
                                                <img src="{{ asset('storage/' . $client->logo) }}"
                                                     alt="{{ $client->company_name }}"
                                                     style="width: 36px; height: 36px; flex-shrink: 0; object-fit: cover; border-radius: 50%; border: 1px solid rgba(61,90,46,0.14);">
                                            @endif
                                            <span class="fw-semibold">{{ $client->company_name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ trim(($client->city ?? '') . ($client->country ? ', ' . $client->country : ''), ', ') ?: '—' }}</td>
                                    <td>{{ $client->industry ?: '—' }}</td>
                                    <td data-date="{{ $client->created_at ? $client->created_at->format('Y-m-d') : '' }}">
                                        {{ $client->created_at ? $client->created_at->format('d-M-Y') : '—' }}
                                    </td>
                                    <td class="text-end">
                                        <div class="at-actions">
                                            <a href="{{ route('clients.edit', $client->id) }}"
                                               class="at-icon-btn at-icon-btn--edit"
                                               title="Edit Client">
                                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form action="{{ route('clients.destroy', $client->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="at-icon-btn at-icon-btn--delete" title="Delete Client">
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
