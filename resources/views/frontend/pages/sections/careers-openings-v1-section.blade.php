{{-- Careers job board (v1): department filter tabs, sticky image sidebar and job cards. Converted from isearch-components common/careers-openings-v1.html; content comes from the page builder ($content), falling back to config/careers_page.php. Tabs and their counts are built from the jobs' departments. --}}
<style>
      .job-board-section {
        position: relative;
        overflow: visible;
        background: radial-gradient(
          ellipse at 50% 12%,
          rgba(232, 242, 255, 0.7) 0%,
          rgba(243, 247, 255, 0.5) 30%,
          var(--bg-secondary, #f8fafc) 65%,
          #ffffff 100%
        );
      }

      .job-board-section .openings-filter-bar {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 40px;
      }

      .job-board-section .department-filter-tabs {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 4px;
      }

      .job-board-section .filter-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.3);
        color: var(--text-body, #334155);
        padding: 8px 18px;
        font-family: var(--font-headings);
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: var(--radius-full);
        cursor: pointer;
        transition: var(--transition-smooth);
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        touch-action: manipulation;
      }

      .job-board-section .filter-tab-btn .tab-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: var(--radius-full);
        background: #f1f5f9;
        color: var(--text-muted, #64748b);
        transition: var(--transition-smooth);
        line-height: 1;
      }

      .job-board-section .filter-tab-btn:hover {
        background: #f8fafc;
        color: var(--color-primary);
        border-color: rgba(7, 79, 174, 0.35);
      }

      .job-board-section .filter-tab-btn:hover .tab-count {
        background: #e2e8f0;
        color: var(--color-primary);
      }

      .job-board-section .filter-tab-btn.active {
        background: #eef6ff;
        color: var(--color-primary) !important;
        border-color: #bfdbfe;
        box-shadow: 0 2px 10px rgba(7, 79, 174, 0.12);
      }

      .job-board-section .filter-tab-btn.active .tab-count {
        background: #dbeafe;
        color: var(--color-primary);
      }

      .job-board-section .filter-tab-btn:focus-visible {
        outline: 2px solid var(--color-primary);
        outline-offset: 2px;
      }

      /* Two-Column Split Layout */
      .job-board-section .openings-jobs-layout {
        display: grid;
        grid-template-columns: minmax(380px, 440px) minmax(0, 1fr);
        gap: clamp(32px, 5vw, 64px);
        align-items: start;
      }

      /* Left Sticky Sidebar */
      .job-board-section .openings-jobs-sidebar {
        position: -webkit-sticky;
        position: sticky;
        top: var(--header-height, 90px);
        align-self: start;
        z-index: 5;
      }

      .job-board-section .openings-sidebar-sticky {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: flex-end;
        padding: 24px 10px 0;
        min-height: 480px;
      }

      .job-board-section .sidebar-dots-svg {
        position: absolute;
        inset: -20px -30px -10px -30px;
        width: calc(100% + 60px);
        height: calc(100% + 40px);
        pointer-events: none;
        z-index: 1;
        overflow: visible;
      }

      .job-board-section .rotating-dotted-group {
        transform-origin: 250px 250px;
        animation: jobBoardRotateHalo 28s linear infinite;
      }

      @keyframes jobBoardRotateHalo {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }

      .job-board-section .sidebar-image-wrap {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: center;
        width: 100%;
      }

      .job-board-section .sidebar-specialist-img {
        width: 100%;
        max-width: 440px;
        aspect-ratio: 440 / 500;
        height: auto;
        display: block;
        filter: drop-shadow(0 15px 30px rgba(15, 23, 42, 0.1));
        transition: transform 0.35s ease;
      }

      .job-board-section .sidebar-specialist-img:hover {
        transform: translateY(-4px) scale(1.01);
      }

      /* Floating Hiring Pill */
      .job-board-section .sidebar-float-pill {
        position: absolute;
        z-index: 4;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.1);
        backdrop-filter: blur(8px);
        padding: 8px 16px;
        border-radius: var(--radius-full);
        font-family: var(--font-headings);
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--text-dark, #0f172a);
        white-space: nowrap;
        pointer-events: none;
        top: 10%;
        left: 0;
        animation: jobBoardFloatPill 5.5s ease-in-out infinite;
      }

      .job-board-section .pill-dot {
        width: 8px;
        height: 8px;
        background: var(--color-emerald, #059669);
        border-radius: 50%;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
        animation: jobBoardBeaconPulse 2s infinite;
      }

      @keyframes jobBoardBeaconPulse {
        0%, 100% { box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25); }
        50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
      }

      @keyframes jobBoardFloatPill {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
      }

      /* Right Column: Job Cards List */
      .job-board-section .jobs-list-container {
        display: flex;
        flex-direction: column;
        gap: 0;
      }

      .job-board-section .job-card {
        border-bottom: 1px solid rgba(226, 232, 240, 0.9);
        padding: 24px 0 26px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        transition: var(--transition-smooth);
        position: relative;
        touch-action: manipulation;
      }

      .job-board-section .job-card:first-child {
        padding-top: 16px;
      }

      .job-board-section .job-card:last-child {
        padding-bottom: 16px;
        border-bottom: none;
      }

      .job-board-section .job-main-info {
        flex: 1;
        min-width: 0;
      }

      .job-board-section .job-card .job-title {
        font-size: clamp(1.15rem, 1.4vw, 1.25rem);
        font-weight: 600;
        color: var(--text-dark, #0f172a);
        margin-bottom: 8px;
        line-height: 1.35;
        letter-spacing: -0.015em;
        transition: color 0.2s ease;
      }

      .job-board-section .job-card .job-title a {
        color: inherit;
        text-decoration: none;
      }

      .job-board-section .job-card:hover .job-title {
        color: var(--color-primary);
      }

      .job-board-section .job-card .job-desc {
        font-size: 0.92rem;
        color: var(--text-muted, #64748b);
        line-height: 1.6;
        margin-bottom: 12px;
      }

      .job-board-section .job-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0;
      }

      .job-board-section .meta-item-divider {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        font-weight: 400;
        color: var(--text-muted, #64748b);
        padding-right: 16px;
        border-right: 1px solid #cbd5e1;
        margin-right: 16px;
        line-height: 1.4;
      }

      .job-board-section .meta-item-divider:last-child {
        border-right: none;
        padding-right: 0;
        margin-right: 0;
      }

      .job-board-section .meta-item-divider .meta-icon {
        color: var(--color-primary);
        width: 15px;
        height: 15px;
        flex-shrink: 0;
      }

      .job-board-section .job-action-box {
        flex-shrink: 0;
      }

      .job-board-section .job-apply-btn {
        padding: 8px 12px 8px 20px !important;
        gap: 10px;
        font-size: 0.875rem !important;
        touch-action: manipulation;
      }

      .job-board-section .btn-arrow-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        transition: transform 0.22s ease, background-color 0.22s ease;
        flex-shrink: 0;
      }

      .job-board-section .job-card:hover .btn-arrow-circle {
        transform: translateX(3px);
        background: rgba(255, 255, 255, 0.32);
      }

      /* Empty State */
      .job-board-section .jobs-empty-state {
        display: none;
        text-align: center;
        padding: 56px 20px;
        background: #ffffff;
        border: 1px dashed rgba(15, 23, 42, 0.18);
        border-radius: var(--radius-lg);
        margin-top: 10px;
      }

      .job-board-section .jobs-empty-state .empty-icon {
        color: var(--text-muted, #64748b);
        margin-bottom: 16px;
      }

      .job-board-section .jobs-empty-state h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-dark, #0f172a);
        margin-bottom: 8px;
      }

      .job-board-section .jobs-empty-state p {
        color: var(--text-muted, #64748b);
        font-size: 0.92rem;
        max-width: 440px;
        margin: 0 auto 20px;
      }

      @media (max-width: 1024px) {
        .job-board-section .openings-jobs-layout {
          grid-template-columns: 1fr;
          gap: 36px;
        }

        .job-board-section .openings-jobs-sidebar {
          position: static;
          display: flex;
          justify-content: center;
        }

        .job-board-section .openings-sidebar-sticky {
          max-width: 420px;
          min-height: auto;
          padding-top: 10px;
        }

        .job-board-section .sidebar-specialist-img {
          max-width: 380px;
        }
      }

      @media (max-width: 991px) {
        /* Horizontal scroll-snap filter tabs (no wrap) */
        .job-board-section .openings-filter-bar {
          margin-bottom: 28px;
          width: 100%;
          display: flex;
          justify-content: flex-start;
          overflow-x: auto;
          overflow-y: hidden;
          -webkit-overflow-scrolling: touch;
          scroll-snap-type: x mandatory;
          scroll-padding-inline: 16px;
          scrollbar-width: none;
          -ms-overflow-style: none;
          padding: 6px 16px;
        }

        .job-board-section .openings-filter-bar::-webkit-scrollbar {
          display: none;
        }

        .job-board-section .department-filter-tabs {
          display: flex;
          flex-wrap: nowrap !important;
          justify-content: flex-start !important;
          width: max-content;
          gap: 10px;
          padding: 4px 0;
        }

        .job-board-section .filter-tab-btn {
          scroll-snap-align: start;
          flex-shrink: 0;
          white-space: nowrap;
        }
      }

      @media (max-width: 768px) {
        .job-board-section .job-card {
          flex-direction: column;
          align-items: flex-start;
          gap: 18px;
          padding: 22px 0;
        }

        .job-board-section .job-action-box {
          width: 100%;
        }

        .job-board-section .job-action-box .job-apply-btn {
          width: 100%;
          justify-content: center;
        }
      }

      @media (max-width: 576px) {
        .job-board-section .openings-filter-bar {
          margin-bottom: 22px;
          padding-inline: 12px;
          scroll-padding-inline: 12px;
        }

        .job-board-section .department-filter-tabs {
          gap: 8px;
        }

        .job-board-section .filter-tab-btn {
          padding: 7px 14px;
          font-size: 0.8125rem;
        }

        .job-board-section .sidebar-specialist-img {
          max-width: 290px;
        }

        .job-board-section .sidebar-float-pill {
          padding: 6px 12px;
          font-size: 0.75rem;
        }

        .job-board-section .meta-item-divider {
          padding-right: 10px;
          margin-right: 10px;
          font-size: 0.8rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .job-board-section .rotating-dotted-group,
        .job-board-section .sidebar-float-pill,
        .job-board-section .pill-dot {
          animation: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('careers_page.careers-openings-v1-section');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'openings-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $plain = fn ($html) => trim(html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5));

    $jobs = collect(!empty($content['jobs']) ? $content['jobs'] : $defaults['jobs'])
        ->filter(fn ($job) => $plain($job['title'] ?? '') !== '')
        ->map(function ($job) use ($plain) {
            $department = $plain($job['department'] ?? '') !== '' ? $job['department'] : 'Other';
            $link = trim(strip_tags((string) ($job['link'] ?? '')));

            return $job + [
                'dept_label' => $department,
                'dept_key'   => \Illuminate\Support\Str::slug($plain($department)) ?: 'other',
                'url'        => $link,
                'popup'      => $link === '' || $link === '#',
            ];
        })
        ->values();

    // One tab per department, in order of first appearance, with its job count
    $departments = $jobs->groupBy('dept_key')->map(fn ($group) => ['label' => $group->first()['dept_label'], 'count' => $group->count()]);

    $pillText = str_replace('{count}', $jobs->count(), $get('pill_text'));
    $applyText = $get('apply_text');
@endphp

<section class="section-clean job-board-section" id="{{ strip_tags($content['section_id'] ?? '') ?: 'openings' }}" data-job-board aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            @if(filled(strip_tags($get('badge'))))
            <span class="badge badge-primary">{!! $get('badge') !!}</span>
            @endif
            <h2 id="{{ $uid }}-title" class="section-title">{!! $get('heading') !!}</h2>
            @if(filled(strip_tags($get('description'))))
            <p class="section-desc">{!! $get('description') !!}</p>
            @endif
        </div>

        @if($departments->count() > 1)
        <div class="openings-filter-bar">
            <div class="department-filter-tabs" role="tablist" aria-label="Filter roles by department">
                <button class="filter-tab-btn active" data-filter="all" type="button" role="tab" aria-selected="true">
                    {!! $get('all_tab_text') !!} <span class="tab-count">{{ $jobs->count() }}</span>
                </button>
                @foreach($departments as $key => $department)
                <button class="filter-tab-btn" data-filter="{{ $key }}" type="button" role="tab" aria-selected="false">
                    {!! $department['label'] !!} <span class="tab-count">{{ $department['count'] }}</span>
                </button>
                @endforeach
            </div>
        </div>
        @endif

        <div class="openings-jobs-layout">
            <aside class="openings-jobs-sidebar" aria-label="Hiring highlights">
                <div class="openings-sidebar-sticky">
                    <svg class="sidebar-dots-svg" viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <g class="rotating-dotted-group">
                            <circle cx="250" cy="250" r="205" stroke="#cbd5e1" stroke-width="1.8" stroke-dasharray="6 8" stroke-linecap="round" />
                            <circle cx="250" cy="45" r="4.5" fill="#074fae" />
                            <circle cx="250" cy="455" r="4.5" fill="#0284c7" />
                        </g>
                    </svg>

                    <div class="sidebar-image-wrap">
                        <img
                            src="{{ section_image($content['image'] ?? '', $defaults['image']) }}"
                            alt="{{ $plain($get('heading')) }}"
                            class="sidebar-specialist-img"
                            width="440"
                            height="500"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>

                    @if(filled(strip_tags($pillText)))
                    <div class="sidebar-float-pill float-pill-top">
                        <span class="pill-dot" aria-hidden="true"></span>
                        <span>{!! $pillText !!}</span>
                    </div>
                    @endif
                </div>
            </aside>

            <div class="jobs-list-container" data-jobs-container role="region" aria-label="Available positions">
                @foreach($jobs as $job)
                <article class="job-card" data-department="{{ $job['dept_key'] }}" itemscope itemtype="https://schema.org/JobPosting">
                    <meta itemprop="hiringOrganization" content="iSearch Solution Pvt. Ltd." />
                    <div class="job-main-info">
                        <h3 class="card-title job-title" itemprop="title">
                            @if($job['popup'])
                                {!! $job['title'] !!}
                            @else
                                <a href="{{ $job['url'] }}" itemprop="url">{!! $job['title'] !!}</a>
                            @endif
                        </h3>
                        @if(filled(strip_tags($job['description'] ?? '')))
                        <p class="card-desc job-desc" itemprop="description">{!! $job['description'] !!}</p>
                        @endif
                        <div class="job-meta-row job-meta-pills">
                            @if(filled(strip_tags($job['experience'] ?? '')))
                            <span class="meta-item-divider">
                                <svg class="meta-icon" width="15" height="15" aria-hidden="true"><use href="{{ $iconSprite }}#briefcase-02-stroke-rounded"></use></svg>
                                <span itemprop="experienceRequirements">{!! $job['experience'] !!}</span>
                            </span>
                            @endif
                            @if(filled(strip_tags($job['job_type'] ?? '')))
                            <span class="meta-item-divider">
                                <svg class="meta-icon" width="15" height="15" aria-hidden="true"><use href="{{ $iconSprite }}#clock-01-stroke-rounded"></use></svg>
                                <span itemprop="employmentType">{!! $job['job_type'] !!}</span>
                            </span>
                            @endif
                            @if(filled(strip_tags($job['location'] ?? '')))
                            <span class="meta-item-divider" itemprop="jobLocation" itemscope itemtype="https://schema.org/Place">
                                <svg class="meta-icon" width="15" height="15" aria-hidden="true"><use href="{{ $iconSprite }}#location-01-stroke-rounded"></use></svg>
                                <span itemprop="address">{!! $job['location'] !!}</span>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="job-action-box">
                        <a href="{{ $job['popup'] ? '#' : $job['url'] }}" class="btn btn-primary btn-sm job-apply-btn {{ $job['popup'] ? 'openPopupBtn' : '' }}" aria-label="{{ strip_tags($applyText) }}: {{ $plain($job['title']) }}">
                            <span>{!! $applyText !!}</span>
                            <span class="btn-arrow-circle" aria-hidden="true">
                                <svg class="icon-svg" width="14" height="14" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                            </span>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        <div class="jobs-empty-state" data-jobs-empty role="status" @if($jobs->isEmpty()) style="display: block;" @endif>
            <svg class="empty-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <h3>{!! $get('empty_title') !!}</h3>
            <p>{!! $get('empty_text') !!}</p>
            @if($jobs->isEmpty())
                <button type="button" class="btn btn-primary btn-sm openPopupBtn">Send Your Resume</button>
            @else
                <button type="button" class="btn btn-primary btn-sm" data-jobs-reset>View All Open Roles</button>
            @endif
        </div>
    </div>
</section>

{{-- Department filter (every job board on the page works on its own) --}}
<script>
    (function () {
        function initJobBoards() {
            document.querySelectorAll('[data-job-board]:not([data-job-board-ready])').forEach(function (section) {
                section.setAttribute('data-job-board-ready', '');

                var tabs = section.querySelectorAll('.filter-tab-btn');
                var cards = section.querySelectorAll('.job-card');
                var emptyState = section.querySelector('[data-jobs-empty]');
                var container = section.querySelector('[data-jobs-container]');
                var resetBtn = section.querySelector('[data-jobs-reset]');

                function filterRoles(dept) {
                    var visible = 0;
                    cards.forEach(function (card) {
                        var show = dept === 'all' || card.getAttribute('data-department') === dept;
                        card.style.display = show ? 'flex' : 'none';
                        if (show) visible++;
                    });
                    if (emptyState && container) {
                        emptyState.style.display = visible === 0 ? 'block' : 'none';
                        container.style.display = visible === 0 ? 'none' : 'flex';
                    }
                }

                tabs.forEach(function (tab) {
                    tab.addEventListener('click', function () {
                        tabs.forEach(function (t) {
                            t.classList.remove('active');
                            t.setAttribute('aria-selected', 'false');
                        });
                        this.classList.add('active');
                        this.setAttribute('aria-selected', 'true');
                        filterRoles(this.getAttribute('data-filter') || 'all');

                        // Center the active tab in the scrolling tab bar on smaller screens
                        if (window.innerWidth <= 991 && typeof this.scrollIntoView === 'function') {
                            this.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                        }
                    });
                });

                if (resetBtn) {
                    resetBtn.addEventListener('click', function () {
                        var allTab = section.querySelector('.filter-tab-btn[data-filter="all"]');
                        if (allTab) {
                            allTab.click();
                        } else {
                            filterRoles('all');
                        }
                    });
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initJobBoards);
        } else {
            initJobBoards();
        }
    })();
</script>
