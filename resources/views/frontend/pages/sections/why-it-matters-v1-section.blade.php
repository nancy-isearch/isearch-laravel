{{-- Why It Matters - heading + CTA with 2x2 cards (v1). Converted from why-it-matters-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* Section Shell & Offset */
      .why-matters-section {
        position: relative;
        scroll-margin-top: 80px;
      }

      /* 2-Column Split Grid Layout */
      .vp-layout {
        display: grid;
        grid-template-columns: 40% 1fr;
        gap: clamp(32px, 3.5vw, 50px);
        align-items: center;
      }

      /* Left Column: Heading & Narrative */
      .vp-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
      }

      /* Right Column: 2x2 Bento Matrix */
      .vp-cards-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: clamp(16px, 1.8vw, 22px);
      }

      /* Base Bento Card */
      .vp-card {
        border-radius: var(--radius-2xl);
        padding: clamp(24px, 2.2vw, 32px) clamp(20px, 2vw, 28px);
        display: flex;
        flex-direction: column;
        transition: var(--transition-smooth);
        height: 100%;
        touch-action: manipulation;
      }

      .vp-card:hover {
        transform: translateY(-5px);
      }

      /* Card Icon Squircle */
      .vp-icon-circle {
        --icon-size: 48px;
        width: var(--icon-size);
        height: var(--icon-size);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        flex-shrink: 0;
        transition: var(--transition-smooth);
      }

      .vp-card:hover .vp-icon-circle {
        transform: scale(1.08);
      }

      .vp-icon-circle svg {
        --icon-size: 22px;
        width: var(--icon-size);
        height: var(--icon-size);
      }

      .vp-card h3 {
        font-family: var(--font-headings);
        font-size: var(--font-size-card-title);
        font-weight: 600;
        margin-bottom: 8px;
        line-height: 1.2;
        letter-spacing: -0.01em;
      }

      .vp-card p {
        font-family: var(--font-body);
        font-size: var(--font-size-body-sm);
        line-height: 1.4;
        margin-bottom: 0;
      }

      /* Card 1: Featured Blue Card */
      .vp-card-featured {
        background: var(--color-primary);
        color: #ffffff;
        box-shadow: 0 10px 30px rgba(7, 79, 174, 0.22);
      }

      .vp-card-featured:hover {
        box-shadow: 0 18px 40px rgba(7, 79, 174, 0.32);
      }

      .vp-card-featured .vp-icon-circle {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
      }

      .vp-card-featured h3 {
        color: #ffffff;
      }

      .vp-card-featured p {
        color: rgba(255, 255, 255, 0.88);
      }

      /* Cards 2, 3, 4: Light Surface Cards */
      .vp-card-light {
        background: var(--bg-secondary);
        border: 1px solid var(--border-light);
        color: var(--text-main);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
      }

      .vp-card-light:hover {
        background: #ffffff;
        box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.09);
        border-color: #cbd5e1;
      }

      .vp-card-light .vp-icon-circle {
        background: var(--color-primary);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(7, 79, 174, 0.2);
      }

      .vp-card-light h3 {
        color: var(--text-dark);
      }

      .vp-card-light p {
        color: var(--text-muted);
      }

      /* Responsive Breakpoints */
      @media (max-width: 1199px) {
        .vp-layout {
          gap: 36px;
        }
        .vp-card {
          padding: 26px 22px;
        }
      }

      @media (max-width: 991px) {
        .vp-layout {
          grid-template-columns: 1fr;
          gap: 40px;
        }
        .vp-left {
          max-width: 700px;
        }
      }

      @media (max-width: 576px) {
        .vp-cards-grid {
          grid-template-columns: 1fr;
          gap: 16px;
        }
        .vp-card {
          min-height: auto;
          padding: 24px 20px;
        }
      }

      /* Accessibility: Reduced Motion */
      @media (prefers-reduced-motion: reduce) {
        .vp-cta-btn,
        .vp-cta-btn svg,
        .vp-card,
        .vp-icon-circle {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'wim1-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $cards = collect(!empty($content['cards']) ? $content['cards'] : [
            ['title' => 'Industry-Based Audience Research', 'description' => 'Conduct thorough research to understand customer behaviour, market trends, competitors, and buying journeys.', 'icon' => 'user-group-stroke-rounded'],
            ['title' => 'Search &amp; AI Visibility', 'description' => 'Pay close attention to SEO, AEO, GEO, and LLM optimisation to boost visibility and citations in AI platforms.', 'icon' => 'global-search-stroke-rounded'],
            ['title' => 'Content Optimisation', 'description' => 'More than targeting keywords, we capture intent and address customers\' queries through easy-to-understand language.', 'icon' => 'file-01-stroke-rounded'],
            ['title' => 'Authority &amp; Trust Building', 'description' => 'Strengthen authority through expert content, credible references, and brand signals with search engines and customers.', 'icon' => 'shield-01-stroke-rounded'],
        ])
        ->filter(fn ($card) => filled(trim(strip_tags($card['title'] ?? ''))))
        ->values();

    // Which card gets the blue "featured" style (1-based, default the first)
    $featured = max(1, (int) $get('featured_card', 1));

    $btnText = $get('btn_text', 'Get Started');
    $btnLink = trim(strip_tags($content['btn_link'] ?? ''));
@endphp

<section id="{{ strip_tags($get('section_id', 'why-matters')) }}" class="section-clean section-clean--white why-matters-section" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="vp-layout">
            <div class="vp-left">
                <div class="badge badge-primary">{!! $get('badge', 'Why It Matters') !!}</div>
                <h2 id="{{ $uid }}-title" class="section-title">
                    {!! $get('heading', 'How We Build Industry-Specific <span class="ac">Digital Strategies</span>') !!}
                </h2>
                <p class="section-desc">
                    {!! $get('description', 'At iSearchSolution, we focus on each segment of digital marketing, whether it is content optimization or EEAT signals, to show measurable results.') !!}
                </p>
                @if(filled(trim(strip_tags($btnText))))
                    @if($btnLink !== '')
                        <a href="{{ $btnLink }}" class="btn btn-primary">
                            <span>{!! $btnText !!}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                            </svg>
                        </a>
                    @else
                        {{-- No link: opens the site-wide enquiry popup --}}
                        <button type="button" class="btn btn-primary openPopupBtn">
                            <span>{!! $btnText !!}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                            </svg>
                        </button>
                    @endif
                @endif
            </div>

            <ul class="vp-cards-grid list-unstyled mb-0" role="list">
                @foreach($cards as $index => $card)
                <li role="listitem">
                    <article class="vp-card {{ $index + 1 === $featured ? 'vp-card-featured' : 'vp-card-light' }}" itemscope itemtype="https://schema.org/Service">
                        <div class="vp-icon-circle" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <use href="{{ $iconSprite }}#{{ icon_id($card['icon'] ?? '') }}"></use>
                            </svg>
                        </div>
                        <h3 itemprop="name">{!! $card['title'] !!}</h3>
                        @if(filled($card['description'] ?? null))
                            <p itemprop="description">{!! $card['description'] !!}</p>
                        @endif
                    </article>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
