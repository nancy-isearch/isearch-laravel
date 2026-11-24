{{-- Why Choose Us (v4): heading on the left, tall photo on the right, overlapping strip of numbered cards (the 2nd card is the dark photo card). Converted from isearch-components services/why-choose-us-v4.html; content comes from the page builder ($content), falling back to config/careers_page.php. --}}
<style>
      .why-trust-section {
        background: radial-gradient(
          ellipse at 50% 15%,
          rgba(232, 242, 255, 0.7) 0%,
          rgba(243, 247, 255, 0.5) 30%,
          var(--bg-secondary, #f8fafc) 60%,
          #ffffff 100%
        );
        position: relative;
        padding-block: clamp(4rem, 7vw, 6.5rem);
        overflow: visible;
      }

      .why-trust-section .why-master-wrap {
        position: relative;
        width: 100%;
      }

      .why-trust-section .why-hero-content {
        width: 45%;
        max-width: 530px;
        margin-bottom: 52px;
        position: relative;
        z-index: 2;
      }

      .why-trust-section .why-hero-media {
        position: absolute;
        top: 0;
        right: 0;
        width: 53%;
        bottom: 0;
        z-index: 1;
      }

      .why-trust-section .why-hero-image-wrap {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.12);
        background-color: #e2e8f0;
      }

      .why-trust-section .why-hero-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 20%;
        display: block;
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .why-trust-section .why-hero-image-wrap:hover .why-hero-img {
        transform: scale(1.02);
      }

      .why-trust-section .why-cards-strip-wrap {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: 96%;
        margin-right: auto;
      }

      .why-trust-section .why-cards-strip {
        display: grid;
        grid-template-columns: 1fr 1.04fr 1fr;
        align-items: stretch;
        position: relative;
        background: #ffffff;
        border-radius: 24px;
        box-shadow:
          0 22px 50px -15px rgba(15, 23, 42, 0.1),
          0 0 0 1px rgba(15, 23, 42, 0.05);
      }

      .why-trust-section .why-feature-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 38px 34px 34px 34px;
        position: relative;
        min-height: 236px;
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease;
        touch-action: manipulation;
      }

      .why-trust-section .why-card-light {
        background-color: #ffffff;
      }

      .why-trust-section .why-card-first {
        border-radius: 24px 0 0 24px;
      }

      .why-trust-section .why-card-last {
        border-radius: 0 24px 24px 0;
      }

      /* Featured dark photo card (2nd card) */
      .why-trust-section .why-card-featured {
        margin: 0;
        border-radius: 20px;
        z-index: 2;
        background:
          linear-gradient(180deg, rgba(15, 30, 44, 0.78) 0%, rgba(13, 27, 42, 0.92) 100%),
          var(--why-featured-bg, none) center / cover no-repeat;
        background-color: #0d1b2a;
        box-shadow:
          0 22px 45px -12px rgba(15, 23, 42, 0.4),
          0 0 0 1px rgba(255, 255, 255, 0.08);
        padding: 46px 34px 42px 34px;
      }

      .why-trust-section .why-card-featured:hover {
        transform: translateY(-4px);
        box-shadow:
          0 26px 52px -12px rgba(15, 23, 42, 0.45),
          0 0 0 1px rgba(255, 255, 255, 0.14);
      }

      .why-trust-section .why-card-light:hover .why-card-title {
        color: var(--color-primary, #074fae);
      }

      .why-trust-section .why-card-num {
        font-family: var(--font-headings);
        font-size: 1.5rem;
        font-weight: 600;
        color: #94a3b8;
        line-height: 1;
        margin-bottom: 38px;
        letter-spacing: -0.02em;
      }

      .why-trust-section .why-card-num-accent {
        color: #fbbf24;
      }

      .why-trust-section .why-card-content {
        display: flex;
        flex-direction: column;
        padding-top: 24px;
      }

      .why-trust-section .why-card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-dark, #0f172a);
        line-height: 1.32;
        margin-bottom: 12px;
        letter-spacing: -0.015em;
        transition: color 0.2s ease;
      }

      .why-trust-section .why-card-featured .why-card-title {
        color: #ffffff;
      }

      .why-trust-section .why-card-desc {
        font-size: 0.94rem;
        color: var(--text-muted, #64748b);
        line-height: 1.62;
        margin: 0;
        font-weight: 400;
      }

      .why-trust-section .why-card-featured .why-card-desc {
        color: rgba(241, 245, 249, 0.88);
      }

      @media (max-width: 1199px) {
        .why-trust-section .why-hero-content {
          width: 48%;
        }

        .why-trust-section .why-hero-media {
          width: 50%;
        }

        .why-trust-section .why-cards-strip-wrap {
          max-width: 95%;
        }

        .why-trust-section .why-feature-card {
          padding: 34px 26px 30px 26px;
        }

        .why-trust-section .why-card-featured {
          padding: 44px 28px 38px 28px;
        }
      }

      @media (max-width: 991px) {
        .why-trust-section .why-master-wrap {
          display: flex;
          flex-direction: column;
        }

        .why-trust-section .why-hero-content {
          width: 100%;
          max-width: 100%;
          margin-bottom: 30px;
        }

        .why-trust-section .why-hero-content .section-desc {
          max-width: 100%;
        }

        .why-trust-section .why-hero-media {
          position: static;
          width: 100%;
          height: 380px;
          margin-bottom: 34px;
        }

        .why-trust-section .why-cards-strip-wrap {
          max-width: 100%;
          margin-top: 0;
        }

        .why-trust-section .why-cards-strip {
          grid-template-columns: 1fr !important;
          background: transparent;
          box-shadow: none;
          gap: 20px;
        }

        .why-trust-section .why-feature-card {
          border-radius: 20px !important;
          box-shadow: none;
          padding: 32px 28px;
          min-height: auto;
        }

        .why-trust-section .why-card-featured {
          margin: 0;
          box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.32);
          padding: 36px 28px;
        }

        .why-trust-section .why-card-num {
          margin-bottom: 22px;
        }
      }

      @media (max-width: 576px) {
        .why-trust-section .why-hero-media {
          height: 260px;
          margin-bottom: 26px;
        }

        .why-trust-section .why-hero-image-wrap {
          border-radius: 18px;
        }

        .why-trust-section .why-feature-card {
          padding: 26px 20px;
        }

        .why-trust-section .why-card-title {
          font-size: 1.15rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .why-trust-section .why-hero-img,
        .why-trust-section .why-card-featured {
          transform: none !important;
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('careers_page.why-choose-us-v4-section');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];
    $uid = 'why-us-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $cards = collect(!empty($content['cards']) ? $content['cards'] : $defaults['cards'])
        ->filter(fn ($card) => filled(trim(strip_tags($card['title'] ?? ''))))
        ->values();
    $lastIndex = $cards->count() - 1;

    // The original design is 3 cards (middle one wider); any other count gets equal columns
    $columns = $cards->count() === 3 ? null : 'repeat(' . max(1, $cards->count()) . ', 1fr)';
    $featuredBg = section_image($content['featured_image'] ?? '', $defaults['featured_image']);
@endphp

<section class="section-clean why-trust-section" id="{{ strip_tags($content['section_id'] ?? '') ?: 'why-us' }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="why-master-wrap">
            <div class="why-hero-content">
                @if(filled(strip_tags($get('badge'))))
                <span class="badge badge-primary">{!! $get('badge') !!}</span>
                @endif
                <h2 id="{{ $uid }}-title" class="section-title">{!! $get('heading') !!}</h2>
                @if(filled(strip_tags($get('description'))))
                <p class="section-desc">{!! $get('description') !!}</p>
                @endif
            </div>

            <div class="why-hero-media" aria-hidden="true">
                <div class="why-hero-image-wrap">
                    <img
                        src="{{ section_image($content['image'] ?? '', $defaults['image']) }}"
                        alt=""
                        class="why-hero-img"
                        width="760"
                        height="520"
                        loading="lazy"
                        decoding="async"
                    />
                </div>
            </div>

            <div class="why-cards-strip-wrap">
                <div class="why-cards-strip" role="list" @if($columns) style="grid-template-columns: {{ $columns }};" @endif>
                    @foreach($cards as $index => $card)
                    @php($featured = $index === 1)
                    <article
                        class="why-feature-card {{ $featured ? 'why-card-dark why-card-featured' : 'why-card-light' }} {{ !$featured && $index === 0 ? 'why-card-first' : '' }} {{ !$featured && $index === $lastIndex ? 'why-card-last' : '' }}"
                        role="listitem"
                        @if($featured) style="--why-featured-bg: url('{{ $featuredBg }}');" @endif
                    >
                        <div class="why-card-num {{ $featured ? 'why-card-num-accent' : '' }}">{{ sprintf('%02d', $index + 1) }}</div>
                        <div class="why-card-content">
                            <h3 class="card-title why-card-title">{!! $card['title'] !!}</h3>
                            @if(filled(strip_tags($card['description'] ?? '')))
                            <p class="card-desc why-card-desc">{!! $card['description'] !!}</p>
                            @endif
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
