@extends('admin.layouts.app')

@push('styles')
<style>
    .dash-page .dash-stats--sm .dash-stat-value { font-size: 34px; }
    .dash-page .dash-row { margin-bottom: 28px; }
    .dash-page .dash-status-list { list-style: none; padding: 20px 24px; margin: 0; display: flex; flex-direction: column; gap: 16px; }
    .dash-page .dash-status-list li { display: flex; flex-direction: column; gap: 6px; }
    .dash-page .dash-status-list .dash-status-row { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; }
    .dash-page .dash-bar { height: 8px; border-radius: 100px; background: var(--dash-surface-3); overflow: hidden; }
    .dash-page .dash-bar span { display: block; height: 100%; border-radius: 100px; }
    .dash-page .dash-badge { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 100px; white-space: nowrap; }
    .dash-page .dash-badge--pending   { background: #fff3eb; color: #c96b24; }
    .dash-page .dash-badge--progress  { background: #e8f0fb; color: #2f6fb8; }
    .dash-page .dash-badge--completed { background: #eef4e8; color: #3d5a2e; }
    .dash-page .dash-badge--muted     { background: #f2f2f2; color: #777; }
    .dash-page .dash-muted { font-size: 12px; color: var(--dash-text-muted); }
    .dash-page .dash-card__foot { padding: 12px 24px; border-top: 1.5px solid var(--dash-border); text-align: right; }
    .dash-page .dash-card__foot a { font-size: 12.5px; font-weight: 700; color: var(--dash-primary); text-decoration: none; }
    .dash-page .dash-chart-wrap { min-height: 300px; height: 300px; }
</style>
@endpush

@section('content')
@php
    $statusBadge = [
        'pending'     => ['dash-badge--pending', 'Pending'],
        'in-progress' => ['dash-badge--progress', 'In Progress'],
        'completed'   => ['dash-badge--completed', 'Completed'],
    ];
    $enqTotal = max($enquiries['total'], 1);
@endphp
<section class="section dash-page">
    <div class="container-fluid">

        {{-- ══ PAGE HEADER ══ --}}
        <div class="dash-header">
            <div class="dash-header__left">
                <span class="dash-eyebrow">Admin Panel</span>
                <h2 class="dash-title">Welcome back, <em>{{ auth()->user()->name }}</em></h2>
                <p class="dash-subtitle">Here's what's happening with your website today</p>
            </div>
            <div class="dash-header__right">
                <div class="dash-date-badge">
                    <i class="lni lni-calendar"></i>
                    <span>{{ now()->format('l, d F Y') }}</span>
                </div>
            </div>
        </div>

        {{-- ══ MAIN STATS ══ --}}
        <div class="dash-stats">
            <div class="dash-stat-card dash-stat-card--amber">
                <div class="dash-stat-card__top">
                    <div class="dash-stat-icon dash-stat-icon--amber"><i class="lni lni-envelope"></i></div>
                    <a href="{{ route('enquiries.index') }}" class="dash-stat-card__link">View all <i class="lni lni-arrow-right"></i></a>
                </div>
                <div class="dash-stat-body">
                    <div class="dash-stat-value">{{ number_format($enquiries['total']) }}</div>
                    <div class="dash-stat-label">Total Enquiries</div>
                </div>
                <div class="dash-stat-footer">
                    <span class="dash-stat-pill dash-stat-pill--success">{{ $enquiries['today'] }} today</span>
                    <span class="dash-stat-pill dash-stat-pill--success">{{ $enquiries['month'] }} this month</span>
                </div>
            </div>

            <div class="dash-stat-card dash-stat-card--blue">
                <div class="dash-stat-card__top">
                    <div class="dash-stat-icon dash-stat-icon--blue"><i class="lni lni-alarm-clock"></i></div>
                    <a href="{{ route('enquiries.index') }}" class="dash-stat-card__link">Follow up <i class="lni lni-arrow-right"></i></a>
                </div>
                <div class="dash-stat-body">
                    <div class="dash-stat-value">{{ number_format($enquiries['pending']) }}</div>
                    <div class="dash-stat-label">Pending Enquiries</div>
                </div>
                <div class="dash-stat-footer">
                    <span class="dash-stat-pill {{ $enquiries['pending'] ? 'dash-stat-pill--danger' : 'dash-stat-pill--success' }}">
                        {{ $enquiries['pending'] ? 'Needs attention' : 'All caught up' }}
                    </span>
                </div>
            </div>

            <div class="dash-stat-card dash-stat-card--green">
                <div class="dash-stat-card__top">
                    <div class="dash-stat-icon dash-stat-icon--green"><i class="lni lni-empty-file"></i></div>
                    <a href="{{ route('pages.index') }}" class="dash-stat-card__link">Manage <i class="lni lni-arrow-right"></i></a>
                </div>
                <div class="dash-stat-body">
                    <div class="dash-stat-value">{{ number_format($pages['total']) }}</div>
                    <div class="dash-stat-label">Pages</div>
                </div>
                <div class="dash-stat-footer">
                    <span class="dash-stat-pill dash-stat-pill--success">{{ $pages['active'] }} active</span>
                    @if ($pages['total'] - $pages['active'] > 0)
                        <span class="dash-stat-pill dash-stat-pill--danger">{{ $pages['total'] - $pages['active'] }} inactive</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══ CONTENT COUNTS ══ --}}
        <div class="dash-stats dash-stats--sm" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            @foreach ([
                ['Sections', $counts['sections'], 'lni-layers', 'green', route('section-templates.index')],
                ['Templates', $counts['templates'], 'lni-layout', 'blue', route('templates.index')],
                ['Testimonials', $counts['testimonials'], 'lni-users', 'amber', route('testimonials.index')],
                ['Clients', $counts['clients'], 'lni-briefcase', 'green', route('clients.index')],
            ] as [$label, $value, $icon, $color, $url])
                <a href="{{ $url }}" class="dash-stat-card dash-stat-card--{{ $color }}" style="text-decoration:none;">
                    <div class="dash-stat-card__top">
                        <div class="dash-stat-icon dash-stat-icon--{{ $color }}"><i class="lni {{ $icon }}"></i></div>
                    </div>
                    <div class="dash-stat-body">
                        <div class="dash-stat-value">{{ number_format($value) }}</div>
                        <div class="dash-stat-label">{{ $label }}</div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- ══ CHART + STATUS ══ --}}
        <div class="row dash-row g-4">
            <div class="col-xl-8">
                <div class="dash-card">
                    <div class="dash-card__head">
                        <div>
                            <span class="dash-card__head-title">Enquiries – last 30 days</span>
                            <p class="dash-card__head-sub">{{ array_sum($chart['data']) }} enquiries received</p>
                        </div>
                    </div>
                    <div class="dash-chart-wrap"><canvas id="enquiryChart"></canvas></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="dash-card">
                    <div class="dash-card__head">
                        <div>
                            <span class="dash-card__head-title">Enquiry status</span>
                            <p class="dash-card__head-sub">All-time breakdown</p>
                        </div>
                    </div>
                    <ul class="dash-status-list">
                        @foreach ([
                            ['Pending', $enquiries['pending'], '#e8813a'],
                            ['In Progress', $enquiries['progress'], '#2f6fb8'],
                            ['Completed', $enquiries['completed'], '#3d5a2e'],
                        ] as [$label, $value, $color])
                            <li>
                                <div class="dash-status-row">
                                    <span>{{ $label }}</span>
                                    <span>{{ number_format($value) }} <span class="dash-muted">({{ round($value / $enqTotal * 100) }}%)</span></span>
                                </div>
                                <div class="dash-bar"><span style="width: {{ $value / $enqTotal * 100 }}%; background: {{ $color }};"></span></div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- ══ RECENT ACTIVITY ══ --}}
        <div class="row dash-row g-4">
            <div class="col-xl-7">
                <div class="dash-card">
                    <div class="dash-card__head">
                        <div>
                            <span class="dash-card__head-title">Latest enquiries</span>
                            <p class="dash-card__head-sub">Most recent leads from the website</p>
                        </div>
                    </div>
                    <div class="dash-table-scroll">
                        <table class="dash-top-table">
                            <thead>
                                <tr><th>Name</th><th>Service</th><th>Status</th><th>Received</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($recentEnquiries as $enq)
                                    @php [$cls, $text] = $statusBadge[$enq->status] ?? ['dash-badge--muted', ucfirst($enq->status)]; @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $enq->name }}</strong><br>
                                            <span class="dash-muted">{{ $enq->email }}</span>
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($enq->service, 30) }}</td>
                                        <td><span class="dash-badge {{ $cls }}">{{ $text }}</span></td>
                                        <td class="dash-muted" title="{{ $enq->created_at }}">{{ $enq->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="dash-muted text-center">No enquiries yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="dash-card__foot"><a href="{{ route('enquiries.index') }}">View all enquiries →</a></div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="dash-card">
                    <div class="dash-card__head">
                        <div>
                            <span class="dash-card__head-title">Recently updated pages</span>
                            <p class="dash-card__head-sub">Pages edited most recently</p>
                        </div>
                    </div>
                    <div class="dash-table-scroll">
                        <table class="dash-top-table">
                            <thead>
                                <tr><th>Page</th><th>Status</th><th>Updated</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($recentPages as $page)
                                    <tr>
                                        <td>
                                            <a href="{{ route('pages.edit', $page->id) }}"><strong>{{ $page->name }}</strong></a><br>
                                            <span class="dash-muted">/{{ ltrim($page->slug, '/') }}</span>
                                        </td>
                                        <td>
                                            <span class="dash-badge {{ $page->is_active ? 'dash-badge--completed' : 'dash-badge--muted' }}">
                                                {{ $page->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="dash-muted">{{ optional($page->updated_at)->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="dash-muted text-center">No pages yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="dash-card__foot"><a href="{{ route('pages.index') }}">View all pages →</a></div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    (function () {
        var el = document.getElementById('enquiryChart');
        if (!el || typeof Chart === 'undefined') return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: @json($chart['labels']),
                datasets: [{
                    label: 'Enquiries',
                    data: @json($chart['data']),
                    backgroundColor: '#3d5a2e',
                    hoverBackgroundColor: '#e8813a',
                    borderRadius: 6,
                    maxBarThickness: 22
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 10 } },
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    })();
</script>
@endpush
