{{-- Expertise Across Sectors - image + tags industry cards (v1). Converted from expertise-sectors-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* 2-Column Responsive Grid */
      .types-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-auto-rows: 1fr;
        gap: clamp(16px, 2.2vw, 28px);
      }

      /* Industry Sector Card */
      .tcard {
        background: var(--bg-primary);
        border-radius: var(--radius-2xl);
        border: 1.5px solid var(--border-light);
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.2, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.2, 0, 0.2, 1), border-color 0.3s ease;
        display: grid;
        grid-template-columns: 36% 1fr;
        color: inherit;
        box-shadow: 0 4px 20px rgba(13, 17, 23, 0.04);
        height: 100%;
        touch-action: manipulation;
      }

      .tcard:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px -12px rgba(13, 17, 23, 0.12);
        border-color: #cbd5e1;
      }

      .tcard:focus-within {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
      }

      /* Image Frame Container */
      .timg {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background-color: #f1f4f9;
      }

      .timg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.5s ease;
        display: block;
      }

      .tcard:hover .timg img {
        transform: scale(1.06);
      }

      /* Content Body Container */
      .tbody {
        padding: clamp(16px, 1.8vw, 22px);
        display: flex;
        flex-direction: column;
        height: 100%;
      }

      .tbody h3 {
        font-family: var(--font-headings);
        font-size: var(--font-size-card-title);
        font-weight: 600;
        color: var(--text-main, #0b2447);
        margin-bottom: 10px;
        line-height: 1.3;
        letter-spacing: -0.01em;
      }

      .tbody p {
        font-family: var(--font-body);
        font-size: 0.84rem;
        font-weight: 400;
        color: var(--text-muted);
        line-height: 1.45;
        margin-bottom: 14px;
        min-height: 36px;
      }

      /* Specialization Pills Strip */
      .ttags {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 12px;
      }

      .tt {
        font-family: var(--font-body);
        font-size: 0.625rem;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: var(--radius-full);
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        white-space: nowrap;
        line-height: 1.2;
      }

      /* Footer Link Button */
      .mlink {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: var(--font-body);
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid #e5e8ef;
        transition: gap 0.25s ease, color 0.2s ease;
      }

      .mlink svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        transition: transform 0.25s ease;
      }

      .mlink:hover {
        gap: 10px;
      }

      .mlink:hover svg {
        transform: translate(2px, -2px);
      }

      /* ============ INDUSTRY-SPECIFIC THEME ACCENT COLORS ============ */
      .tcard-healthcare .mlink {
        color: var(--color-teal, #0891b2);
      }

      .tcard-realestate .mlink {
        color: var(--color-amber, #d97706);
      }

      .tcard-ecommerce .mlink {
        color: var(--color-rose, #e11d48);
      }

      .tcard-saas .mlink {
        color: var(--color-indigo, #4f46e5);
      }

      .tcard-finance .mlink {
        color: var(--color-cyan, #0284c7);
      }

      .tcard-education .mlink {
        color: var(--color-emerald, #059669);
      }

      /* Responsive Breakpoints */
      @media (max-width: 1199px) {
        .tcard {
          grid-template-columns: 39% 1fr;
        }
      }

      @media (max-width: 991px) {
        .types-grid {
          grid-template-columns: 1fr;
          gap: 20px;
        }
        .tcard {
          grid-template-columns: 36% 1fr;
        }
      }

      @media (max-width: 576px) {
        .tcard {
          grid-template-columns: 1fr;
        }
        .timg {
          height: 190px;
          min-height: 190px;
        }
        .tbody p {
          min-height: auto;
        }
      }

      /* Accessibility: Reduced Motion */
      @media (prefers-reduced-motion: reduce) {
        .tcard,
        .timg img,
        .mlink,
        .mlink svg {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'types-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $lines = fn ($text) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)), fn ($l) => $l !== ''));
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    // Accent colour of the "Explore Solutions" link (.tcard-<theme>); cards without one cycle through the list
    $themes = ['ecommerce', 'healthcare', 'saas', 'finance', 'education', 'realestate'];
    $linkText = $get('link_text', 'Explore Solutions');

    $sectors = collect(!empty($content['sectors']) ? $content['sectors'] : [
            ['title' => 'eCommerce &amp; Retail', 'description' => 'Provide complete assistance for online stores to improve product visibility, attract potential shoppers, and appear in AI-powered search results.', 'image' => 'assets/frontend/images/card-img/e-commerce-card-img.webp', 'tags' => "eCommerce SEO\nPerformance Marketing\nSocial Media Marketing", 'link' => '#', 'theme' => 'ecommerce'],
            ['title' => 'Healthcare &amp; Medical', 'description' => 'Help the healthcare industry strengthen its online presence with trustworthy, data-driven content so patients can find relevant healthcare services and information.', 'image' => 'assets/frontend/images/card-img/healthcare-card-img.webp', 'tags' => "Local SEO\nMedical Content Marketing\nAI SEO", 'link' => '#', 'theme' => 'healthcare'],
            ['title' => 'SaaS &amp; Technology', 'description' => 'Plan and execute digital strategies that help technology industries get discovered, even in AI searches, when users research tools, solutions, and alternatives.', 'image' => 'assets/frontend/images/card-img/saas-card-img-98333.webp', 'tags' => "SaaS SEO\nContent Marketing\nB2B Lead Generation", 'link' => '#', 'theme' => 'saas'],
            ['title' => 'Finance &amp; FinTech', 'description' => 'By developing authoritative content and clear answers, we build strong digital trust signals and improve online visibility for financial products and services.', 'image' => 'assets/frontend/images/card-img/finance-fintech-card-img-61228.webp', 'tags' => "FinTech SEO\nContent Optimisation\nLead Generation", 'link' => '#', 'theme' => 'finance'],
            ['title' => 'Education &amp; EdTech', 'description' => 'Experienced in developing digital strategies for EdTech companies to help students find the right courses, programs, and learning solutions.', 'image' => 'assets/frontend/images/card-img/education-card-img.webp', 'tags' => "Education SEO\nLLM SEO\nLead Generation", 'link' => '#', 'theme' => 'education'],
            ['title' => 'Real Estate', 'description' => 'Improve visibility for property developers, brokers, and real estate platforms across location-based searches, property queries, and AI search experiences.', 'image' => 'assets/frontend/images/card-img/real-estate-card-img.webp', 'tags' => "Performance Marketing\nReal Estate SEO\nWebsite Content Optimization", 'link' => '#', 'theme' => 'realestate'],
        ])
        ->filter(fn ($sector) => filled(trim(strip_tags($sector['title'] ?? ''))))
        ->values();
@endphp

<section id="{{ strip_tags($get('section_id', 'types')) }}" class="section-clean section-clean--surface" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $get('badge', 'Expertise Across Sectors') !!}</div>
            <h2 id="{{ $uid }}-title" class="section-title">{!! $get('heading', 'Industries We Help Grow <span class="ac">in the AI Era</span>') !!}</h2>
            <p class="section-desc mx-auto">{!! $get('description', 'From eCommerce and SaaS to healthcare and Real Estate, we build data-driven strategies that scale digital growth across every industry we serve.') !!}</p>
        </div>

        <ul class="types-grid list-unstyled mb-0" role="list">
            @foreach($sectors as $index => $sector)
            @php
                $theme = strtolower(trim(strip_tags($sector['theme'] ?? '')));
                $theme = in_array($theme, $themes, true) ? $theme : $themes[$index % count($themes)];
                $title = html_entity_decode(strip_tags($sector['title']));
                $image = filled($sector['image'] ?? null) ? $imageUrl($sector['image']) : null;
                $link = trim(strip_tags($sector['link'] ?? ''));
            @endphp
            <li role="listitem">
                <article class="tcard tcard-{{ $theme }} position-relative" itemscope itemtype="https://schema.org/Service">
                    @if($image)
                        <div class="timg" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                            <img src="{{ $image }}" alt="{{ $title }}" width="1000" height="1000" loading="lazy" decoding="async" />
                            <meta itemprop="url" content="{{ $image }}" />
                        </div>
                    @endif
                    <div class="tbody">
                        <h3 itemprop="name">{!! $sector['title'] !!}</h3>
                        @if(filled($sector['description'] ?? null))
                            <p itemprop="description">{!! $sector['description'] !!}</p>
                        @endif
                        @if($tags = $lines($sector['tags'] ?? ''))
                            <div class="ttags" aria-label="Key Specializations">
                                @foreach($tags as $tag)
                                    <span class="tt">{!! $tag !!}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($link !== '')
                            <a href="{{ $link }}" class="mlink stretched-link" itemprop="url">
                                <span>{!! $linkText !!}</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                                </svg>
                            </a>
                        @endif
                    </div>
                </article>
            </li>
            @endforeach
        </ul>
    </div>
</section>
