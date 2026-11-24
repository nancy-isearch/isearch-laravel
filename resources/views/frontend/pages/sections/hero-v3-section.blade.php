{{-- Hero v3: full-width background image with a white fade on the left, badge + H1 + text + two buttons. Converted from isearch-components hero/hero-v3.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .hero.hero-v3 {
        position: relative;
        min-height: auto;
        padding: 60px 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        background-image: var(--hero-v3-bg);
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        color: var(--text-main);
        border-bottom: none;
      }

      .hero-v3 .hero-bg-overlay {
        position: absolute;
        inset: 0;
        background:
          linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.4) 70%, rgba(255, 255, 255, 0.8) 90%, #ffffff 100%),
          linear-gradient(90deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.90) 40%, transparent 70%);
        z-index: 1;
        pointer-events: none;
      }

      .hero-v3 .hero-container-layout {
        position: relative;
        z-index: 2;
      }

      .hero-v3 .hero-info {
        max-width: 720px;
        z-index: 3;
      }

      .hero-v3 .btn-group-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
        margin-top: clamp(1.825rem, 4vw, 2.5rem);
      }

      .hero-v3 .btn-group-actions .btn {
        padding: 12px 30px;
        font-size: 0.95rem;
      }

      .hero-v3 .btn-arrow-icon {
        margin-left: 4px;
        transition: transform 0.25s ease;
      }

      .hero-v3 .btn-primary:hover .btn-arrow-icon {
        transform: translateX(4px);
      }

      @media (max-width: 1200px) {
        .hero-v3 .hero-bg-overlay {
          background:
            linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.4) 70%, rgba(255, 255, 255, 0.85) 90%, #ffffff 100%),
            linear-gradient(90deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.92) 45%, transparent 75%);
        }
      }

      @media (max-width: 992px) {
        .hero.hero-v3 {
          padding: 50px 0;
          min-height: auto;
          background-position: 80% center;
        }

        .hero-v3 .hero-bg-overlay {
          background:
            linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.45) 65%, rgba(255, 255, 255, 0.85) 88%, #ffffff 100%),
            linear-gradient(90deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.88) 55%, rgba(255, 255, 255, 0.20) 100%);
        }

        .hero-v3 .hero-info {
          margin: 0;
        }
      }

      @media (max-width: 768px) {
        .hero.hero-v3 {
          padding: 40px 0;
          background-position: 82% center;
        }

        .hero-v3 .hero-bg-overlay {
          background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.60) 0%, rgba(255, 255, 255, 0.50) 45%, rgba(255, 255, 255, 0.88) 85%, #ffffff 100%),
            linear-gradient(90deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.85) 60%, rgba(255, 255, 255, 0.30) 100%);
        }

        .hero-v3 .hero-title {
          font-size: clamp(2rem, 5vw, 2.4rem);
          line-height: 1.18;
        }

        .hero-v3 .hero-desc {
          font-size: 0.98rem;
          line-height: 1.55;
          margin-bottom: 20px;
        }
      }

      @media (max-width: 576px) {
        .hero.hero-v3 {
          padding: 32px 0 36px;
          background-position: 85% 20%;
        }

        .hero-v3 .hero-bg-overlay {
          background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.82) 0%, rgba(255, 255, 255, 0.65) 45%, rgba(255, 255, 255, 0.90) 85%, #ffffff 100%),
            linear-gradient(90deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.82) 65%, rgba(255, 255, 255, 0.35) 100%);
        }

        .hero-v3 .hero-title {
          font-size: clamp(1.7rem, 6.2vw, 2.1rem);
          line-height: 1.2;
          margin-bottom: 14px;
        }

        .hero-v3 .hero-desc {
          font-size: 0.92rem;
          line-height: 1.5;
          margin-bottom: 18px;
        }
      }

      @media (max-width: 460px) {
        .hero-v3 .btn-group-actions {
          flex-direction: column;
          width: 100%;
        }

        .hero-v3 .btn-group-actions .btn {
          width: 100%;
          justify-content: center;
        }
      }

      @media (max-width: 380px) {
        .hero.hero-v3 {
          padding: 26px 0 30px;
        }

        .hero-v3 .hero-title {
          font-size: 1.55rem;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'hero-v3-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $bgImage = section_image($content['bg_image'] ?? '', 'assets/frontend/images/sections/hero-v3/hero-background-v3.webp');

    // Empty link (or "#"): the button opens the site's enquiry popup. Text "-": the button is hidden.
    $button = function ($textKey, $textDefault, $linkKey) use ($content, $get) {
        $link = trim(strip_tags((string) ($content[$linkKey] ?? '')));
        $text = $get($textKey, $textDefault);

        return ['text' => trim(strip_tags($text)) === '-' ? '' : $text, 'link' => $link, 'popup' => $link === '' || $link === '#'];
    };
    $primary = $button('primary_btn_text', 'Get Started Today', 'primary_btn_link');
    $secondary = $button('secondary_btn_text', 'Explore All Services', 'secondary_btn_link');
@endphp

<section class="hero hero-v3" id="{{ strip_tags($content['section_id'] ?? '') ?: 'home' }}" aria-labelledby="{{ $uid }}-title" style="--hero-v3-bg: url('{{ $bgImage }}');">
    <div class="hero-bg-overlay" aria-hidden="true"></div>
    <div class="container-fluid hero-container-layout">
        <div class="hero-info">
            @if(filled(strip_tags($get('badge', 'Next-Gen Digital Solutions'))))
            <div class="badge badge-hero">{!! $get('badge', 'Next-Gen Digital Solutions') !!}</div>
            @endif

            <h1 class="hero-title" id="{{ $uid }}-title">{!! $get('heading', 'Scale Your Business with <span class="gradient-text-ai">AI-Powered Solutions</span>') !!}</h1>

            @if(filled(strip_tags($desc = $get('description', 'Transform your digital presence with enterprise web engineering, high-performance SEO, and intelligent AI strategies engineered to maximize visibility, conversion, and sustainable business growth.'))))
            <p class="hero-desc">{!! $desc !!}</p>
            @endif

            <div class="btn-group-actions">
                @if(filled(strip_tags($primary['text'])))
                <a href="{{ $primary['popup'] ? '#' : $primary['link'] }}" class="btn btn-primary {{ $primary['popup'] ? 'openPopupBtn' : '' }}">
                    <span>{!! $primary['text'] !!}</span>
                    <svg class="icon--cc btn-arrow-icon" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-hero-stroke-rounded"></use></svg>
                </a>
                @endif

                @if(filled(strip_tags($secondary['text'])))
                <a href="{{ $secondary['popup'] ? '#' : $secondary['link'] }}" class="btn btn-secondary {{ $secondary['popup'] ? 'openPopupBtn' : '' }}">
                    <span>{!! $secondary['text'] !!}</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</section>
