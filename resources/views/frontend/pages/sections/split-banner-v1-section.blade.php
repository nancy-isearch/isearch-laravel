{{-- Split banner (v1): two full-width clickable photo cards side by side (coral "About Us" + blue "Contact" overlays). Converted from isearch-components common/split-banner-v1.html; content comes from the page builder ($content), falling back to config/careers_page.php. --}}
<style>
      .split-exploration-section {
        width: 100%;
        overflow: hidden;
        position: relative;
        background-color: var(--color-secondary, #0b2447);
        padding: 0 !important;
      }

      .split-exploration-section .split-exploration-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
        margin: 0;
        padding: 0;
      }

      .split-exploration-section .split-banner-card {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        min-height: 380px;
        padding: clamp(48px, 6vw, 76px) clamp(28px, 5vw, 68px);
        text-decoration: none !important;
        overflow: hidden;
        color: #ffffff !important;
        touch-action: manipulation;
      }

      .split-exploration-section .split-banner-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        transition: transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 1;
        will-change: transform;
      }

      /* Left card: coral to magenta overlay */
      .split-exploration-section .split-banner-about::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(105deg, rgba(244, 63, 94, 0.88) 0%, rgba(136, 19, 55, 0.88) 100%);
        z-index: 2;
        transition: opacity 0.4s ease;
      }

      /* Right card: cyan to purple overlay */
      .split-exploration-section .split-banner-contact::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(105deg, rgba(0, 150, 245, 0.88) 0%, rgba(120, 50, 200, 0.85) 100%);
        z-index: 2;
        transition: opacity 0.4s ease;
      }

      .split-exploration-section .split-banner-content {
        position: relative;
        z-index: 3;
        max-width: 520px;
      }

      .split-exploration-section .split-banner-title {
        font-family: var(--font-headings);
        font-size: clamp(2.2rem, 3.6vw, 3rem);
        font-weight: 600;
        color: #ffffff !important;
        line-height: 1.12;
        letter-spacing: -0.025em;
        margin-bottom: 16px;
        transition: transform 0.35s ease;
      }

      .split-exploration-section .split-banner-desc {
        font-family: var(--font-body);
        font-size: clamp(0.95rem, 1.2vw, 1.08rem);
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.94) !important;
        font-weight: 400;
        margin: 0;
        max-width: 460px;
      }

      .split-exploration-section .split-banner-card:hover .split-banner-bg {
        transform: scale(1.05);
      }

      .split-exploration-section .split-banner-card:hover .split-banner-title {
        transform: translateY(-2px);
      }

      .split-exploration-section .split-banner-card:hover::before {
        opacity: 0.94;
      }

      .split-exploration-section .split-banner-card:focus-visible {
        outline: 3px solid #ffffff;
        outline-offset: -3px;
        z-index: 4;
      }

      @media (max-width: 991px) {
        .split-exploration-section .split-exploration-grid {
          grid-template-columns: 1fr;
        }

        .split-exploration-section .split-banner-card {
          min-height: 300px;
          padding: 54px 36px;
        }

        .split-exploration-section .split-banner-title {
          font-size: 2.3rem;
        }

        .split-exploration-section .split-banner-desc {
          font-size: 1rem;
        }
      }

      @media (max-width: 576px) {
        .split-exploration-section .split-banner-card {
          min-height: 250px;
          padding: 42px 22px;
        }

        .split-exploration-section .split-banner-title {
          font-size: 1.95rem;
          margin-bottom: 12px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .split-exploration-section .split-banner-bg,
        .split-exploration-section .split-banner-title {
          transform: none !important;
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('careers_page.split-banner-v1-section');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];

    $cards = collect(['left' => 'split-banner-about', 'right' => 'split-banner-contact'])
        ->map(fn ($class, $side) => [
            'class'       => $class,
            'title'       => $get($side . '_title'),
            'description' => $get($side . '_description'),
            'link'        => trim(strip_tags((string) $get($side . '_link'))),
            'image'       => section_image($content[$side . '_image'] ?? '', $defaults[$side . '_image']),
        ])
        ->filter(fn ($card) => filled(strip_tags($card['title'])));
@endphp

<section class="split-exploration-section p-0" aria-label="{{ $cards->map(fn ($card) => strip_tags($card['title']))->implode(' and ') }}">
    <div class="split-exploration-grid" role="list" @if($cards->count() === 1) style="grid-template-columns: 1fr;" @endif>
        @foreach($cards as $card)
        <a href="{{ $card['link'] ?: '#' }}" class="split-banner-card {{ $card['class'] }}" role="listitem">
            <div class="split-banner-bg" style="background-image: url('{{ $card['image'] }}')" aria-hidden="true"></div>
            <div class="split-banner-content">
                <h2 class="card-title split-banner-title">{!! $card['title'] !!}</h2>
                @if(filled(strip_tags($card['description'])))
                <p class="card-desc split-banner-desc">{!! $card['description'] !!}</p>
                @endif
            </div>
        </a>
        @endforeach
    </div>
</section>
