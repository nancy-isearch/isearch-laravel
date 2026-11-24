{{-- Hero v4: split layout, text + two buttons on the left, image on the right. Converted from isearch-components hero/hero-v4.html; content comes from the page builder ($content), falling back to config/careers_page.php. --}}
<style>
      .hero-v4 {
        position: relative;
        min-height: auto;
        padding: clamp(52px, 6vw, 80px) 0;
        overflow: hidden;
        background: linear-gradient(180deg, rgba(232, 240, 252, 0.45) 0%, rgba(255, 255, 255, 1) 100%);
        color: var(--text-main);
      }

      /* Ambient decorative background light glow */
      .hero-v4::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -60px;
        width: 520px;
        height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(7, 79, 174, 0.08) 0%, rgba(2, 132, 199, 0.04) 55%, transparent 75%);
        pointer-events: none;
        z-index: 1;
      }

      .hero-v4 .hero-container-layout {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: clamp(32px, 4.5vw, 60px);
        align-items: stretch;
        position: relative;
        z-index: 2;
      }

      .hero-v4 .hero-info {
        max-width: 640px;
        z-index: 3;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
      }

      .hero-v4 .badge-hero {
        margin-bottom: 0;
      }

      .hero-v4 .hero-title {
        margin-top: 16px;
        margin-bottom: 20px;
        line-height: 1.16;
        letter-spacing: -0.025em;
      }

      .hero-v4 .hero-desc {
        font-size: 1.05rem;
        line-height: 1.65;
        color: var(--text-body);
        margin-bottom: 0;
      }

      .hero-v4 .btn-group-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
        margin-top: clamp(24px, 3.2vw, 32px);
      }

      .hero-v4 .btn-group-actions .btn {
        padding: 12px 28px;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        touch-action: manipulation;
      }

      .hero-v4 .btn-arrow-icon {
        transition: transform 0.25s ease;
      }

      .hero-v4 .btn-primary:hover .btn-arrow-icon {
        transform: translateX(4px);
      }

      .hero-v4 .hero-image-wrap {
        position: relative;
        display: flex;
        width: 100%;
        height: 100%;
        min-height: 100%;
        z-index: 2;
      }

      .hero-v4 .hero-image-backdrop {
        position: absolute;
        inset: -12px;
        background: radial-gradient(circle at 60% 40%, rgba(7, 79, 174, 0.14), rgba(2, 132, 199, 0.08) 50%, transparent 70%);
        border-radius: calc(var(--radius-2xl) + 12px);
        filter: blur(28px);
        pointer-events: none;
        z-index: 0;
      }

      .hero-v4 .hero-graphic-card {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        min-height: 100%;
        display: flex;
        flex-direction: column;
        border-radius: var(--radius-2xl);
        overflow: hidden;
      }

      .hero-v4 .hero-graphic-card figure {
        margin: 0;
        padding: 0;
        position: relative;
        flex: 1;
        width: 100%;
        height: 100%;
        min-height: 100%;
        overflow: hidden;
      }

      .hero-v4 .hero-graphic-card img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
      }

      @media (max-width: 1200px) {
        .hero-v4 .hero-container-layout {
          gap: 36px;
        }
      }

      @media (max-width: 992px) {
        .hero-v4 {
          padding: 56px 0;
        }

        .hero-v4 .hero-container-layout {
          grid-template-columns: 1fr;
          gap: 36px;
        }

        .hero-v4 .hero-info {
          max-width: 100%;
        }

        .hero-v4 .hero-image-wrap {
          max-width: 680px;
          height: auto;
          min-height: auto;
          margin: 0 auto;
          width: 100%;
        }

        .hero-v4 .hero-graphic-card {
          height: auto;
          min-height: auto;
        }

        .hero-v4 .hero-graphic-card figure {
          height: auto;
          min-height: auto;
          aspect-ratio: 16 / 10;
        }
      }

      @media (max-width: 768px) {
        .hero-v4 {
          padding: 40px 0 44px;
        }

        .hero-v4 .hero-title {
          font-size: clamp(1.85rem, 5.2vw, 2.35rem);
          line-height: 1.18;
          margin-bottom: 16px;
        }

        .hero-v4 .hero-desc {
          font-size: 0.98rem;
          line-height: 1.6;
        }
      }

      @media (max-width: 576px) {
        .hero-v4 {
          padding: 32px 0 36px;
        }

        .hero-v4 .hero-title {
          font-size: clamp(1.65rem, 6.8vw, 2rem);
          line-height: 1.22;
        }

        .hero-v4 .hero-desc {
          font-size: 0.92rem;
          line-height: 1.55;
        }

        .hero-v4 .btn-group-actions {
          flex-direction: column;
          width: 100%;
          gap: 12px;
        }

        .hero-v4 .btn-group-actions .btn {
          width: 100%;
        }
      }

      @media (max-width: 380px) {
        .hero-v4 {
          padding: 26px 0 30px;
        }

        .hero-v4 .hero-title {
          font-size: 1.55rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .hero-v4 .hero-graphic-card,
        .hero-v4 .hero-graphic-card img,
        .hero-v4 .btn-arrow-icon {
          transition: none !important;
          transform: none !important;
          animation: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('careers_page.hero-v4-section');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'hero-v4-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // Empty link (or "#"): the button opens the site's enquiry popup
    $button = function ($textKey, $linkKey) use ($content, $get) {
        $text = $get($textKey);
        $link = trim(strip_tags((string) (array_key_exists($linkKey, $content) ? ($content[$linkKey] ?? '') : $get($linkKey))));

        return ['text' => $text, 'link' => $link, 'popup' => $link === '' || $link === '#'];
    };
    $primary = $button('primary_btn_text', 'primary_btn_link');
    $secondary = $button('secondary_btn_text', 'secondary_btn_link');
@endphp

<section class="hero hero-v4" id="{{ strip_tags($content['section_id'] ?? '') ?: 'home' }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid hero-container-layout">
        <div class="hero-info">
            @if(filled(strip_tags($get('badge'))))
            <div class="badge badge-hero">{!! $get('badge') !!}</div>
            @endif

            <h1 class="hero-title" id="{{ $uid }}-title">{!! $get('heading') !!}</h1>

            @if(filled(strip_tags($get('description'))))
            <p class="hero-desc">{!! $get('description') !!}</p>
            @endif

            <div class="btn-group-actions">
                @if(filled(strip_tags($primary['text'])))
                <a href="{{ $primary['popup'] ? '#' : $primary['link'] }}" class="btn btn-primary {{ $primary['popup'] ? 'openPopupBtn' : '' }}">
                    <span>{!! $primary['text'] !!}</span>
                    <svg class="icon--cc btn-arrow-icon" width="16" height="16" aria-hidden="true">
                        <use href="{{ $iconSprite }}#arrow-right-hero-stroke-rounded"></use>
                    </svg>
                </a>
                @endif

                @if(filled(strip_tags($secondary['text'])))
                <a href="{{ $secondary['popup'] ? '#' : $secondary['link'] }}" class="btn btn-secondary {{ $secondary['popup'] ? 'openPopupBtn' : '' }}">
                    <span>{!! $secondary['text'] !!}</span>
                </a>
                @endif
            </div>
        </div>

        <div class="hero-image-wrap">
            <div class="hero-image-backdrop" aria-hidden="true"></div>
            <div class="hero-graphic-card">
                <figure>
                    <img
                        src="{{ section_image($content['image'] ?? '', $defaults['image']) }}"
                        alt="{{ strip_tags($get('image_alt')) }}"
                        class="hero-graphic-img"
                        width="800"
                        height="500"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    />
                </figure>
            </div>
        </div>
    </div>
</section>
