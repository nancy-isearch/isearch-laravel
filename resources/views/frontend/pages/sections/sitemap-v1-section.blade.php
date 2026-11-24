{{-- Sitemap directory (v1): hero, quick-jump category tabs and categorized link blocks. Converted from isearch-components others/sitemap-v1.html; content comes from the page builder ($content), falling back to config/sitemap_page.php. --}}
<style>
      /* --- Page Canvas & Background --- */
      .sitemap-page-wrapper {
        background-color: #ffffff;
        position: relative;
        overflow: hidden;
      }

      /* --- High-End Hero Section --- */
      .sitemap-hero {
        position: relative;
        padding: 72px 0 54px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid var(--border-light);
        text-align: center;
        overflow: hidden;
      }

      /* Atmospheric ambient tech glow */
      .sitemap-hero::before {
        content: "";
        position: absolute;
        top: -120px;
        left: 50%;
        transform: translateX(-50%);
        width: 850px;
        height: 480px;
        background: radial-gradient(50% 50% at 50% 50%, rgba(7, 79, 174, 0.08) 0%, rgba(2, 132, 199, 0.03) 60%, transparent 100%);
        pointer-events: none;
        z-index: 0;
      }

      .sitemap-hero-container {
        position: relative;
        z-index: 1;
        max-width: 920px;
        margin: 0 auto;
      }

      .sitemap-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
      }

      .sitemap-hero-title {
        font-size: clamp(2.15rem, 4.2vw, 3.25rem);
        font-weight: 600;
        color: var(--color-secondary);
        letter-spacing: -0.025em;
        line-height: 1.15;
        margin: 0 0 16px 0;
      }

      .sitemap-hero-desc {
        font-size: 1.05rem;
        line-height: 1.6;
        color: var(--text-muted);
        max-width: 720px;
        margin: 0 auto 32px auto;
        font-weight: 400;
      }

      /* Smooth scroll for category navigation (only on pages with the sitemap) */
      html:has(.sitemap-section) {
        scroll-behavior: smooth;
      }

      /* Sitemap Category Quick-Jump Navigation Tabs */
      .sitemap-nav-tabs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 10px;
        max-width: 980px;
        margin: 0 auto;
        padding: 4px 0;
      }

      .sitemap-nav-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #ffffff;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-full);
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--color-secondary);
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(11, 36, 71, 0.04);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        touch-action: manipulation;
        user-select: none;
      }

      .sitemap-nav-tab:hover {
        background: #ffffff;
        color: var(--color-primary);
        border-color: var(--color-primary);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(7, 79, 174, 0.12);
      }

      .sitemap-nav-tab:active,
      .sitemap-nav-tab.is-active {
        background: var(--color-primary);
        color: #ffffff;
        border-color: var(--color-primary);
        box-shadow: 0 4px 14px rgba(7, 79, 174, 0.25);
      }

      .sitemap-nav-tab:focus-visible {
        outline: 2px solid var(--color-primary);
        outline-offset: 2px;
      }

      /* --- Sitemap Main Content Body --- */
      .sitemap-body-content {
        padding: 56px 0 96px 0;
      }

      /* --- Category Block --- */
      .sitemap-block {
        scroll-margin-top: 96px;
        margin-bottom: 56px;
        padding-bottom: 48px;
        border-bottom: 1px solid rgba(226, 232, 240, 0.65);
        transition: opacity 0.25s ease;
      }

      .sitemap-block:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
      }

      /* Category Header with Vertical Accent Bar + Icon Badge */
      .sitemap-block-header {
        margin-bottom: 24px;
        position: relative;
        padding-left: 16px;
      }

      /* Clean Amazon-style vertical accent indicator bar */
      .sitemap-block-header::before {
        content: "";
        position: absolute;
        left: 0;
        top: 2px;
        bottom: 2px;
        width: 4px;
        background: linear-gradient(180deg, var(--color-primary) 0%, var(--color-accent) 100%);
        border-radius: 4px;
      }

      .sitemap-block-title-wrap {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
      }

      .sitemap-icon-badge {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(7, 79, 174, 0.08) 0%, rgba(2, 132, 199, 0.08) 100%);
        border: 1px solid rgba(7, 79, 174, 0.12);
        color: var(--color-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(7, 79, 174, 0.04);
      }

      .sitemap-block-title {
        font-size: 1.28rem;
        font-weight: 600;
        color: var(--color-secondary);
        margin: 0;
        letter-spacing: -0.015em;
        line-height: 1.3;
      }

      /* --- 3-Column Horizontal Layout --- */
      .sitemap-links-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        column-gap: 24px;
        row-gap: 14px;
      }

      .sitemap-grid-item {
        min-width: 0;
      }

      /* Refined Link Card (Rich, Interactive & Clean) */
      .sitemap-link-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 8px;
        border: 1px solid transparent;
        color: var(--text-dark);
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        touch-action: manipulation;
        position: relative;
      }

      .sitemap-link-card:hover {
        background-color: #f8fafc;
        border-color: rgba(7, 79, 174, 0.18);
        box-shadow: 0 2px 8px rgba(7, 79, 174, 0.04);
        transform: translateX(3px);
        color: var(--color-primary);
      }

      .sitemap-link-arrow {
        color: var(--text-muted);
        opacity: 0.55;
        flex-shrink: 0;
        transition: transform 0.2s ease, opacity 0.2s ease, color 0.2s ease;
      }

      .sitemap-link-card:hover .sitemap-link-arrow {
        color: var(--color-primary);
        opacity: 1;
        transform: translateX(2px);
      }

      .sitemap-link-title {
        font-size: 0.90625rem;
        font-weight: 400;
        line-height: 1.45;
        flex-grow: 1;
        word-break: break-word;
      }

      .sitemap-link-card:hover .sitemap-link-title {
        font-weight: 600;
      }

      /* Mini Highlight Tag */
      .sitemap-item-tag {
        font-size: 0.6875rem;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: var(--radius-full);
        background: rgba(7, 79, 174, 0.07);
        color: var(--color-primary);
        border: 1px solid rgba(7, 79, 174, 0.12);
        white-space: nowrap;
        flex-shrink: 0;
      }

      @media (max-width: 860px) {
        .sitemap-nav-tabs {
          gap: 8px;
        }
        .sitemap-nav-tab {
          padding: 7px 13px;
          font-size: 0.82rem;
        }
        .sitemap-links-grid {
          grid-template-columns: repeat(2, 1fr);
          column-gap: 16px;
          row-gap: 12px;
        }
        .sitemap-hero {
          padding: 52px 0 40px 0;
        }
        .sitemap-block {
          margin-bottom: 44px;
          padding-bottom: 36px;
        }
      }

      @media (max-width: 540px) {
        .sitemap-hero {
          padding: 40px 0 32px 0;
        }
        .sitemap-links-grid {
          grid-template-columns: 1fr;
          row-gap: 10px;
        }
        .sitemap-block-header {
          padding-left: 12px;
        }
        .sitemap-block-title {
          font-size: 1.15rem;
        }
      }

      /* Reduced Motion (scoped to this section) */
      @media (prefers-reduced-motion: reduce) {
        html:has(.sitemap-section) {
          scroll-behavior: auto;
        }
        .sitemap-section *,
        .sitemap-section *::before,
        .sitemap-section *::after {
          animation-duration: 0.01ms !important;
          transition-duration: 0.01ms !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('sitemap_page');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'sitemap-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // One link per line: "Title | /url" or "Title | /url | Tag"
    $parseLinks = fn ($text) => collect(preg_split('/\r\n|\r|\n/', (string) $text))
        ->map(function ($line) {
            $parts = array_map('trim', explode('|', $line));

            return ['title' => $parts[0] ?? '', 'url' => $parts[1] ?? '', 'tag' => $parts[2] ?? ''];
        })
        ->filter(fn ($link) => $link['title'] !== '')
        ->values();

    $categories = collect(!empty($content['categories']) ? $content['categories'] : $defaults['categories'])
        ->filter(fn ($category) => filled(trim(strip_tags($category['title'] ?? ''))))
        ->map(function ($category, $index) use ($parseLinks) {
            $id = \Illuminate\Support\Str::slug(strip_tags($category['section_id'] ?? '')) ?: 'sitemap-category-' . ($index + 1);

            return [
                'id'    => $id,
                'tab'   => filled($category['tab_label'] ?? null) ? $category['tab_label'] : $category['title'],
                'title' => $category['title'],
                'icon'  => $category['icon'] ?? '',
                'links' => $parseLinks($category['links'] ?? ''),
            ];
        })
        ->values();
@endphp

<section class="sitemap-section" id="sitemap-directory-v1" aria-labelledby="{{ $uid }}-title">

    <header class="sitemap-hero" aria-labelledby="{{ $uid }}-title">
        <div class="container sitemap-hero-container">

            @if(filled(strip_tags($get('badge'))))
            <div class="sitemap-hero-badge">
                <span class="badge badge-primary">{!! $get('badge') !!}</span>
            </div>
            @endif

            <h1 id="{{ $uid }}-title" class="sitemap-hero-title">
                {!! $get('heading') !!}
            </h1>

            @if(filled(strip_tags($get('description'))))
            <p class="sitemap-hero-desc">
                {!! $get('description') !!}
            </p>
            @endif

            {{-- Category Quick-Jump Navigation Tabs --}}
            <nav class="sitemap-nav-tabs" aria-label="Sitemap Category Navigation">
                @foreach($categories as $category)
                    <a href="#{{ $category['id'] }}" class="sitemap-nav-tab">{!! $category['tab'] !!}</a>
                @endforeach
            </nav>

        </div>
    </header>

    <div class="sitemap-page-wrapper">
        <div class="container sitemap-body-content">
            <div>
                @foreach($categories as $category)
                <section class="sitemap-block" id="{{ $category['id'] }}" aria-labelledby="heading-{{ $category['id'] }}">
                    <div class="sitemap-block-header">
                        <div class="sitemap-block-title-wrap">
                            <div class="sitemap-icon-badge" aria-hidden="true">
                                <svg class="icon-svg" width="20" height="20">
                                    <use href="{{ $iconSprite }}#{{ icon_id($category['icon'], 'globe-02-stroke-rounded') }}"></use>
                                </svg>
                            </div>
                            <h2 id="heading-{{ $category['id'] }}" class="sitemap-block-title">{!! $category['title'] !!}</h2>
                        </div>
                    </div>
                    <div class="sitemap-links-grid">
                        @foreach($category['links'] as $link)
                        <div class="sitemap-grid-item">
                            <a href="{{ $link['url'] ?: '#' }}" class="sitemap-link-card">
                                <svg class="icon-svg sitemap-link-arrow" width="14" height="14" aria-hidden="true">
                                    <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                                </svg>
                                <span class="sitemap-link-title">{!! $link['title'] !!}</span>
                                @if($link['tag'] !== '')
                                    <span class="sitemap-item-tag">{!! $link['tag'] !!}</span>
                                @endif
                            </a>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endforeach
            </div>
        </div>
    </div>

</section>

{{-- Category tabs: active state on scroll --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.sitemap-nav-tab');
        const blocks = document.querySelectorAll('.sitemap-block');

        if (!tabs.length || !blocks.length) return;

        // Set first tab as initially active if at top of page
        if (window.scrollY < 200 && tabs[0]) {
            tabs[0].classList.add('is-active');
        }

        // Highlight tab as corresponding section enters viewport
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const id = entry.target.id;
                        tabs.forEach((tab) => {
                            tab.classList.toggle('is-active', tab.getAttribute('href') === '#' + id);
                        });
                    }
                });
            },
            { root: null, rootMargin: '-15% 0px -70% 0px', threshold: 0 }
        );

        blocks.forEach((block) => observer.observe(block));

        // Immediate active class update on tab click
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => t.classList.remove('is-active'));
                tab.classList.add('is-active');
            });
        });
    });
</script>
