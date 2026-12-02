@php
    $routeTitleMap = [
        'admin/dashboard'          => 'Dashboard',
        'admin/pages*'             => 'Pages',
        'admin/templates*'         => 'Templates',
        'admin/section-templates*' => 'Sections',
        'admin/section-categories*'=> 'Section Categories',
        'admin/site-layout*'       => 'Header & Footer',
        'admin/testimonials*'      => 'Testimonials',
        'admin/clients*'           => 'Clients',
        'admin/enquiries*'         => 'Enquiries',
    ];

    $autoTitle = 'Admin Panel';
    foreach ($routeTitleMap as $pattern => $label) {
        if (request()->is($pattern)) {
            $autoTitle = $label;
            break;
        }
    }

    $quickJumpLinks = [
        ['label' => 'Dashboard', 'group' => 'Overview', 'url' => url('/admin/dashboard')],
        ['label' => 'Pages', 'group' => 'CMS', 'url' => route('pages.index')],
        ['label' => 'Templates', 'group' => 'CMS', 'url' => route('templates.index')],
        ['label' => 'Sections', 'group' => 'CMS', 'url' => route('section-templates.index')],
        ['label' => 'Section Categories', 'group' => 'CMS', 'url' => route('section-categories.index')],
        ['label' => 'Header & Footer', 'group' => 'CMS', 'url' => route('site-layout.edit')],
        ['label' => 'Testimonials', 'group' => 'Engagement', 'url' => route('testimonials.index')],
        ['label' => 'Clients', 'group' => 'Engagement', 'url' => route('clients.index')],
        ['label' => 'Enquiries', 'group' => 'Engagement', 'url' => route('enquiries.index')],
    ];

    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name ?? 'A')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="header admin-topbar">
    <div class="container-fluid">
        <div class="admin-topbar__inner">
            {{-- Left: Sidebar Toggle & Breadcrumb Title --}}
            <div class="admin-topbar__left">
                <button type="button"
                        id="menu-toggle"
                        class="topbar-toggle-btn"
                        aria-label="Toggle navigation sidebar"
                        aria-expanded="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <line x1="9" y1="3" x2="9" y2="21" />
                    </svg>
                </button>

                <div class="topbar-page-meta">
                    <h1 class="topbar-page-title">@yield('page-title', $autoTitle)</h1>
                    <div class="topbar-breadcrumb">
                        <a href="{{ url('/admin/dashboard') }}">Admin</a>
                        <span aria-hidden="true">/</span>
                        <span>@yield('page-title', $autoTitle)</span>
                    </div>
                </div>
            </div>

            {{-- Center: Quick Jump Command Bar (Ctrl + K) --}}
            <div class="topbar-quick-jump" data-quick-jump>
                <button type="button" class="topbar-quick-jump__trigger" data-quick-jump-trigger>
                    <span class="topbar-quick-jump__left">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <span>Quick jump to module...</span>
                    </span>
                    <kbd class="topbar-quick-jump__kbd">Ctrl K</kbd>
                </button>

                <div class="topbar-quick-jump__dropdown" data-quick-jump-dropdown>
                    <input type="text"
                           class="topbar-quick-jump__input"
                           placeholder="Type module name..."
                           data-quick-jump-input>
                    <ul class="topbar-quick-jump__list">
                        @foreach ($quickJumpLinks as $qLink)
                            <li class="topbar-quick-jump__item" data-quick-jump-item>
                                <a href="{{ $qLink['url'] }}">
                                    <span>{{ $qLink['label'] }}</span>
                                    <small>{{ $qLink['group'] }}</small>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Right: Visit Site & Profile --}}
            <div class="admin-topbar__right">
                @yield('topbar-actions')

                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="topbar-action-link" title="Open Website">
                    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="2" y1="12" x2="22" y2="12" />
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                    </svg>
                    <span>Visit Site</span>
                </a>

                <div class="profile-box">
                    <button class="dropdown-toggle profile-trigger"
                            type="button"
                            id="profile"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <div class="profile-avatar-wrap">
                            <div class="profile-avatar">
                                <img src="{{ asset('assets/admin/images/profile/profile-image.png') }}"
                                     alt="{{ $user->name }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                                <span style="display:none; width:100%; height:100%; align-items:center; justify-content:center;">{{ $initials }}</span>
                            </div>
                            <span class="profile-status-dot" title="Online"></span>
                        </div>
                        <div class="profile-meta">
                            <span class="profile-name">{{ $user->name }}</span>
                            <span class="profile-role">Administrator</span>
                        </div>
                        <svg class="profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu" aria-labelledby="profile">
                        <li>
                            <div class="profile-dropdown-header">
                                <div class="profile-avatar">
                                    <img src="{{ asset('assets/admin/images/profile/profile-image.png') }}"
                                         alt="{{ $user->name }}"
                                         onerror="this.style.display='none';" />
                                </div>
                                <div>
                                    <h6>{{ $user->name }}</h6>
                                    <small>{{ $user->email }}</small>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a class="profile-dropdown-item" href="{{ url('/admin/dashboard') }}">
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                    <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                    <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                    <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a class="profile-dropdown-item profile-dropdown-item--danger"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                <span>Sign Out</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
