{{-- GEO Overview - sticky image + read more (v1). Converted from geo-overview-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .geo-overview-section {
        overflow: visible;
        position: relative;
      }

      .geo-overview-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(28px, 4vw, 56px);
        align-items: stretch;
        position: relative;
      }

      /* Visual Media Container (Sticky on Desktop) */
      .geo-overview-media-col {
        position: relative;
        height: 100%;
      }

      .geo-overview-media {
        position: -webkit-sticky;
        position: sticky;
        top: clamp(24px, 5vw, 100px);
        z-index: 2;
        touch-action: manipulation;
      }

      .geo-overview-figure {
        margin: 0;
        position: relative;
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(11, 36, 71, 0.08);
        background: var(--bg-surface);
        border: 1px solid var(--border-light);
        content-visibility: auto;
        contain-intrinsic-size: 800px 480px;
      }

      .geo-overview-figure img {
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        display: block;
        transition: var(--img-hover-transition);
        will-change: transform;
      }

      .geo-overview-figure:hover img {
        transform: scale(var(--img-hover-scale));
      }

      /* Content Column */
      .geo-overview-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      .geo-overview-content .section-title {
        font-size: var(--font-size-section-title);
        margin-bottom: var(--space-4);
      }

      .geo-lead {
        font-family: var(--font-body);
        font-size: 1rem;
        line-height: 1.6;
        color: var(--text-muted);
        margin-bottom: var(--space-4);
      }

      /* Pure CSS Accessible Collapsible Disclosure */
      .geo-read-more-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
      }

      .geo-read-more-content {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.35s ease;
      }

      .geo-read-more-content p {
        font-size: 1rem;
        line-height: 1.6;
        color: var(--text-muted);
        margin-bottom: 0;
        padding-top: var(--space-2);
      }

      .geo-read-more-trigger {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-block: var(--space-3) var(--space-5);
        font-family: var(--font-headings);
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--color-primary);
        cursor: pointer;
        user-select: none;
        width: fit-content;
        transition: color var(--transition-smooth);
      }

      .geo-read-more-trigger:hover {
        color: var(--color-primary-hover);
      }

      .geo-read-more-trigger::after {
        content: "Read More";
      }

      .geo-read-more-input:checked ~ .geo-read-more-content {
        max-height: 400px;
        opacity: 1;
      }

      .geo-read-more-input:checked ~ .geo-read-more-trigger::after {
        content: "Read Less";
      }

      .geo-read-more-input:focus-visible ~ .geo-read-more-trigger {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
        border-radius: var(--radius-sm);
      }

      
      /* Responsive Breakpoints */
      @media (max-width: 991px) {
        .geo-overview-grid {
          grid-template-columns: 1fr;
          gap: clamp(24px, 4vw, 36px);
        }

        .geo-overview-media-col {
          height: auto;
        }

        .geo-overview-media {
          position: static !important;
          top: auto !important;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .geo-overview-figure img,
        .geo-read-more-content,
        .btn {
          transition: none !important;
          transform: none !important;
        }
      }

      .geo-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: var(--space-3, 12px);
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'geoov-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    $image = $imageUrl($get('image', 'assets/frontend/images/image-1142.webp'));
    $imageAlt = strip_tags($get('image_alt', 'Get Found in AI Searches with GEO'));
    $readMore = $get('read_more_text', 'From keyword research to content structuring, everything matters when it comes to Generative Engine Optimisation. People are less interested in clicking on websites but more keen to get precise answers. The transitional shift in digital marketing compels us to go beyond traditional SEO and offer more advanced GEO services in India. Don’t get stressed; let us handle your business requirements and get found even in AI-powered search results.');

    $primaryText = $get('primary_btn_text', 'Get Free SEO Audit');
    $primaryLink = trim(strip_tags($content['primary_btn_link'] ?? ''));
    $secondaryText = $get('secondary_btn_text', 'Explore Solutions');
    $secondaryLink = trim(strip_tags($get('secondary_btn_link', '#geo-solutions')));
@endphp

<section
    class="section-clean section-clean--surface geo-overview-section"
    id="{{ strip_tags($get('section_id', 'geo-ai-searches')) }}"
    aria-labelledby="{{ $uid }}-title"
    itemscope
    itemtype="https://schema.org/Service"
>
    <meta itemprop="serviceType" content="{{ strip_tags($get('service_type', 'Generative Engine Optimization (GEO)')) }}" />
    <meta itemprop="provider" content="iSearch Solution" />

    <div class="container-fluid">
        <div class="geo-overview-grid">
            <div class="geo-overview-media-col">
                <div class="geo-overview-media">
                    <figure class="geo-overview-figure">
                        <img src="{{ $image }}" alt="{{ $imageAlt }}" width="800" height="480" loading="lazy" decoding="async" itemprop="image" />
                    </figure>
                </div>
            </div>

            <div class="geo-overview-content">
                <h2 id="{{ $uid }}-title" class="section-title" itemprop="name">
                    {!! $get('heading', 'Get Found in <span class="ac">AI Searches with GEO</span>') !!}
                </h2>

                <p class="geo-lead" itemprop="description">
                    {!! $get('description', 'Artificial intelligence has prepared a new battleground for search engine optimisation. We are not competing for blue links; we put our utmost effort into gaining visibility on Generative Engines, where users are placing their queries. At iSearchSolution, our GEO services aim to create a system that influences digital presence, customer engagement, and competitiveness in the AI-driven search ecosystem.') !!}
                </p>

                @if(filled(trim(strip_tags($readMore))))
                    {{-- Pure CSS read more: the checkbox toggles the hidden paragraph --}}
                    <div class="geo-read-more-wrapper">
                        <input id="{{ $uid }}-toggle" type="checkbox" class="geo-read-more-input" aria-controls="{{ $uid }}-more" />
                        <div id="{{ $uid }}-more" class="geo-read-more-content">
                            <p>{!! $readMore !!}</p>
                        </div>
                        <label for="{{ $uid }}-toggle" class="geo-read-more-trigger"></label>
                    </div>
                @endif

                <div class="geo-actions">
                    @if($primaryLink !== '')
                        <a href="{{ $primaryLink }}" class="btn btn-primary">
                            <span>{!! $primaryText !!}</span>
                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                        </a>
                    @else
                        {{-- No link: opens the site-wide enquiry popup --}}
                        <button type="button" class="btn btn-primary openPopupBtn">
                            <span>{!! $primaryText !!}</span>
                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                        </button>
                    @endif
                    @if(filled(trim(strip_tags($secondaryText))) && $secondaryLink !== '')
                        <a href="{{ $secondaryLink }}" class="btn btn-secondary">
                            <span>{!! $secondaryText !!}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
