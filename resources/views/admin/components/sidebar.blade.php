@php
    $navGroups = [
        [
            'title' => 'Overview',
            'items' => [
                [
                    'label'  => 'Dashboard',
                    'href'   => url('/admin/dashboard'),
                    'active' => request()->is('admin/dashboard'),
                    'icon'   => 'dashboard',
                ],
            ],
        ],
        [
            'title' => 'CMS & Content',
            'items' => [
                [
                    'label'  => 'Pages',
                    'href'   => url('/admin/pages'),
                    'active' => request()->is('admin/pages*'),
                    'icon'   => 'pages',
                ],
                [
                    'label'  => 'Templates',
                    'href'   => url('/admin/templates'),
                    'active' => request()->is('admin/templates*'),
                    'icon'   => 'templates',
                ],
                [
                    'label'  => 'Sections',
                    'href'   => route('section-templates.index'),
                    'active' => request()->is('admin/section-templates*'),
                    'icon'   => 'sections',
                ],
                [
                    'label'  => 'Section Categories',
                    'href'   => route('section-categories.index'),
                    'active' => request()->is('admin/section-categories*'),
                    'icon'   => 'categories',
                ],
                [
                    'label'  => 'Header & Footer',
                    'href'   => route('site-layout.edit'),
                    'active' => request()->is('admin/site-layout*'),
                    'icon'   => 'layout',
                ],
            ],
        ],
        [
            'title' => 'Engagement',
            'items' => [
                [
                    'label'  => 'Testimonials',
                    'href'   => route('testimonials.index'),
                    'active' => request()->is('admin/testimonials*'),
                    'icon'   => 'testimonials',
                ],
                [
                    'label'  => 'Clients',
                    'href'   => route('clients.index'),
                    'active' => request()->is('admin/clients*'),
                    'icon'   => 'clients',
                ],
                [
                    'label'  => 'Enquiries',
                    'href'   => route('enquiries.index'),
                    'active' => request()->is('admin/enquiries*'),
                    'icon'   => 'enquiries',
                ],
            ],
        ],
    ];
@endphp

<aside class="sidebar-nav-wrapper" aria-label="Admin Navigation">
    <div class="navbar-logo">
        <a href="{{ url('/admin/dashboard') }}" class="brand-link" title="iSearch Solution Admin">
            <img src="{{ asset('assets/frontend/svg/isearch-solution-logo.svg') }}"
                 alt="iSearch Solution"
                 class="brand-logo-full" />
            <span class="brand-logo-mini" aria-hidden="true">iS</span>
        </a>

        <button type="button" id="sidebar-close" class="sidebar-close-btn" aria-label="Close navigation">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="sidebar-nav">
        @foreach ($navGroups as $group)
            <div class="nav-group">
                <div class="nav-group-title">{{ $group['title'] }}</div>
                <ul class="nav-list">
                    @foreach ($group['items'] as $item)
                        <li class="nav-item {{ $item['active'] ? 'active' : '' }}">
                            <a href="{{ $item['href'] }}"
                               class="{{ $item['active'] ? 'active' : '' }}"
                               title="{{ $item['label'] }}">
                                <span class="icon" aria-hidden="true">
                                    @switch($item['icon'])
                                        @case('dashboard')
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                                            @break
                                        @case('pages')
                                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                            @break
                                        @case('templates')
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                                            @break
                                        @case('sections')
                                            <svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                            @break
                                        @case('categories')
                                            <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                            @break
                                        @case('layout')
                                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 8h18M3 16h18"/></svg>
                                            @break
                                        @case('testimonials')
                                            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                            @break
                                        @case('clients')
                                            <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                            @break
                                        @case('enquiries')
                                            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                            @break
                                    @endswitch
                                </span>
                                <span class="text">{{ $item['label'] }}</span>
                                @if ($item['active'])
                                    <span class="nav-active-dot" aria-hidden="true"></span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-workspace-card">
            <div class="sidebar-workspace-info">
                <span class="sidebar-workspace-pulse" aria-hidden="true"></span>
                <div>
                    <div class="sidebar-workspace-label">iSearch CMS</div>
                    <div class="sidebar-workspace-sub">Live Workspace</div>
                </div>
            </div>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="sidebar-visit-btn" title="View Live Website">
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>
        </div>
    </div>
</aside>
<div class="overlay"></div>
