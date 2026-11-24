{{-- Enterprise Impact (v1) - client spotlight cards (light / dark) with link arrow and image. Converted from isearch-components trust/enterprise-impact-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Enterprise Client Impact Spotlights (v1) - Scoped Styles
         ========================================================================== */
      .spotlight-section {
        position: relative;
        background: #ffffff;
        border-top: 1.5px solid var(--border-light);
      }

      .spotlight-section .spotlight-header-grid {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 32px;
        margin-bottom: 48px;
      }

      .spotlight-section .spotlight-header-left {
        max-width: 580px;
      }

      .spotlight-section .section-title,
      .spotlight-section .spotlight-section-title {
        font-family: var(--font-headings);
        font-size: clamp(2rem, 3.4vw, 2.85rem);
        font-weight: 600;
        color: var(--color-secondary);
        letter-spacing: -0.03em;
        line-height: 1.15;
        margin-top: 12px;
        margin-bottom: 0;
      }

      .spotlight-section .spotlight-header-right {
        max-width: 450px;
        margin-bottom: 6px;
      }

      .spotlight-section .section-desc,
      .spotlight-section .spotlight-section-desc {
        font-family: var(--font-body);
        font-size: 0.95rem;
        color: var(--text-body);
        line-height: 1.65;
        margin-bottom: 0;
      }

      .spotlight-section .impact-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
      }

      .spotlight-section .impact-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 30px 24px 24px 24px;
        border-radius: 26px;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
        box-sizing: border-box;
        overflow: hidden;
        touch-action: manipulation;
      }

      .spotlight-section .impact-card:hover {
        transform: translateY(-4px);
      }

      .spotlight-section .impact-card--light {
        background: #f1f3f9;
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 4px 18px rgba(11, 36, 71, 0.03);
      }

      .spotlight-section .impact-card--light:hover {
        box-shadow: 0 12px 30px rgba(11, 36, 71, 0.08);
        border-color: rgba(7, 79, 174, 0.22);
      }

      .spotlight-section .impact-card--light .impact-card-title,
      .spotlight-section .impact-card--light .impact-card-arrow {
        color: var(--color-secondary);
      }

      .spotlight-section .impact-card--light .impact-card-desc {
        color: #64748b;
      }

      .spotlight-section .impact-card--dark {
        background: #090e17;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.2);
      }

      .spotlight-section .impact-card--dark:hover {
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.3);
        border-color: rgba(255, 255, 255, 0.22);
      }

      .spotlight-section .impact-card--dark .impact-card-title,
      .spotlight-section .impact-card--dark .impact-card-arrow {
        color: #ffffff;
      }

      .spotlight-section .impact-card--dark .impact-card-desc {
        color: rgba(255, 255, 255, 0.72);
      }

      .spotlight-section .impact-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
      }

      .spotlight-section .impact-card-title {
        font-family: var(--font-headings);
        font-size: 1.25rem;
        font-weight: 600;
        line-height: 1.3;
        margin: 0;
      }

      .spotlight-section .impact-card-arrow {
        font-size: 1.25rem;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        transition: transform 0.2s ease;
      }

      .spotlight-section .impact-card:hover .impact-card-arrow {
        transform: translate(2px, -2px);
      }

      .spotlight-section .impact-card-desc {
        font-family: var(--font-body);
        font-size: 0.875rem;
        line-height: 1.55;
        margin-bottom: 24px;
      }

      .spotlight-section .impact-card-img-wrap {
        width: calc(100% + 24px);
        margin-right: -24px;
        border-top-left-radius: 20px;
        border-bottom-left-radius: 20px;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        overflow: hidden;
        aspect-ratio: 16 / 10;
        background: #e2e8f0;
      }

      .spotlight-section .impact-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .spotlight-section .impact-card:hover .impact-card-img-wrap img {
        transform: scale(1.04);
      }

      @media (max-width: 991.98px) {
        .spotlight-section .spotlight-header-grid {
          flex-direction: column;
          align-items: flex-start;
          gap: 16px;
          margin-bottom: 36px;
        }
        .spotlight-section .spotlight-header-right {
          max-width: 100%;
        }
        .spotlight-section .impact-cards-grid {
          grid-template-columns: repeat(2, 1fr);
          gap: 20px;
        }
        .spotlight-section .impact-card:last-child:nth-child(odd) {
          grid-column: span 2;
        }
      }

      @media (max-width: 640px) {
        .spotlight-section .impact-cards-grid {
          grid-template-columns: 1fr;
          gap: 18px;
        }
        .spotlight-section .impact-card:last-child:nth-child(odd) {
          grid-column: span 1;
        }
        .spotlight-section .impact-card {
          padding: 24px 18px 18px 18px;
          border-radius: 22px;
        }
        .spotlight-section .impact-card-img-wrap {
          width: calc(100% + 18px);
          margin-right: -18px;
          border-top-left-radius: 16px;
          border-bottom-left-radius: 16px;
        }
        .spotlight-section .impact-card-title {
          font-size: 1.15rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .spotlight-section .impact-card,
        .spotlight-section .impact-card-arrow,
        .spotlight-section .impact-card-img-wrap img {
          animation: none !important;
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $hidden = fn ($value) => trim(strip_tags((string) $value)) === '' || trim(strip_tags((string) $value)) === '-';
    $uid = 'spotlight-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $imgDir = 'assets/frontend/images/sections/enterprise-impact-v1/';

    $cards = collect(!empty($content['cards']) ? $content['cards'] : [
            ['title' => 'Lenskart Eyewear', 'link' => 'https://www.lenskart.com/', 'description' => 'Engineered full-funnel keyword domination across 50,000+ competitive eyewear queries, securing #1 rankings and scaling customer acquisition globally.', 'image' => $imgDir . 'spotlight-1.webp', 'image_alt' => 'Lenskart Eyewear Scale', 'theme' => 'light'],
            ['title' => 'Agarwal Packers (APML)', 'link' => 'https://www.agarwalpackers.com/', 'description' => 'Built localized search infrastructure across 100+ major Indian cities, capturing dominant Map Pack &amp; organic positions for household relocation.', 'image' => $imgDir . 'spotlight-2.webp', 'image_alt' => 'APML Relocation Authority', 'theme' => 'dark'],
            ['title' => 'TUI UK Global Travel', 'link' => 'https://www.tui.co.uk/', 'description' => 'Faceted navigation and international search architecture scaling qualified monthly bookings for premium worldwide holiday and flight destinations.', 'image' => $imgDir . 'spotlight-3.webp', 'image_alt' => 'TUI Global Travel Search', 'theme' => 'light'],
        ])
        ->filter(fn ($card) => filled(trim(strip_tags($card['title'] ?? ''))))
        ->values()
        ->map(function ($card, $i) {
            $theme = strtolower(trim(strip_tags($card['theme'] ?? '')));
            // Empty theme: like the original, the middle card of every three is dark
            $isDark = in_array($theme, ['dark', 'yes', '1'], true) || ($theme === '' && $i % 3 === 1);

            return $card + [
                'is_dark'   => $isDark,
                'link_url'  => trim(strip_tags($card['link'] ?? '')),
                'image_url' => section_image($card['image'] ?? ''),
            ];
        });

    $badge = $get('badge', 'Enterprise Impact');
    $description = $get('description', 'High-scale transformations delivering compounding organic revenue, category authority, and lasting competitive search moats for industry-leading brands.');
@endphp

<section class="section-clean spotlight-section" id="{{ strip_tags($get('section_id', 'enterprise-impact')) }}" aria-labelledby="{{ $uid }}-heading">
    <div class="container-fluid">

        <div class="spotlight-header-grid">
            <div class="spotlight-header-left">
                @unless($hidden($badge))
                <span class="badge badge-primary">{!! $badge !!}</span>
                @endunless
                <h2 id="{{ $uid }}-heading" class="section-title spotlight-section-title">
                    {!! $get('heading', 'Featured Enterprise <br />Client Spotlights') !!}
                </h2>
            </div>
            @unless($hidden($description))
            <div class="spotlight-header-right">
                <p class="section-desc spotlight-section-desc">{!! $description !!}</p>
            </div>
            @endunless
        </div>

        @if($cards->isNotEmpty())
        <div class="impact-cards-grid">
            @foreach($cards as $card)
            @php $plainTitle = trim(strip_tags($card['title'])); @endphp
            <article class="impact-card {{ $card['is_dark'] ? 'impact-card--dark' : 'impact-card--light' }}">
                <div>
                    <div class="impact-card-header">
                        <h3 class="impact-card-title">{!! $card['title'] !!}</h3>
                        @if($card['link_url'] !== '')
                        <a href="{{ $card['link_url'] }}" @if(\Illuminate\Support\Str::startsWith($card['link_url'], ['http://', 'https://'])) target="_blank" rel="noopener noreferrer" @endif class="impact-card-arrow" aria-label="Visit {{ $plainTitle }}">↗</a>
                        @endif
                    </div>
                    @if(filled(strip_tags($card['description'] ?? '')))
                    <p class="impact-card-desc">{!! $card['description'] !!}</p>
                    @endif
                </div>
                @if($card['image_url'] !== '')
                <div class="impact-card-img-wrap">
                    <img src="{{ $card['image_url'] }}" alt="{{ trim(strip_tags($card['image_alt'] ?? '')) ?: $plainTitle }}" loading="lazy" decoding="async" width="600" height="375" />
                </div>
                @endif
            </article>
            @endforeach
        </div>
        @endif

    </div>
</section>
