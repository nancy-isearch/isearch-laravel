{{-- Proven Process Steps (v1). Converted from link-building-process-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .sp-section {
        --sp-orb-size: clamp(74px, 8vw, 92px);
        --sp-gap: clamp(12px, 2vw, 24px);
        --sp-cols: 5;
        --sp-shadow-hover: 0 8px 32px rgba(13, 17, 23, 0.1);
        --sp-shadow-base: 0 2px 12px rgba(13, 17, 23, 0.07);
      }

      .sp-section .sp-track {
        display: grid;
        grid-template-columns: repeat(var(--sp-cols), 1fr);
        gap: var(--sp-gap);
        position: relative;
        list-style: none;
        padding: 0;
        margin: 0 auto;
        counter-reset: sp-step;
        max-width: 1280px;
      }

      /* Pure CSS Quantity Queries: Auto-detects item count (2 to 8) dynamically */
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(2)) { --sp-cols: 2; }
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(3)) { --sp-cols: 3; }
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(4)) { --sp-cols: 4; }
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(5)) { --sp-cols: 5; }
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(6)) { --sp-cols: 6; }
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(7)) { --sp-cols: 7; }
      .sp-section .sp-track:has(> .sp-step:first-child:nth-last-child(8)) { --sp-cols: 8; }

      /* Explicit modifier classes (Optional manual overrides) */
      .sp-section .sp-track-2 { --sp-cols: 2 !important; }
      .sp-section .sp-track-3 { --sp-cols: 3 !important; }
      .sp-section .sp-track-4 { --sp-cols: 4 !important; }
      .sp-section .sp-track-5 { --sp-cols: 5 !important; }
      .sp-section .sp-track-6 { --sp-cols: 6 !important; }

      .sp-section .sp-step {
        text-align: center;
        padding: 0 10px;
        position: relative;
        touch-action: manipulation;
        counter-increment: sp-step;
      }

      /* Dynamic Connecting Line: Auto-connects from center of step (i) to step (i+1) */
      .sp-section .sp-step:not(:last-child)::after {
        content: "";
        position: absolute;
        top: calc(var(--sp-orb-size) / 2);
        left: 50%;
        width: calc(100% + var(--sp-gap));
        height: 2px;
        background: repeating-linear-gradient(90deg, var(--color-primary) 0 12px, transparent 12px 22px);
        z-index: 1;
        pointer-events: none;
      }

      .sp-section .sp-orb {
        width: var(--sp-orb-size);
        height: var(--sp-orb-size);
        border-radius: var(--radius-full);
        background: var(--color-white);
        border: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        position: relative;
        z-index: 2;
        transition: var(--transition-smooth);
        box-shadow: var(--sp-shadow-base);
        will-change: transform, background-color, border-color, box-shadow;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
      }

      .sp-section .sp-step:hover .sp-orb,
      .sp-section .sp-step:focus-within .sp-orb {
        background: var(--color-primary);
        border-color: var(--color-primary);
        box-shadow: 0 0 0 8px rgba(7, 79, 174, 0.14), var(--sp-shadow-hover);
        transform: scale(1.06);
      }

      .sp-section .sp-step:focus-within .sp-orb {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
      }

      .sp-section .sp-orb > svg.icon--cc {
        --cc-icon-size: clamp(24px, 3vw, 30px);
        width: var(--cc-icon-size);
        height: var(--cc-icon-size);
        color: var(--color-primary);
        transition: var(--transition-smooth);
      }

      .sp-section .sp-step:hover .sp-orb > svg.icon--cc,
      .sp-section .sp-step:focus-within .sp-orb > svg.icon--cc {
        color: var(--color-white);
      }

      /* Dynamic Auto-Numbered Badge: Pure CSS decimal-leading-zero counter (01, 02, 03...) */
      .sp-section .sp-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        width: 28px;
        height: 28px;
        border-radius: var(--radius-full);
        background: #e8eeff;
        color: var(--text-dark);
        font-size: 0.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        line-height: 1;
      }

      .sp-section .sp-badge::before {
        content: counter(sp-step, decimal-leading-zero);
        display: block;
      }

      .sp-section .sp-step h3 {
        font-family: var(--font-headings);
        font-size: clamp(0.95rem, 1vw + 0.4rem, 1.05rem);
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        line-height: 1.35;
      }

      .sp-section .sp-step p {
        font-family: var(--font-body);
        font-size: clamp(0.8rem, 0.5vw + 0.65rem, 0.875rem);
        color: var(--text-muted);
        line-height: 1.55;
        margin-bottom: 0;
      }

      @media (max-width: 1100px) {
        .sp-section .sp-track {
          grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) !important;
          gap: 2rem 1.5rem;
        }

        .sp-section .sp-step::after {
          display: none;
        }
      }

      @media (max-width: 768px) {
        .sp-section .sp-track {
          grid-template-columns: repeat(2, 1fr) !important;
          gap: 2rem 1rem;
        }
      }

      @media (max-width: 520px) {
        .clean-section-head {
          text-align: start;
        }

        .sp-section .sp-track {
          grid-template-columns: 1fr !important;
          gap: 1.5rem;
        }

        .sp-section .sp-step {
          text-align: start;
          display: flex;
          align-items: flex-start;
          gap: 16px;
        }

        .sp-section .sp-orb {
          margin: 0;
          flex-shrink: 0;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .sp-section .sp-orb,
        .sp-section .sp-orb > svg.icon--cc {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'lbp-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $steps = collect(!empty($content['steps']) ? $content['steps'] : [
            ['title' => 'Backlink Audit', 'description' => 'Your website, competitors and niche are.', 'icon' => 'audit-02-stroke-rounded'],
            ['title' => 'Link Building Strategy', 'description' => 'We create a personalized link-building plan.', 'icon' => 'strategy-stroke-rounded'],
            ['title' => 'Manual Outreach', 'description' => 'Our team connects with publishers, bloggers.', 'icon' => 'mail-01-stroke-rounded'],
            ['title' => 'Link Acquisition', 'description' => 'We evaluate opportunities based on authority.', 'icon' => 'link-01-stroke-rounded'],
            ['title' => 'Performance Tracking', 'description' => 'You receive clear reports with acquired backlinks.', 'icon' => 'chart-line-data-01-stroke-rounded'],
        ])
        ->filter(fn ($step) => filled(trim(strip_tags($step['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean section-clean--surface sp-section" id="{{ strip_tags($get('section_id', 'link-building-process')) }}" aria-labelledby="{{ $uid }}-title" itemscope itemtype="https://schema.org/HowTo">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $get('badge', 'How It Works') !!}</div>
            <h2 id="{{ $uid }}-title" class="section-title" itemprop="name">{!! $get('heading', 'Our Proven <span class="ac">Link Building Process</span>') !!}</h2>
            <p class="section-desc" itemprop="description">
                {!! $get('description', 'We follow a strategic link-building process to earn quality backlinks that improve your website authority and organic visibility.') !!}
            </p>
        </div>

        {{-- The CSS auto-detects 2-8 steps for the column count and numbers the badges --}}
        <ol class="sp-track" role="list">
            @foreach($steps as $index => $step)
            <li class="sp-step" role="listitem" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                <meta itemprop="position" content="{{ $index + 1 }}" />
                <div class="sp-orb" aria-hidden="true">
                    <svg class="icon--cc" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <use href="{{ $iconSprite }}#{{ icon_id($step['icon'] ?? '') }}"></use>
                    </svg>
                    <span class="sp-badge"></span>
                </div>
                <div class="sp-text-wrap">
                    <h3 itemprop="name">{!! $step['title'] !!}</h3>
                    @if(filled($step['description'] ?? null))
                        <p itemprop="text">{!! $step['description'] !!}</p>
                    @endif
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>
