{{-- Why Choose Us - sticky image + feature list (v2). Converted from why-choose-us-v2.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .wu-section {
        overflow: visible;
        position: relative;
      }

      .wu-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(24px, 4vw, 56px);
        align-items: stretch;
        position: relative;
      }

      /* Left Column Container (Stretches full height of right content) */
      .wu-media-col {
        position: relative;
        height: 100%;
      }

      /* Sticky Media Element locked on scroll */
      .wu-media {
        position: -webkit-sticky;
        position: sticky;
        top: clamp(20px, 4vw, 40px);
        width: 100%;
        touch-action: manipulation;
        z-index: 5;
      }

      .wu-media figure {
        margin: 0;
        position: relative;
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(11, 36, 71, 0.08);
        background: var(--bg-surface);
        content-visibility: auto;
        contain-intrinsic-size: 800px 480px;
      }

      .wu-media img {
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 12;
        object-fit: cover;
        display: block;
        transition: var(--img-hover-transition);
        will-change: transform;
      }

      .wu-media:hover img {
        transform: scale(var(--img-hover-scale, 1.08));
      }

      /* Floating Metric Badge */
      .wu-badge-float {
        position: absolute;
        bottom: clamp(14px, 3vw, 24px);
        left: clamp(14px, 3vw, 24px);
        background: var(--color-primary);
        color: var(--color-white);
        padding: clamp(12px, 2vw, 18px) clamp(16px, 3vw, 28px);
        border-radius: var(--radius-lg);
        z-index: 2;
        animation: wuFloatAnim 3.5s ease-in-out infinite;
        box-shadow: 0 10px 24px rgba(7, 79, 174, 0.35);
        pointer-events: none;
      }

      @keyframes wuFloatAnim {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
      }

      .wu-badge-float span {
        font-family: var(--font-headings);
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 800;
        display: block;
        line-height: 1;
      }

      .wu-badge-float p {
        font-family: var(--font-body);
        font-size: clamp(11px, 1.2vw, 13px);
        opacity: 0.95;
        margin-bottom: 0;
        font-weight: 500;
        color: var(--color-white);
      }

      /* Feature Content Column */
      .wu-content-col {
        display: flex;
        flex-direction: column;
      }

      .wu-item {
        display: flex;
        gap: var(--space-4, 16px);
        padding: clamp(16px, 2vw, 22px) 0;
        border-bottom: 1px solid var(--border-light);
        transition: var(--transition-smooth);
        align-items: flex-start;
      }

      .wu-item:first-child {
        padding-top: 0;
      }
      .wu-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
      }

      .wu-item:hover {
        padding-left: 8px;
      }

      .wu-icon-box {
        --size: 38px;
        width: var(--size);
        height: var(--size);
        border-radius: 50%;
        background: var(--color-primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--color-primary);
        transition: var(--transition-smooth);
        margin-top: 2px;
      }

      .wu-icon-box svg {
        width: 22px;
        height: 22px;
        stroke: currentColor;
        transition: var(--transition-smooth);
      }

      .wu-item:hover .wu-icon-box {
        background: var(--color-primary);
        color: var(--color-white);
        transform: scale(1.08);
      }

      .wu-item .card-title {
        font-size: clamp(1rem, 1.2vw, 1.125rem);
        margin-bottom: 6px;
        color: var(--text-main);
      }

      .wu-item .card-desc {
        font-size: var(--font-size-body);
        line-height: 1.6;
        margin-bottom: 0;
        color: var(--text-muted);
      }

      @media (max-width: 991px) {
        .wu-grid {
          grid-template-columns: 1fr;
          gap: var(--space-8);
        }

        .wu-media-col {
          height: auto;
        }

        .wu-media {
          position: static !important;
          top: auto !important;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .wu-badge-float,
        .wu-item,
        .wu-media img,
        .wu-icon-box {
          animation: none !important;
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'wu2-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    $image = $imageUrl($get('image', 'assets/frontend/images/link-building-experts-team-strategy.webp'));
    $imageAlt = strip_tags($get('image_alt', 'Dedicated SEO and backlink strategy team delivering high-quality link building services'));
    $statNumber = $get('stat_number', '15+');
    $statLabel = $get('stat_label', 'Years of Excellence');

    $features = collect(!empty($content['features']) ? $content['features'] : [
            ['title' => 'Quality Over Quantity', 'description' => 'We focus on earning relevant, high-value backlinks from trusted'],
            ['title' => 'Data-Driven Campaigns', 'description' => 'We utilize competitor backlink gap analysis, anchor text velocity'],
            ['title' => 'Transparent Real-Time Reporting', 'description' => 'Live dashboards, verified target URLs, transparent domain'],
            ['title' => 'Dedicated Link Building Strategists', 'description' => 'Direct access to specialized outreach professionals who'],
            ['title' => '100% White-Hat Editorial Safety', 'description' => 'Zero private blog networks (PBNs), zero automated link spam, and'],
        ])
        ->filter(fn ($feature) => filled(trim(strip_tags($feature['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean wu-section" id="{{ strip_tags($get('section_id', 'why-choose-us')) }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="wu-grid">
            <div class="wu-media-col">
                <div class="wu-media">
                    <figure>
                        <img src="{{ $image }}" alt="{{ $imageAlt }}" width="800" height="480" loading="lazy" decoding="async" />
                        @if(filled(trim(strip_tags($statNumber))))
                            <div class="wu-badge-float" role="status" aria-label="{{ strip_tags($statNumber) }} {{ strip_tags($statLabel) }}">
                                <span>{!! $statNumber !!}</span>
                                <p>{!! $statLabel !!}</p>
                            </div>
                        @endif
                    </figure>
                </div>
            </div>

            <div class="wu-content-col">
                <div class="clean-section-head">
                    <div class="badge badge-primary">{!! $get('badge', 'Why Choose Us?') !!}</div>
                    <h2 id="{{ $uid }}-title" class="section-title">
                        {!! $get('heading', 'Why 800+ Brands Choose <span class="ac">Our Link Building Services</span>') !!}
                    </h2>
                    <p class="section-desc text-start ms-0 mb-0">
                        {!! $get('description', 'Many link building agencies focus purely on link quantity. We focus on real business impact, search engine trust.') !!}
                    </p>
                </div>

                <ul class="wu-list list-unstyled p-0" role="list">
                    @foreach($features as $feature)
                        <li class="wu-item" role="listitem">
                            <div class="wu-icon-box" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <use href="{{ $iconSprite }}#{{ icon_id($feature['icon'] ?? '', 'tick-01-stroke-rounded') }}"></use>
                                </svg>
                            </div>
                            <div>
                                <h3 class="card-title">{!! $feature['title'] !!}</h3>
                                @if(filled($feature['description'] ?? null))
                                    <p class="card-desc">{!! $feature['description'] !!}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
