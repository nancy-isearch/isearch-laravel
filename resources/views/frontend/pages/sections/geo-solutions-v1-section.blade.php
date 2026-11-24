{{-- GEO Solutions - sticky sidebar + checklist cards (v1). Converted from geo-solutions-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .geo-solutions-section {
        position: relative;
        background-color: var(--bg-primary, #ffffff);
      }

      /* Left Column: Sticky Sidebar Panel */
      .geo-sidebar-sticky {
        position: -webkit-sticky;
        position: sticky;
        top: clamp(24px, 5vw, 100px);
        z-index: 5;
      }

      .geo-sidebar-sticky .section-title {
        font-family: var(--font-headings);
        font-size: var(--font-size-section-title, clamp(1.85rem, 3vw, 2.5rem));
        font-weight: 600;
        line-height: 1.25;
        letter-spacing: -0.02em;
        margin-bottom: var(--space-4, 16px);
        color: var(--text-main);
      }

      .geo-sidebar-sticky .section-desc {
        font-family: var(--font-body);
        font-size: 1.02rem;
        font-weight: 400;
        line-height: 1.65;
        color: var(--text-muted);
        margin-bottom: var(--space-6, 24px);
        max-width: 620px;
      }

      .geo-btn-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: var(--space-3, 12px);
      }

      /* Right Column: 2-Column Cards Grid */
      .geo-cards-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-4, 16px);
      }

      /* Solution Card */
      .geo-card {
        background: var(--bg-card);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-xl);
        padding: var(--space-6);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: var(--transition-smooth);
        touch-action: manipulation;
        position: relative;
      }

      .geo-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--border-glow);
      }

      .geo-card:focus-within {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
        border-radius: var(--radius-xl);
      }

      /* Card Header with 3D Sparkle Icon & Title */
      .geo-card-header {
        display: flex;
        align-items: center;
        gap: var(--space-4);
        padding-bottom: var(--space-4);
        min-height: 75px;
      }

      .geo-card-header img {
        width: 40px;
        height: 40px;
        min-width: 40px;
        min-height: 40px;
        aspect-ratio: 1 / 1;
        object-fit: contain;
        flex-shrink: 0;
      }

      .geo-card-header .card-title {
        font-family: var(--font-headings);
        font-size: clamp(1.15rem, 1.4vw, 1.25rem);
        font-weight: 600;
        line-height: 1.25;
        color: var(--text-main);
        margin-bottom: 0;
      }

      /* Dashed Hairline Separator Divider (Top & Bottom) */
      .card-border {
        position: relative;
        margin-bottom: var(--space-4);
      }

      .card-border::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 200%;
        transform: scale(0.5);
        transform-origin: left bottom;
        border-bottom: 1px solid #ffffff00;
        border-image: repeating-linear-gradient(90deg, rgb(0 0 0 / .5) 0 12px, transparent 12px 20px) 1;
      }

      /* Checklist Features */
      .geo-feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: var(--space-2);
        flex-grow: 1;
      }

      .geo-feature-list li {
        font-family: var(--font-body);
        font-size: 0.875rem;
        color: var(--text-body);
        line-height: 1.5;
        display: flex;
        align-items: flex-start;
        gap: var(--space-3);
      }

      .geo-feature-list li .icon--cc {
        --cc-icon-size: 18px;
        width: 18px;
        height: 18px;
        min-width: 18px;
        min-height: 18px;
        color: var(--color-primary);
        stroke: var(--color-primary);
        stroke-width: 2;
        fill: none;
        flex-shrink: 0;
        margin-top: 2px;
      }

      /* Responsive Layout */
      @media (max-width: 991px) {
        .geo-sidebar-sticky {
          position: static !important;
          top: auto !important;
          margin-bottom: var(--space-6);
        }
      }

      @media (max-width: 640px) {
        .geo-cards-grid {
          grid-template-columns: 1fr;
          gap: var(--space-4);
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .geo-card,
        .btn {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'geosol-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $lines = fn ($text) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)), fn ($l) => $l !== ''));
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    // Icon shown next to every card title unless the card has its own
    $cardIcon = $imageUrl($get('card_icon', 'assets/frontend/svg/sparkle-icon.svg'));

    $solutions = collect(!empty($content['solutions']) ? $content['solutions'] : [
            ['title' => 'AI Query Intent &amp; GEO Research', 'points' => "Identify conversational AI search queries and long-tail intent patterns\nAnalyse how users search across AI-powered platforms\nUncover GEO opportunities based on AI-generated search behaviour\nTrack the latest trends and content performance"],
            ['title' => 'AI Search Competitor &amp; Entity Analysis', 'points' => "Analyse competitor performance across AI-driven searches\nIdentify entity gaps and topical authority opportunities\nStudy how competitors appear in AI-generated responses\nBuild stronger contextual relevance for your brand"],
            ['title' => 'GEO Content Strategy &amp; Optimisation', 'points' => "Create and align content with conversational AI search intent\nStructure content for AI readability and answer extraction\nOptimise information for AEO and GEO search visibility\nDevelop topic clusters to empower AI search presence"],
            ['title' => 'AI-Focused On-Page GEO Optimisation', 'points' => "Optimise content flow for AI searches\nImprove contextual significance for AI-generated answers\nUse AI-friendly meta titles and descriptions\nImplement schema markup to improve AI understanding"],
            ['title' => 'Technical GEO for AI Search Compatibility', 'points' => "Improve crawlability and content accessibility\nBuild schema frameworks for AI interpretation\nOptimise website architecture for AI search indexing\nStructure content for AI-driven extraction"],
            ['title' => 'AI Authority Building &amp; GEO Growth', 'points' => "Boost brand authority across AI search ecosystems\nBuild trustworthy content signals for AI platforms\nDevelop contextual mentions and topical relevance\nImprove digital authority for better AI search visibility"],
        ])
        ->filter(fn ($solution) => filled(trim(strip_tags($solution['title'] ?? ''))))
        ->values();

    // Empty link = button opens the site-wide enquiry popup
    $buttons = collect([
        ['text' => $get('primary_btn_text', 'Get Free SEO Audit'), 'link' => trim(strip_tags($content['primary_btn_link'] ?? '')), 'class' => 'btn-primary'],
        ['text' => $get('secondary_btn_text', 'Talk to SEO Expert'), 'link' => trim(strip_tags($content['secondary_btn_link'] ?? '')), 'class' => 'btn-secondary'],
    ])->filter(fn ($button) => filled(trim(strip_tags($button['text']))));
@endphp

<section class="section-clean geo-solutions-section" id="{{ strip_tags($get('section_id', 'geo-solutions')) }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="geo-sidebar-sticky">
                    <div class="badge badge-primary">{!! $get('badge', 'Solutions') !!}</div>
                    <h2 id="{{ $uid }}-title" class="section-title">
                        {!! $get('heading', 'Our Future-Ready <span class="ac">GEO Solutions</span>') !!}
                    </h2>
                    <p class="section-desc text-start ms-0">
                        {!! $get('description', 'At iSearchSolution, our experts focus on intelligent content structuring, user intent analysis, and advanced GEO strategies to address modern search behaviours.') !!}
                    </p>
                    @if($buttons->isNotEmpty())
                        <div class="geo-btn-group">
                            @foreach($buttons as $button)
                                @if($button['link'] !== '')
                                    <a href="{{ $button['link'] }}" class="btn {{ $button['class'] }}">{!! $button['text'] !!}</a>
                                @else
                                    <button type="button" class="btn {{ $button['class'] }} openPopupBtn">{!! $button['text'] !!}</button>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-8">
                <ul class="geo-cards-grid list-unstyled m-0 p-0" role="list">
                    @foreach($solutions as $solution)
                    <li role="listitem">
                        <article class="geo-card" itemscope itemtype="https://schema.org/Service">
                            <meta itemprop="serviceType" content="{{ html_entity_decode(strip_tags($solution['title'])) }}" />
                            <meta itemprop="provider" content="iSearch Solution" />
                            <div class="geo-card-header">
                                <img src="{{ filled($solution['icon'] ?? null) ? $imageUrl($solution['icon']) : $cardIcon }}" alt="" width="40" height="40" loading="lazy" decoding="async" role="presentation" aria-hidden="true" />
                                <h3 class="card-title" itemprop="name">{!! $solution['title'] !!}</h3>
                            </div>
                            @if($points = $lines($solution['points'] ?? ''))
                                <div class="card-border mb-3" aria-hidden="true"></div>
                                <ul class="geo-feature-list" itemprop="description" role="list">
                                    @foreach($points as $point)
                                        <li role="listitem">
                                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#tick-01-stroke-rounded"></use></svg>
                                            <span>{!! $point !!}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
