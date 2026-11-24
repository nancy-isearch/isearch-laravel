{{-- Why Choose Us GEO - background image + pill features (v1). Converted from why-choose-us-geo-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .geo-trust-section {
        position: relative;
        overflow: hidden;
        background-color: #f0f0f5;
        background-image: var(--geo-trust-bg, none);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
      }

      /* Desktop Layout: Content sits on the right half, left half showcases the background graphic */
      .geo-trust-layout {
        display: grid;
        grid-template-columns: 0.42fr 0.62fr;
        gap: clamp(24px, 4vw, 56px);
        align-items: center;
        position: relative;
        z-index: 2;
      }

      /* Left spacer keeps the left half unobstructed so background image is fully visible */
      .geo-trust-spacer {
        display: block;
        min-height: 10px;
      }

      /* Content Column (Right Side) */
      .geo-trust-content {
        padding-left: clamp(0px, 2vw, 24px);
      }

      .geo-trust-content .section-title {
        font-size: var(--font-size-section-title, clamp(1.85rem, 3vw, 2.5rem));
        margin-bottom: var(--space-4, 16px);
      }


      /* Pill Feature Cards Grid */
      .geo-features-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: clamp(12px, 1.8vw, 18px);
        list-style: none;
        padding: 0;
        margin: 0 0 clamp(24px, 3vw, 36px) 0;
      }

      .geo-feature-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        background: #ffffff;
        border-radius: var(--radius-pill, 9999px);
        padding: 9px 18px;
        border: 1px solid var(--border-light, #e2e8f0);
        border-left: 4px solid var(--color-primary, #074fae);
        box-shadow: 0 2px 10px rgba(11, 36, 71, 0.04);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        touch-action: manipulation;
      }

      .geo-feature-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(7, 79, 174, 0.12);
        border-color: rgba(7, 79, 174, 0.3);
      }

      .geo-feature-icon-wrap {
        flex-shrink: 0;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: var(--color-primary-light, #eef4ff);
        color: var(--color-primary, #074fae);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease, color 0.3s ease;
      }

      .geo-feature-icon-wrap svg.icon--cc {
        --cc-icon-size: 18px;
      }

      .geo-feature-card:hover .geo-feature-icon-wrap {
        background-color: var(--color-primary, #074fae);
        color: #ffffff;
      }

      .geo-feature-card span {
        font-family: var(--font-headings);
        font-size: 14px;
        font-weight: 500;
        color: var(--text-main, #0b2447);
        line-height: 1.35;
        display: block;
      }

      /* Tablet & Mobile Breakpoints */
      @media (max-width: 991px) {
        .geo-trust-section {
          background-image: none !important; /* Clean surface fallback on mobile/tablet */
          background-color: var(--bg-secondary, #f8fafc);
        }

        .geo-trust-layout {
          grid-template-columns: 1fr;
          gap: 0;
        }

        .geo-trust-spacer {
          display: none;
        }

        .geo-trust-content {
          padding-left: 0;
        }
      }

      @media (max-width: 575px) {
        .geo-features-grid {
          grid-template-columns: 1fr;
          gap: 12px;
        }

        .geo-feature-card {
          border-radius: var(--radius-lg, 16px);
          padding: 10px 16px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .geo-feature-card,
        .geo-feature-icon-wrap,
        .btn {
          transition: none !important;
          transform: none !important;
        }
      }

      /* No background image chosen: content uses the full width */
      .geo-trust-section--plain .geo-trust-layout {
        grid-template-columns: 1fr;
      }

      .geo-trust-section--plain .geo-trust-spacer {
        display: none !important;
      }

      .geo-trust-section--plain .geo-trust-content {
        padding-left: 0;
      }

      .geo-trust-content > .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'geotr-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    // Desktop background picture; the content sits on its right half
    $background = filled($content['background_image'] ?? null) ? $imageUrl($content['background_image']) : null;

    $features = collect(!empty($content['features']) ? $content['features'] : [
            ['text' => 'AI-Focused Search Expertise', 'icon' => 'user-search-01-stroke-rounded'],
            ['text' => 'Content Structuring for AI Search', 'icon' => 'layout-01-stroke-rounded'],
            ['text' => 'Data-Driven GEO Strategies', 'icon' => 'database-stroke-rounded'],
            ['text' => 'Technical Optimisation for AI Compatibility', 'icon' => 'settings-02-stroke-rounded'],
            ['text' => 'Strong Focus on Entity &amp; Authority Building', 'icon' => 'shield-01-stroke-rounded'],
            ['text' => 'Continuous GEO Growth &amp; Monitoring', 'icon' => 'analytics-03-stroke-rounded'],
        ])
        ->filter(fn ($feature) => filled(trim(strip_tags($feature['text'] ?? ''))))
        ->values();

    $btnText = $get('btn_text', 'Get Free SEO Audit');
    $btnLink = trim(strip_tags($content['btn_link'] ?? ''));
@endphp

<section
    class="section-clean geo-trust-section{{ $background ? '' : ' geo-trust-section--plain' }}"
    id="{{ strip_tags($get('section_id', 'why-choose-geo')) }}"
    aria-labelledby="{{ $uid }}-title"
    itemscope
    itemtype="https://schema.org/AboutPage"
    @if($background) style="--geo-trust-bg: url('{{ $background }}');" @endif
>
    <div class="container-fluid">
        <div class="geo-trust-layout">
            {{-- Empty left column so the background picture stays visible --}}
            <div class="geo-trust-spacer d-none d-lg-block" aria-hidden="true"></div>

            <div class="geo-trust-content">
                <h2 id="{{ $uid }}-title" class="section-title" itemprop="headline">
                    {!! $get('heading', 'Why Businesses Trust <span class="ac">iSearch Solution for GEO</span>') !!}
                </h2>

                <ul class="geo-features-grid" role="list">
                    @foreach($features as $feature)
                        <li class="geo-feature-card" role="listitem">
                            <div class="geo-feature-icon-wrap" aria-hidden="true">
                                <svg class="icon--cc"><use href="{{ $iconSprite }}#{{ icon_id($feature['icon'] ?? '') }}"></use></svg>
                            </div>
                            <span>{!! $feature['text'] !!}</span>
                        </li>
                    @endforeach
                </ul>

                @if(filled(trim(strip_tags($btnText))))
                    @if($btnLink !== '')
                        <a href="{{ $btnLink }}" class="btn btn-primary">
                            <span>{!! $btnText !!}</span>
                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                        </a>
                    @else
                        {{-- No link: opens the site-wide enquiry popup --}}
                        <button type="button" class="btn btn-primary openPopupBtn">
                            <span>{!! $btnText !!}</span>
                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>
