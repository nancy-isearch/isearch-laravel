{{-- CTA conversion banner (v1): background image with gradient overlay, heading, text and one button. Converted from isearch-components common/cta-banner-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .cta-banner.cta-banner-v1 {
        position: relative;
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        overflow: hidden;
      }

      .cta-banner-v1 .cta-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.75) 0%, rgba(13, 77, 184, 0.75) 100%);
      }

      /* The site-wide .cta-banner styles put a second gradient on the overlay */
      .cta-banner-v1 .cta-overlay::before {
        content: none;
      }

      .cta-banner-v1 .container-fluid {
        position: relative;
        z-index: 2;
      }

      .cta-banner-v1 .clean-section-head {
        position: relative;
        z-index: 2;
        margin-bottom: 0;
        color: var(--color-white, #ffffff);
      }

      .cta-banner-v1 .clean-section-head .section-title {
        color: #ffffff !important;
        max-width: 25ch;
        margin-inline: auto;
        text-wrap: balance;
      }

      .cta-banner-v1 .ac {
        color: rgba(255, 255, 255, 0.75) !important;
      }

      .cta-banner-v1 .cta-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 16px;
      }

      .cta-banner-v1 .btn {
        touch-action: manipulation;
      }

      @media (max-width: 768px) {
        .cta-banner-v1 .cta-actions {
          justify-content: start;
        }
        .cta-banner-v1 .clean-section-head .section-title {
          margin-inline-start: 0;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .cta-banner-v1 .btn {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $uid = 'cta-banner-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $imageRaw = trim((string) ($content['bg_image'] ?? ''));
    $bgImage = match (true) {
        $imageRaw === '' => asset('assets/frontend/images/contact-bg.webp'),
        \Illuminate\Support\Str::startsWith($imageRaw, ['http://', 'https://']) => $imageRaw,
        \Illuminate\Support\Str::startsWith($imageRaw, ['/assets/', 'assets/', 'storage/', '/storage/']) => asset(ltrim($imageRaw, '/')),
        default => asset('storage/' . ltrim($imageRaw, '/')),
    };

    $btnText = $get('btn_text', 'Get Your Free Quote');
    // No link (or "#"): the button opens the site's enquiry popup
    $btnLink = trim(strip_tags((string) ($content['btn_link'] ?? '')));
    $opensPopup = $btnLink === '' || $btnLink === '#';
@endphp

<section class="section-clean cta-banner cta-banner-v1" id="{{ strip_tags($get('section_id', 'cta-banner')) }}" aria-labelledby="{{ $uid }}-title" style="background-image: url('{{ $bgImage }}');">
    <div class="cta-overlay" aria-hidden="true"></div>
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <h2 id="{{ $uid }}-title" class="section-title section-title-white">
                {!! $get('heading', 'Ready to Grow <span class="ac">Your Online Visibility?</span>') !!}
            </h2>
            <p class="section-desc section-desc-white">
                {!! $get('description', 'Your competitors are already earning valuable mentions. Don\'t let your website stay invisible.') !!}
            </p>
            @if(filled(strip_tags($btnText)))
            <div class="cta-actions">
                @if($opensPopup)
                    <button type="button" class="btn btn-primary openPopupBtn" aria-label="{{ strip_tags($btnText) }}">{!! $btnText !!}</button>
                @else
                    <a href="{{ $btnLink }}" class="btn btn-primary">{!! $btnText !!}</a>
                @endif
            </div>
            @endif
        </div>
    </div>
</section>
