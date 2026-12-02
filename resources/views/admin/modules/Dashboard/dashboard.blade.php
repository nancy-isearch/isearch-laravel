@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ url('assets/admin/css/admin-dashboard.css') }}?v={{ @filemtime(public_path('assets/admin/css/admin-dashboard.css')) ?: '20261127' }}" />
@endpush

@section('content')
@php
    $enqTotal = max($enquiries['total'], 1);
    $pendingPct = round(($enquiries['pending'] / $enqTotal) * 100);
    $progressPct = round(($enquiries['progress'] / $enqTotal) * 100);
    $completedPct = round(($enquiries['completed'] / $enqTotal) * 100);
@endphp

<section class="section dash-v2">
    <div class="container-fluid">

        {{-- ══ LIGHT PASTEL WELCOME BANNER ══ --}}
        <div class="dash-hero">
            <svg class="dash-hero__wave" viewBox="0 0 1200 180" preserveAspectRatio="none">
                <path d="M0,120 C240,170 480,40 760,95 C980,138 1100,60 1200,40 L1200,180 L0,180 Z" fill="rgba(37,99,235,0.08)" />
                <path d="M0,150 C320,90 620,175 940,110 C1080,82 1150,105 1200,90 L1200,180 L0,180 Z" fill="rgba(139,92,246,0.08)" />
            </svg>

            <div class="dash-hero__content">
                <h2 class="dash-hero__title">Welcome back, {{ auth()->user()->name }}!</h2>
                <p class="dash-hero__sub">Here's what's happening with your website today.</p>
            </div>

            <div class="dash-hero__actions">
                <div class="dash-hero__date">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span>{{ now()->format('l, d F Y') }}</span>
                </div>
                <a href="{{ route('pages.create') }}" class="at-btn at-btn--primary">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                    <span>New Page</span>
                </a>
            </div>
        </div>

        {{-- ══ 4-COLUMN KPI CARDS (Royal Blue, Lavender, Orange, Soft Pink) ══ --}}
        <div class="dash-kpi-row">
            <a href="{{ route('enquiries.index') }}" class="dash-stat-tile dash-stat-tile--blue">
                <div class="dash-stat-tile__left">
                    <div class="dash-stat-tile__icon">
                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <div class="dash-stat-tile__val">{{ number_format($enquiries['total']) }}</div>
                        <div class="dash-stat-tile__lbl">Total Enquiries</div>
                    </div>
                </div>
                <span class="dash-stat-tile__badge">+{{ $enquiries['month'] }} month</span>
                <svg class="dash-stat-tile__wave" viewBox="0 0 260 36" preserveAspectRatio="none">
                    <path d="M0,28 C55,22 95,12 145,18 C195,24 220,10 260,6 L260,36 L0,36 Z" fill="rgba(37,99,235,0.09)" />
                    <path d="M0,28 C55,22 95,12 145,18 C195,24 220,10 260,6" fill="none" stroke="rgba(37,99,235,0.40)" stroke-width="1.6" />
                </svg>
            </a>

            <a href="{{ route('enquiries.index') }}" class="dash-stat-tile dash-stat-tile--purple">
                <div class="dash-stat-tile__left">
                    <div class="dash-stat-tile__icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <div class="dash-stat-tile__val">{{ number_format($enquiries['pending']) }}</div>
                        <div class="dash-stat-tile__lbl">Pending Enquiries</div>
                    </div>
                </div>
                <span class="dash-stat-tile__badge">{{ $enquiries['today'] }} today</span>
                <svg class="dash-stat-tile__wave" viewBox="0 0 260 36" preserveAspectRatio="none">
                    <path d="M0,28 C60,18 110,26 160,14 C200,6 230,16 260,10 L260,36 L0,36 Z" fill="rgba(139,92,246,0.10)" />
                    <path d="M0,28 C60,18 110,26 160,14 C200,6 230,16 260,10" fill="none" stroke="rgba(139,92,246,0.42)" stroke-width="1.6" />
                </svg>
            </a>

            <a href="{{ route('pages.index') }}" class="dash-stat-tile dash-stat-tile--orange">
                <div class="dash-stat-tile__left">
                    <div class="dash-stat-tile__icon">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div>
                        <div class="dash-stat-tile__val">{{ number_format($pages['total']) }}</div>
                        <div class="dash-stat-tile__lbl">Website Pages</div>
                    </div>
                </div>
                <span class="dash-stat-tile__badge">{{ $pages['active'] }} active</span>
                <svg class="dash-stat-tile__wave" viewBox="0 0 260 36" preserveAspectRatio="none">
                    <path d="M0,26 C65,20 115,28 170,15 C215,6 238,14 260,8 L260,36 L0,36 Z" fill="rgba(249,115,22,0.10)" />
                    <path d="M0,26 C65,20 115,28 170,15 C215,6 238,14 260,8" fill="none" stroke="rgba(249,115,22,0.42)" stroke-width="1.6" />
                </svg>
            </a>

            <a href="{{ route('section-templates.index') }}" class="dash-stat-tile dash-stat-tile--pink">
                <div class="dash-stat-tile__left">
                    <div class="dash-stat-tile__icon">
                        <svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                    </div>
                    <div>
                        <div class="dash-stat-tile__val">{{ number_format($counts['sections']) }}</div>
                        <div class="dash-stat-tile__lbl">Total Sections</div>
                    </div>
                </div>
                <span class="dash-stat-tile__badge">{{ $counts['templates'] }} templates</span>
                <svg class="dash-stat-tile__wave" viewBox="0 0 260 36" preserveAspectRatio="none">
                    <path d="M0,28 C50,24 105,14 155,20 C205,25 230,12 260,8 L260,36 L0,36 Z" fill="rgba(236,72,153,0.10)" />
                    <path d="M0,28 C50,24 105,14 155,20 C205,25 230,12 260,8" fill="none" stroke="rgba(236,72,153,0.42)" stroke-width="1.6" />
                </svg>
            </a>
        </div>

        {{-- ══ ANALYTICS ROW: AREA LINE CHART + DONUT STATUS ══ --}}
        <div class="row g-3 mb-3">
            <div class="col-xl-8">
                <div class="dash-box h-100">
                    <div class="dash-box__head">
                        <div class="dash-box__title-wrap">
                            <div class="dash-box__icon">
                                <svg viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                            </div>
                            <div>
                                <h3 class="dash-box__title">Enquiries Overview</h3>
                                <p class="dash-box__sub">Last 30 days ({{ array_sum($chart['data']) }} received)</p>
                            </div>
                        </div>
                        <div class="dash-legend">
                            <span><i class="dash-legend__dot" style="background:#2563eb;"></i>Enquiries</span>
                        </div>
                    </div>
                    <div class="dash-box__body">
                        <div class="dash-chart-area"><canvas id="enquiryChart"></canvas></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="dash-box h-100">
                    <div class="dash-box__head">
                        <div class="dash-box__title-wrap">
                            <div class="dash-box__icon">
                                <svg viewBox="0 0 24 24"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                            </div>
                            <div>
                                <h3 class="dash-box__title">Enquiry Status</h3>
                                <p class="dash-box__sub">All-time breakdown</p>
                            </div>
                        </div>
                        <a href="{{ route('enquiries.index') }}" class="dash-box__link">Manage &rarr;</a>
                    </div>
                    <div class="dash-box__body d-flex align-items-center">
                        <div class="dash-donut-wrap w-100">
                            <div class="dash-donut-canvas-box">
                                <canvas id="statusDonutChart"></canvas>
                                <div class="dash-donut-center">
                                    <strong>{{ number_format($enquiries['total']) }}</strong>
                                    <span>Total</span>
                                </div>
                            </div>
                            <ul class="dash-donut-legend">
                                <li>
                                    <span class="dash-donut-legend__lbl">
                                        <i class="dash-legend__dot" style="background:#2563eb;"></i>Pending
                                    </span>
                                    <span class="dash-donut-legend__val">{{ number_format($enquiries['pending']) }} ({{ $pendingPct }}%)</span>
                                </li>
                                <li>
                                    <span class="dash-donut-legend__lbl">
                                        <i class="dash-legend__dot" style="background:#f97316;"></i>In Progress
                                    </span>
                                    <span class="dash-donut-legend__val">{{ number_format($enquiries['progress']) }} ({{ $progressPct }}%)</span>
                                </li>
                                <li>
                                    <span class="dash-donut-legend__lbl">
                                        <i class="dash-legend__dot" style="background:#8b5cf6;"></i>Completed
                                    </span>
                                    <span class="dash-donut-legend__val">{{ number_format($enquiries['completed']) }} ({{ $completedPct }}%)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ BOTTOM ROW: RECENT ENQUIRIES + 4 PASTEL QUICK ACTIONS ══ --}}
        <div class="row g-3">
            <div class="col-xl-7">
                <div class="dash-box h-100">
                    <div class="dash-box__head">
                        <div class="dash-box__title-wrap">
                            <div class="dash-box__icon">
                                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div>
                                <h3 class="dash-box__title">Recent Enquiries</h3>
                            </div>
                        </div>
                        <a href="{{ route('enquiries.index') }}" class="dash-box__link">View All &rarr;</a>
                    </div>
                    <div class="at-table-wrap flex-grow-1">
                        <table class="at-table">
                            <thead>
                                <tr>
                                    <th style="width: 46px;">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-end" style="width: 70px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentEnquiries->take(5) as $idx => $enq)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-semibold">{{ $enq->name }}</td>
                                        <td class="text-muted">{{ $enq->email }}</td>
                                        <td class="text-muted">{{ $enq->created_at ? $enq->created_at->format('d M Y') : '—' }}</td>
                                        <td>
                                            @if ($enq->status === 'completed')
                                                <span class="at-status" style="background:#DCFCE7; color:#166534;">Completed</span>
                                            @elseif ($enq->status === 'in-progress')
                                                <span class="at-status" style="background:#E6F0FF; color:#2563EB;">In Progress</span>
                                            @else
                                                <span class="at-status" style="background:#FFEDD5; color:#C2410C;">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('enquiries.index') }}" class="at-icon-btn at-icon-btn--view" title="View Enquiry">
                                                <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="at-empty">No enquiries yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="dash-box h-100">
                    <div class="dash-box__head">
                        <div class="dash-box__title-wrap">
                            <div class="dash-box__icon dash-box__icon--amber">
                                <svg viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            </div>
                            <div>
                                <h3 class="dash-box__title">Quick Actions</h3>
                                <p class="dash-box__sub">Common CMS shortcuts</p>
                            </div>
                        </div>
                    </div>
                    <div class="dash-box__body d-flex flex-column justify-content-center">
                        <div class="dash-qa-pastel">
                            <a href="{{ route('pages.create') }}" class="dash-qa-card dash-qa-card--blue">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                                <span>Add<br>Page</span>
                            </a>
                            <a href="{{ route('templates.index') }}" class="dash-qa-card dash-qa-card--purple">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                                <span>Manage<br>Templates</span>
                            </a>
                            <a href="{{ route('section-templates.index') }}" class="dash-qa-card dash-qa-card--orange">
                                <svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                <span>Manage<br>Sections</span>
                            </a>
                            <a href="{{ route('enquiries.index') }}" class="dash-qa-card dash-qa-card--pink">
                                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                                <span>View<br>Enquiries</span>
                            </a>
                        </div>
                    </div>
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
        if (typeof Chart === 'undefined') return;

        var lineEl = document.getElementById('enquiryChart');
        if (lineEl) {
            var ctx = lineEl.getContext('2d');
            var grad = ctx.createLinearGradient(0, 0, 0, 250);
            grad.addColorStop(0, 'rgba(37, 99, 235, 0.22)');
            grad.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

            new Chart(lineEl, {
                type: 'line',
                data: {
                    labels: @json($chart['labels']),
                    datasets: [{
                        label: 'Enquiries',
                        data: @json($chart['data']),
                        borderColor: '#60A5FA',
                        backgroundColor: grad,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#3B82F6',
                        pointBorderWidth: 2,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#f97316',
                        pointHoverBorderColor: '#ffffff'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 10, color: '#64748b' } },
                        y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b' }, grid: { color: 'rgba(37,99,235,0.06)' } }
                    }
                }
            });
        }

        var donutEl = document.getElementById('statusDonutChart');
        if (donutEl) {
            var pendingVal = {{ (int) $enquiries['pending'] }};
            var progressVal = {{ (int) $enquiries['progress'] }};
            var completedVal = {{ (int) $enquiries['completed'] }};
            var hasData = (pendingVal + progressVal + completedVal) > 0;

            new Chart(donutEl, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed'],
                    datasets: [{
                        data: hasData ? [pendingVal, progressVal, completedVal] : [1, 0, 0],
                        backgroundColor: hasData ? ['#2563eb', '#f97316', '#8b5cf6'] : ['#eff6ff', '#eff6ff', '#eff6ff'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: hasData }
                    }
                }
            });
        }
    })();
</script>
@endpush
