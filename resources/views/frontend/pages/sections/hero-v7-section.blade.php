{{-- Hero (v7) - clients hero: client logos orbiting on two rotating rings behind a badge, title, stats and button. Converted from isearch-components hero/hero-v7.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Hero Section (v7) - Concentric Orbit Dome Clients Hero
         ========================================================================== */
      .clients-hero-section {
        position: relative;
        padding: 64px 0 60px 0;
        background: linear-gradient(180deg, #edf4fc 0%, #f7faff 65%, #ffffff 100%);
        text-align: center;
        overflow: hidden;
        min-height: 580px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }

      /* Half circle dome with a bottom gradient mask */
      .clients-hero-section .orbit-dome-stage {
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 1060px;
        height: 740px;
        pointer-events: none;
        z-index: 1;
        mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 1) 48%, rgba(0, 0, 0, 0) 76%);
        -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 1) 48%, rgba(0, 0, 0, 0) 76%);
      }

      /* Outer rotating ring (diameter 960px, radius 480px) */
      .clients-hero-section .orbit-ring--outer {
        position: absolute;
        top: 420px;
        left: 50%;
        width: 960px;
        height: 960px;
        border: 1.5px solid rgba(203, 213, 225, 0.65);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: heroV7OrbitCW 80s linear infinite;
      }

      /* Inner rotating ring (diameter 700px, radius 350px) */
      .clients-hero-section .orbit-ring--inner {
        position: absolute;
        top: 420px;
        left: 50%;
        width: 700px;
        height: 700px;
        border: 1.5px solid rgba(203, 213, 225, 0.65);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: heroV7OrbitCCW 65s linear infinite;
      }

      .clients-hero-section .orbit-item {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 60px;
        height: 60px;
        margin-top: -30px;
        margin-left: -30px;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      /* Counter-rotate items so client logos stay upright */
      .clients-hero-section .orbit-ring--outer .orbit-item > * {
        animation: heroV7CounterCW 80s linear infinite;
      }

      .clients-hero-section .orbit-ring--inner .orbit-item > * {
        animation: heroV7CounterCCW 65s linear infinite;
      }

      .clients-hero-section .orbit-logo-card {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #ffffff;
        border: 1.5px solid var(--border-light);
        box-shadow: 0 4px 14px rgba(11, 36, 71, 0.06);
        overflow: hidden;
        box-sizing: border-box;
      }

      .clients-hero-section .orbit-logo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 50%;
      }

      /* Hero content layer */
      .clients-hero-section .clients-hero-container {
        position: relative;
        z-index: 2;
        max-width: 820px;
        margin: 0 auto;
        padding: 16px 16px 0 16px;
      }

      .clients-hero-section .hero-title,
      .clients-hero-section .clients-hero-title {
        font-family: var(--font-headings);
        font-size: clamp(2rem, 3.8vw, 3rem);
        font-weight: 600;
        color: var(--color-secondary);
        letter-spacing: -0.03em;
        line-height: 1.15;
        margin: 0 auto;
        max-width: 18ch;
      }

      .clients-hero-section .hero-numbers-grid {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 36px;
        flex-wrap: wrap;
        margin: 22px auto 26px auto;
      }

      .clients-hero-section .hero-number-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .clients-hero-section .hero-number-val {
        font-family: var(--font-headings);
        font-size: clamp(1.4rem, 2.2vw, 1.75rem);
        font-weight: 600;
        color: var(--color-secondary);
        letter-spacing: -0.02em;
        line-height: 1.1;
      }

      .clients-hero-section .hero-number-lbl {
        font-family: var(--font-body);
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 400;
        margin-top: 3px;
        letter-spacing: 0.02em;
      }

      .clients-hero-section .clients-hero-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 0;
      }

      @keyframes heroV7OrbitCW {
        from { transform: translate(-50%, -50%) rotate(0deg); }
        to { transform: translate(-50%, -50%) rotate(360deg); }
      }

      @keyframes heroV7OrbitCCW {
        from { transform: translate(-50%, -50%) rotate(0deg); }
        to { transform: translate(-50%, -50%) rotate(-360deg); }
      }

      @keyframes heroV7CounterCW {
        from { transform: rotate(0deg); }
        to { transform: rotate(-360deg); }
      }

      @keyframes heroV7CounterCCW {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }

      @media (max-width: 991.98px) {
        .clients-hero-section .orbit-dome-stage {
          transform: translateX(-50%) scale(0.72);
          transform-origin: top center;
          top: -20px;
        }
        .clients-hero-section .hero-numbers-grid {
          gap: 28px;
        }
      }

      @media (max-width: 767.98px) {
        .clients-hero-section .orbit-dome-stage {
          transform: translateX(-50%) scale(0.46);
          transform-origin: top center;
          top: -10px;
          height: 640px;
          opacity: 0.7;
        }
        .clients-hero-section {
          padding: 36px 16px 44px 16px;
          min-height: auto;
        }
        .clients-hero-section .hero-numbers-grid {
          gap: 18px 24px;
        }
        .clients-hero-section .hero-number-val {
          font-size: 1.35rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .clients-hero-section .orbit-ring--outer,
        .clients-hero-section .orbit-ring--inner,
        .clients-hero-section .orbit-ring--outer .orbit-item > *,
        .clients-hero-section .orbit-ring--inner .orbit-item > *,
        .clients-hero-section .clients-hero-actions .btn {
          animation: none !important;
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $hidden = fn ($value) => trim(strip_tags((string) $value)) === '' || trim(strip_tags((string) $value)) === '-';
    $uid = 'clientshero-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $dir = 'assets/frontend/images/sections/partners-logos/favicon/';

    $logo = fn ($name, $file) => ['name' => $name, 'logo' => $dir . $file];
    $prepare = fn ($logos) => collect($logos)
        ->filter(fn ($item) => filled(trim(strip_tags($item['logo'] ?? ''))))
        ->map(fn ($item) => ['name' => trim(strip_tags($item['name'] ?? '')), 'url' => section_image($item['logo'])])
        ->values();

    $outerLogos = $prepare(!empty($content['logos']) ? $content['logos'] : [
        $logo("Dr. Reddy's", 'drreddys.webp'), $logo('Lenskart', 'lenskart.webp'), $logo('Surf India', 'surfindia.webp'), $logo('Groweon', 'groweon.webp'),
        $logo('TUI', 'tui.webp'), $logo('Auto Gorilla', 'autogorilla.webp'), $logo('GiftaLove', 'giftalove.webp'), $logo('India Today Tak', 'tak.webp'),
        $logo('Herbs & Hills', 'herbsandhills.webp'), $logo('IGP', 'igp.webp'), $logo('Buzz Tribe News', 'buzztribe.webp'), $logo('Rakhi Bazaar', 'rakhibazaar.webp'),
        $logo('Insightful Recovery', 'insightfulrecovery.webp'), $logo('Neo Essential Oils', 'neoessentialoils.webp'), $logo('Indian Panorama', 'indianpanorama.webp'), $logo('Go Highland Tours', 'gohighland-tours.webp'),
    ]);

    // Inner ring: its own list, or (when only the outer list was changed) the same logos in reverse, up to 12
    $innerLogos = $prepare(!empty($content['inner_logos']) ? $content['inner_logos'] : (!empty($content['logos']) ? $outerLogos->reverse()->take(12)->map(fn ($l) => ['name' => $l['name'], 'logo' => $l['url']])->all() : [
        $logo('Rakhi Bazaar', 'rakhibazaar.webp'), $logo('TUI', 'tui.webp'), $logo('Lenskart', 'lenskart.webp'), $logo("Dr. Reddy's", 'drreddys.webp'),
        $logo('Neo Essential Oils', 'neoessentialoils.webp'), $logo('Surf India', 'surfindia.webp'), $logo('Go Highland Tours', 'gohighland-tours.webp'), $logo('Groweon', 'groweon.webp'),
        $logo('GiftaLove', 'giftalove.webp'), $logo('Buzz Tribe News', 'buzztribe.webp'), $logo('Auto Gorilla', 'autogorilla.webp'), $logo('India Today Tak', 'tak.webp'),
    ]));

    // Logos are spread evenly round each ring: outer from 0deg, inner offset by half a step
    $ring = function ($logos, int $radius, bool $offset) {
        $count = max($logos->count(), 1);
        $step = 360 / $count;

        return $logos->values()->map(fn ($l, $i) => $l + [
            'angle'  => round($i * $step + ($offset ? $step / 2 : 0), 2),
            'radius' => $radius,
        ]);
    };
    $outer = $ring($outerLogos, 480, false);
    $inner = $ring($innerLogos, 350, true);

    $stats = collect(!empty($content['stats']) ? $content['stats'] : [
            ['value' => '500+', 'label' => 'Brands Scaled'],
            ['value' => '98.4%', 'label' => 'Retention'],
            ['value' => '15+', 'label' => 'Years Mastery'],
        ])
        ->filter(fn ($stat) => filled(trim(strip_tags($stat['value'] ?? ''))))
        ->values();

    // Empty link: the original link. "#": the button opens the site's enquiry popup. "-" as text hides the button.
    $btnText = $get('btn_text', 'Become Our Next Client');
    $btnLink = trim(strip_tags((string) $get('btn_link', '/corporate/contact.html')));
    $btnPopup = $btnLink === '#';
    $badge = $get('badge', 'Our Clients');
@endphp

<section class="clients-hero-section text-center" id="{{ strip_tags($get('section_id', 'hero-clients')) }}" aria-labelledby="{{ $uid }}-heading">

    <div class="orbit-dome-stage" aria-hidden="true">
        @foreach(['outer' => $outer, 'inner' => $inner] as $ringName => $ringLogos)
            @if($ringLogos->isNotEmpty())
            <div class="orbit-ring--{{ $ringName }}">
                @foreach($ringLogos as $item)
                <div class="orbit-item" style="transform: rotate({{ $item['angle'] }}deg) translate({{ $item['radius'] }}px) rotate(-{{ $item['angle'] }}deg);">
                    <div class="orbit-logo-card"><img src="{{ $item['url'] }}" alt="{{ $item['name'] }}" width="60" height="60" loading="lazy" decoding="async" /></div>
                </div>
                @endforeach
            </div>
            @endif
        @endforeach
    </div>

    <div class="container clients-hero-container">
        @unless($hidden($badge))
        <span class="badge badge-primary">{!! $badge !!}</span>
        @endunless

        <h1 id="{{ $uid }}-heading" class="hero-title clients-hero-title">
            {!! $get('heading', 'Empowering 500+ <span class="gradient-text-ai">Market Leaders</span>') !!}
        </h1>

        @if($stats->isNotEmpty())
        <div class="hero-numbers-grid" aria-label="Key Performance Numbers">
            @foreach($stats as $stat)
            <div class="hero-number-col">
                <span class="hero-number-val">{!! $stat['value'] !!}</span>
                @if(filled(strip_tags($stat['label'] ?? '')))
                <span class="hero-number-lbl">{!! $stat['label'] !!}</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        @unless($hidden($btnText))
        <div class="clients-hero-actions">
            <a href="{{ $btnPopup ? '#' : $btnLink }}" @if($btnPopup) role="button" @endif class="btn btn-primary {{ $btnPopup ? 'openPopupBtn' : '' }}">
                <span>{!! $btnText !!}</span>
            </a>
        </div>
        @endunless
    </div>
</section>
