{{-- Services Card Grid (v1). Converted from link-building-services-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .svc-section {
        --svc-accent: #00c9a7;
        --svc-shadow-hover: 0 12px 28px rgba(7, 79, 174, 0.14);
        /* padding-block: var(--section-padding-block); */
        /* position: relative; */
        /* overflow: hidden; */
      }

      .svc-card {
        background: var(--color-white);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-2xl);
        padding: clamp(20px, 3vw, 28px);
        transition: var(--transition-smooth);
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        touch-action: manipulation;
        transform: translateY(0);
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        will-change: transform, box-shadow, border-color;
      }

      .svc-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--color-primary), var(--svc-accent));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
      }

      .svc-card:hover::after,
      .svc-card:focus-within::after {
        transform: scaleX(1);
      }

      .svc-card:hover,
      .svc-card:focus-within {
        border-color: rgba(7, 79, 174, 0.3);
        box-shadow: var(--svc-shadow-hover);
        transform: translateY(-6px);
      }

      .svc-card:focus-within {
        outline: 2px solid var(--color-primary);
        outline-offset: 3px;
      }

      .svc-ico {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 14px;
        background: var(--color-primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        transition: var(--transition-smooth);
        will-change: transform, background-color;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
      }

      .svc-ico > svg.icon--cc {
        --cc-icon-size: 28px;
        width: 28px;
        height: 28px;
        color: var(--color-primary);
        transition: var(--transition-smooth);
      }

      .svc-card:hover .svc-ico,
      .svc-card:focus-within .svc-ico {
        background: var(--color-primary);
        transform: rotate(-6deg) scale(1.05);
      }

      .svc-card:hover .svc-ico > svg.icon--cc,
      .svc-card:focus-within .svc-ico > svg.icon--cc {
        color: var(--color-white);
      }

      .svc-card .svc-title {
        font-family: var(--font-headings);
        font-size: clamp(1.1rem, 1.2vw + 0.5rem, 1.25rem);
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
        line-height: 1.35;
      }

      .svc-card .svc-text {
        font-family: var(--font-body);
        font-size: clamp(0.875rem, 0.5vw + 0.75rem, 0.95rem);
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 0;
        flex-grow: 1;
      }

      /* Ambient Geometric Circles */
      .svc-decor-circle {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        pointer-events: none;
      }

      .svc-decor-1 {
        right: -160px;
        width: 560px;
        height: 560px;
        border: 60px solid rgba(36, 85, 232, 0.08);
      }

      .svc-decor-2 {
        right: -230px;
        width: 760px;
        height: 760px;
        border: 50px solid rgba(14, 165, 233, 0.06);
      }

      @media (max-width: 991px) {
        .svc-decor-circle {
          display: none;
        }
      }

      @media (max-width: 576px) {
        .clean-section-head {
          text-align: start;
        }

        .svc-card {
          padding: 20px;
        }

        .svc-ico {
          width: 48px;
          height: 48px;
          min-width: 48px;
          margin-bottom: 14px;
        }

        .svc-ico > svg.icon--cc {
          --cc-icon-size: 24px;
          width: 24px;
          height: 24px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .svc-card,
        .svc-card::after,
        .svc-ico,
        .svc-ico > svg.icon--cc {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'lbs-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $services = collect(!empty($content['services']) ? $content['services'] : [
            ['title' => 'White Hat Link Building', 'description' => 'Our SEO Backlink experts help you build authority naturally with ethical link-building strategies that follow search engine guidelines.', 'icon' => 'shield-01-stroke-rounded'],
            ['title' => 'Guest Post Link Building', 'description' => 'Get high-quality backlinks from a guest post with useful content on industry-related sites to improve SEO performance.', 'icon' => 'content-writing-stroke-rounded'],
            ['title' => 'Digital PR Link Building', 'description' => 'Secure editorial backlinks from trusted publications through newsworthy campaigns and expert outreach.', 'icon' => 'megaphone-01-stroke-rounded'],
            ['title' => 'Niche Edit Link Building', 'description' => 'Using our link building services, you can strengthen rankings with relevant backlinks placed naturally within existing authoritative content.', 'icon' => 'pencil-edit-02-stroke-rounded'],
            ['title' => 'Resource Link Building', 'description' => 'Build authority with quality backlinks using our high-quality link building solutions and get your valuable resources featured on industry pages.', 'icon' => 'folder-01-stroke-rounded'],
            ['title' => 'Broken Link Building', 'description' => 'Our link building specialists replace outdated or broken links on authoritative websites with relevant content to earn natural backlinks.', 'icon' => 'link-01-stroke-rounded'],
        ])
        ->filter(fn ($service) => filled(trim(strip_tags($service['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean svc-section" id="{{ strip_tags($get('section_id', 'link-building-services')) }}" aria-labelledby="{{ $uid }}-title">
    <div class="svc-decor-circle svc-decor-1" aria-hidden="true"></div>
    <div class="svc-decor-circle svc-decor-2" aria-hidden="true"></div>
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $get('badge', 'Our Link Building Services') !!}</div>
            <h2 id="{{ $uid }}-title" class="section-title">{!! $get('heading', 'Build Website Authority <span class="ac">with Our Link Building Services</span>') !!}</h2>
            <p class="section-desc">
                {!! $get('description', 'Quality backlinks help search engines trust your website. As a leading link-building agency in India, our proven outreach and link-building strategy improves your online presence with high-quality backlinks.') !!}
            </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-lg-4" role="list">
            @foreach($services as $index => $service)
            <div class="col" role="listitem">
                <article class="svc-card" aria-labelledby="{{ $uid }}-card-{{ $index + 1 }}" itemscope itemtype="https://schema.org/Service">
                    <meta itemprop="serviceType" content="{{ strip_tags($service['title']) }}" />
                    <meta itemprop="provider" content="iSearch Solution" />
                    <div class="svc-ico" aria-hidden="true">
                        <svg class="icon--cc" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <use href="{{ $iconSprite }}#{{ icon_id($service['icon'] ?? '') }}"></use>
                        </svg>
                    </div>
                    <h3 id="{{ $uid }}-card-{{ $index + 1 }}" class="svc-title line-clamp-1" itemprop="name">{!! $service['title'] !!}</h3>
                    @if(filled($service['description'] ?? null))
                        <p class="svc-text line-clamp-2" itemprop="description">{!! $service['description'] !!}</p>
                    @endif
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
