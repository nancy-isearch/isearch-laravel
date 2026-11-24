{{-- Why It Matters (v3) - heading, 2x2 stat points and a button left, illustration right. Converted from isearch-components services/why-it-matters-v3.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Why SEO / Value Proposition Split (v3) - Scoped Component Styles
         ========================================================================== */
      .why-seo-section .why-seo-points-grid {
        margin-bottom: clamp(28px, 3.5vw, 40px);
      }

      .why-seo-section .seo-point {
        display: flex;
        gap: 16px;
        align-items: flex-start;
        height: 100%;
        touch-action: manipulation;
      }

      .why-seo-section .seo-icon {
        width: 42px;
        height: 42px;
        border-radius: var(--radius-full);
        background: #eef3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        color: var(--color-primary);
        transition: var(--transition-smooth);
      }

      .why-seo-section .seo-point:hover .seo-icon {
        background: var(--color-primary);
        color: #ffffff;
        transform: scale(1.08);
      }

      .why-seo-section .seo-icon svg {
        width: 20px;
        height: 20px;
        stroke: currentColor;
        stroke-width: 1.75;
      }

      .why-seo-section .seo-point-content {
        flex: 1;
      }

      .why-seo-section .seo-point-content .card-title {
        font-family: var(--font-headings);
        font-size: 0.95rem;
        line-height: 1.35;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 6px;
        letter-spacing: -0.01em;
      }

      .why-seo-section .seo-point-content .card-desc {
        font-family: var(--font-body);
        font-size: 0.875rem;
        line-height: 1.5;
        color: var(--text-muted);
        font-weight: 400;
        margin-bottom: 0;
      }

      .why-seo-section .why-seo-media {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 620px;
        margin-inline: auto;
      }

      .why-seo-section .why-seo-img {
        max-width: 100%;
        height: auto;
        aspect-ratio: 741 / 444;
        display: block;
        margin-inline: auto;
        transition: var(--transition-smooth);
        will-change: transform;
      }

      @media (max-width: 991.98px) {
        .why-seo-section {
          text-align: left;
        }
        .why-seo-section .why-seo-media-col,
        .why-seo-section .why-seo-media {
          display: none !important;
        }
      }

      @media (max-width: 575.98px) {
        .why-seo-section .seo-point {
          gap: 14px;
        }
        .why-seo-section .seo-icon {
          width: 38px;
          height: 38px;
        }
        .why-seo-section .seo-icon svg {
          width: 18px;
          height: 18px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .why-seo-section .seo-icon,
        .why-seo-section .why-seo-img,
        .why-seo-section .btn {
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
    $uid = 'whyseo-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $items = collect(!empty($content['items']) ? $content['items'] : [
            ['icon' => 'search-01-stroke-rounded', 'title' => '8.5 billion searches are conducted on Google every day.', 'description' => 'Google still acts as a primary starting point for every answer.'],
            ['icon' => 'analytics-up-stroke-rounded', 'title' => '81% of consumers perform online searches before ordering.', 'description' => 'Sales of your business are directly connected to your online presence.'],
            ['icon' => 'star-stroke-rounded', 'title' => '60% of Google searches end without a click.', 'description' => 'Turning search visibility into clicks requires a strategic SEO approach.'],
            ['icon' => 'target-02-stroke-rounded', 'title' => 'SEO delivers 748% ROI for B2B companies.', 'description' => 'Long-term visibility is used to generate qualified leads over time.'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['title'] ?? ''))))
        ->values();

    $image = section_image($content['image'] ?? '', 'assets/frontend/images/sections/why-it-matters-v3/why-seo.webp');
    $imageAlt = $get('image_alt', 'Why SEO is the Smartest Choice for Business Illustration');

    // Empty link: the original link. "#": the button opens the site's enquiry popup.
    $btnText = $get('btn_text', 'Get Free SEO Audit');
    $btnLink = trim(strip_tags((string) $get('btn_link', '#audit-form')));
    $btnPopup = $btnLink === '#';
@endphp

<section class="section-clean why-seo-section" id="{{ strip_tags($get('section_id', 'why-seo-choice')) }}" aria-labelledby="{{ $uid }}-heading" itemscope itemtype="https://schema.org/Service">
    <meta itemprop="serviceType" content="{{ trim(strip_tags($get('service_type', 'Search Engine Optimization (SEO)'))) }}" />
    <meta itemprop="provider" content="iSearch Solution" />

    <div class="container-fluid">
        <div class="row align-items-center">
            <!-- Left Column: Heading, Description, Points Grid & CTA -->
            <div class="col-lg-6">
                <div class="clean-section-head mb-4 pb-1">
                    <h2 id="{{ $uid }}-heading" class="section-title" itemprop="name">
                        {!! $get('heading', 'Why SEO is the <span class="ac">Smartest Choice for Business</span> in 2026?') !!}
                    </h2>
                    @php $description = $get('description', 'We help businesses create digital experiences that align with real user intent and build credibility.'); @endphp
                    @if(trim(strip_tags($description)) !== '-')
                    <p class="section-desc" itemprop="description">{!! $description !!}</p>
                    @endif
                </div>

                @if($items->isNotEmpty())
                <!-- 2x2 Feature/Stat Points Grid -->
                <div class="row g-4 why-seo-points-grid" role="list">
                    @foreach($items as $item)
                    <div class="col-sm-6" role="listitem">
                        <article class="seo-point">
                            <span class="seo-icon" aria-hidden="true">
                                <svg class="icon-svg" width="20" height="20" aria-hidden="true">
                                    <use href="{{ $iconSprite }}#{{ icon_id($item['icon'] ?? '', 'check-round-stroke-rounded') }}"></use>
                                </svg>
                            </span>
                            <div class="seo-point-content">
                                <h3 class="card-title">{!! $item['title'] !!}</h3>
                                @if(filled(strip_tags($item['description'] ?? '')))
                                <p class="card-desc">{!! $item['description'] !!}</p>
                                @endif
                            </div>
                        </article>
                    </div>
                    @endforeach
                </div>
                @endif

                @if(filled(strip_tags($btnText)) && trim(strip_tags($btnText)) !== '-')
                <!-- Primary Action Button -->
                <div class="why-seo-cta">
                    <a href="{{ $btnPopup ? '#' : $btnLink }}" @if($btnPopup) role="button" @endif class="btn btn-primary {{ $btnPopup ? 'openPopupBtn' : '' }}">
                        <span>{!! $btnText !!}</span>
                    </a>
                </div>
                @endif
            </div>

            <!-- Right Column: Illustration (hidden on mobile & tablet) -->
            @if($image !== '')
            <div class="col-lg-6 text-center d-none d-lg-block why-seo-media-col">
                <div class="why-seo-media">
                    <img src="{{ $image }}" alt="{{ strip_tags($imageAlt) }}" class="img-fluid why-seo-img" width="741" height="444" loading="lazy" decoding="async" />
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
