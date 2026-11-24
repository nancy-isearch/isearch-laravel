{{-- Hero (v6) - social proof & ratings hero: badge, centred title, KPI pills and two buttons. Converted from isearch-components hero/hero-v6.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Hero Section (v6) - Social Proof & Ratings Hero
         ========================================================================== */
      .testi-hero {
        position: relative;
        padding: clamp(54px, 6vw, 92px) 0 clamp(44px, 5.5vw, 76px);
        background: linear-gradient(180deg, #edf4fc 0%, #f4f8fd 70%, transparent 100%);
        border-bottom: 1px solid var(--border-light, #e2e8f0);
        overflow: hidden;
      }

      .testi-hero::before {
        content: "";
        position: absolute;
        top: -120px;
        right: -80px;
        width: 520px;
        height: 520px;
        background: radial-gradient(circle, rgba(2, 132, 199, 0.12) 0%, rgba(7, 79, 174, 0.04) 50%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
      }

      .testi-hero::after {
        content: "";
        position: absolute;
        bottom: -60px;
        left: -100px;
        width: 440px;
        height: 440px;
        background: radial-gradient(circle, rgba(7, 79, 174, 0.08) 0%, transparent 65%);
        border-radius: 50%;
        pointer-events: none;
      }

      .testi-hero .testi-hero-content {
        position: relative;
        z-index: 2;
        max-width: 920px;
        margin-inline: auto;
        text-align: center;
      }

      .testi-hero .hero-title,
      .testi-hero .testi-hero-title {
        font-family: var(--font-headings);
        font-size: clamp(2.1rem, 4.4vw, 3.4rem);
        font-weight: 600;
        letter-spacing: -0.03em;
        line-height: 1.15;
        color: var(--text-dark, #0f172a);
        margin-bottom: 20px;
      }

      .testi-hero .hero-desc,
      .testi-hero .testi-hero-desc {
        font-family: var(--font-body);
        font-size: clamp(1.02rem, 1.4vw, 1.15rem);
        color: var(--text-body, #334155);
        line-height: 1.65;
        max-width: 780px;
        margin-inline: auto;
        margin-bottom: 36px;
      }

      /* Hero KPI Proof Badges Row */
      .testi-hero .testi-hero-stats {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 32px;
      }

      .testi-hero .testi-hero-stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 18px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(7, 79, 174, 0.12);
        box-shadow: 0 4px 14px rgba(11, 36, 71, 0.05);
        border-radius: var(--radius-full, 9999px);
        font-size: 0.88rem;
        color: var(--text-main, #0b2447);
        touch-action: manipulation;
      }

      .testi-hero .testi-hero-stat-pill strong {
        font-weight: 600;
        color: var(--color-primary, #074fae);
      }

      .testi-hero .testi-stars-gold {
        color: #f59e0b;
        display: inline-flex;
        align-items: center;
        gap: 2px;
      }

      .testi-hero .testi-stars-gold svg {
        fill: currentColor;
      }

      .testi-hero .testi-hero-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 14px;
      }

      @media (max-width: 767.98px) {
        .testi-hero .testi-hero-stats {
          display: none !important;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .testi-hero .testi-hero-stat-pill,
        .testi-hero .testi-hero-actions .btn {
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
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'testihero-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // KPI pills: "stars" shows five gold stars, any other value is an icon id (colour optional)
    $stats = collect(!empty($content['stats']) ? $content['stats'] : [
            ['icon' => 'stars', 'icon_color' => '', 'value' => '4.9 / 5.0', 'label' => 'Average Rating'],
            ['icon' => 'shield-check-stroke-rounded', 'icon_color' => '#059669', 'value' => '98.4%', 'label' => 'Client Retention'],
            ['icon' => 'user-check-02-stroke-rounded', 'icon_color' => '#0284c7', 'value' => '500+', 'label' => 'Delivered Projects'],
        ])
        ->filter(fn ($stat) => filled(trim(strip_tags(($stat['value'] ?? '') . ($stat['label'] ?? '')))))
        ->map(function ($stat) {
            $icon = trim(strip_tags($stat['icon'] ?? ''));
            $color = trim(strip_tags($stat['icon_color'] ?? ''));

            return $stat + [
                'is_stars' => strtolower($icon) === 'stars',
                'icon_id'  => $icon === '' ? null : icon_id($icon),
                'color'    => preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|rgba?\([\d\s.,%]+\))$/i', $color) ? $color : '',
            ];
        })
        ->values();

    // Empty link: the original link. "#": the button opens the site's enquiry popup. "-" as text hides a button.
    $button = function ($textKey, $textDefault, $linkKey, $linkDefault) use ($get) {
        $link = trim(strip_tags((string) $get($linkKey, $linkDefault)));

        return ['text' => $get($textKey, $textDefault), 'link' => $link, 'popup' => $link === '' || $link === '#'];
    };
    $primary = $button('primary_btn_text', 'Browse All Reviews', 'primary_btn_link', '#wall-of-love');
    $secondary = $button('secondary_btn_text', 'Claim Free Audit', 'secondary_btn_link', '#');

    $badge = $get('badge', '100% Audited Client Stories &amp; Ratings');
    $description = $get('description', 'Explore authentic feedback, verified search milestones, and compounding organic revenue transformations from founders, CMOs, and enterprise marketing leaders who scale with iSearch Solution.');
@endphp

<section class="testi-hero" id="{{ strip_tags($get('section_id', 'hero-testimonials')) }}" aria-labelledby="{{ $uid }}-heading">
    <div class="container-fluid">
        <div class="testi-hero-content">
            @unless($hidden($badge))
            <span class="badge badge-primary">{!! $badge !!}</span>
            @endunless

            <h1 id="{{ $uid }}-heading" class="hero-title testi-hero-title">
                {!! $get('heading', 'Loved by 500+ High-Growth Brands <br class="d-none d-md-block" /><span class="gradient-text-ai">Across 12+ Countries</span>') !!}
            </h1>

            @unless($hidden($description))
            <p class="hero-desc testi-hero-desc">{!! $description !!}</p>
            @endunless

            @if($stats->isNotEmpty())
            <!-- Aggregate Social Proof Summary Bar (Hidden on Mobile) -->
            <div class="testi-hero-stats d-none d-md-flex">
                @foreach($stats as $stat)
                <div class="testi-hero-stat-pill">
                    @if($stat['is_stars'])
                    <span class="testi-stars-gold" aria-hidden="true">
                        @for($i = 0; $i < 5; $i++)
                        <svg width="15" height="15"><use href="{{ $iconSprite }}#star-solid"></use></svg>
                        @endfor
                    </span>
                    @elseif($stat['icon_id'])
                    <svg class="icon-svg" width="16" height="16" @if($stat['color']) style="color: {{ $stat['color'] }};" @endif aria-hidden="true">
                        <use href="{{ $iconSprite }}#{{ $stat['icon_id'] }}"></use>
                    </svg>
                    @endif
                    <span>@if(filled(strip_tags($stat['value'] ?? '')))<strong>{!! $stat['value'] !!}</strong> @endif{!! $stat['label'] ?? '' !!}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if(!$hidden($primary['text']) || !$hidden($secondary['text']))
            <!-- Hero Action CTAs -->
            <div class="testi-hero-actions">
                @unless($hidden($primary['text']))
                <a href="{{ $primary['popup'] ? '#' : $primary['link'] }}" @if($primary['popup']) role="button" @endif class="btn btn-primary btn-lg {{ $primary['popup'] ? 'openPopupBtn' : '' }}">
                    <span>{!! $primary['text'] !!}</span>
                    <svg class="icon-svg" width="18" height="18" aria-hidden="true">
                        <use href="{{ $iconSprite }}#arrow-down-01-stroke-rounded"></use>
                    </svg>
                </a>
                @endunless
                @unless($hidden($secondary['text']))
                <a href="{{ $secondary['popup'] ? '#' : $secondary['link'] }}" @if($secondary['popup']) role="button" @endif class="btn btn-secondary btn-lg {{ $secondary['popup'] ? 'openPopupBtn' : '' }}">
                    <span>{!! $secondary['text'] !!}</span>
                </a>
                @endunless
            </div>
            @endif
        </div>
    </div>
</section>
