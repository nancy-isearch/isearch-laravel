{{-- How We Work (v1): staggered "wave" of step cards in light / dark / blue styles. Converted from isearch-components process/work-framework-v1.html; content comes from the page builder ($content), falling back to config/careers_page.php. --}}
<style>
      .work-framework-section {
        position: relative;
        overflow: visible;
      }

      .work-framework-section .work-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: clamp(16px, 2vw, 24px);
        align-items: start;
        padding-bottom: 70px;
      }

      .work-framework-section .work-card {
        min-height: 440px;
        border-radius: 26px;
        padding: 34px 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition:
          transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
          box-shadow 0.35s ease;
        touch-action: manipulation;
      }

      /* Desktop staggered vertical wave offsets */
      .work-framework-section .work-card-stagger-1 { transform: translateY(0); }
      .work-framework-section .work-card-stagger-2 { transform: translateY(38px); }
      .work-framework-section .work-card-stagger-3 { transform: translateY(76px); }
      .work-framework-section .work-card-stagger-4 { transform: translateY(18px); }

      .work-framework-section .work-card-stagger-1:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
      }

      .work-framework-section .work-card-stagger-2:hover {
        transform: translateY(30px);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
      }

      .work-framework-section .work-card-stagger-3:hover {
        transform: translateY(68px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
      }

      .work-framework-section .work-card-stagger-4:hover {
        transform: translateY(10px);
        box-shadow: 0 24px 48px rgba(2, 115, 212, 0.35);
      }

      /* Light slate card */
      .work-framework-section .work-card-light {
        background-color: #f1f3f6;
        color: var(--text-dark, #0f172a);
        border: 1px solid rgba(226, 232, 240, 0.8);
      }

      .work-framework-section .work-card-light .work-card-badge {
        border: 1.5px solid #0f172a;
        color: #0f172a;
      }

      .work-framework-section .work-card-light .work-card-title {
        color: #0f172a;
      }

      .work-framework-section .work-card-light .work-card-desc {
        color: var(--text-muted, #64748b);
      }

      /* Dark card */
      .work-framework-section .work-card-dark {
        background-color: #090a0d;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.08);
      }

      .work-framework-section .work-card-dark .work-card-badge {
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
      }

      .work-framework-section .work-card-dark .work-card-title {
        color: #ffffff;
      }

      .work-framework-section .work-card-dark .work-card-desc {
        color: rgba(255, 255, 255, 0.72);
      }

      /* Brand blue card */
      .work-framework-section .work-card-blue {
        background: linear-gradient(145deg, #0284c7 0%, var(--color-primary, #074fae) 100%);
        color: #ffffff;
        box-shadow: 0 10px 30px rgba(7, 79, 174, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.15);
      }

      .work-framework-section .work-card-blue .work-card-badge {
        border: 1.5px solid rgba(255, 255, 255, 0.65);
        color: #ffffff;
      }

      .work-framework-section .work-card-blue .work-card-title {
        color: #ffffff;
      }

      .work-framework-section .work-card-blue .work-card-desc {
        color: rgba(255, 255, 255, 0.9);
      }

      .work-framework-section .work-card-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 16px;
        border-radius: var(--radius-full);
        font-family: var(--font-headings);
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        width: fit-content;
        line-height: 1.2;
      }

      .work-framework-section .work-card-bottom {
        margin-top: 60px;
      }

      .work-framework-section .work-card-icon {
        margin-bottom: 22px;
        display: block;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
      }

      .work-framework-section .work-card-light .work-card-icon {
        color: var(--color-primary, #074fae);
      }

      .work-framework-section .work-card-dark .work-card-icon,
      .work-framework-section .work-card-blue .work-card-icon {
        color: #ffffff;
      }

      .work-framework-section .work-card-title {
        font-size: clamp(1.4rem, 2vw, 1.75rem);
        font-weight: 600;
        line-height: 1.15;
        letter-spacing: -0.02em;
        margin-bottom: 14px;
      }

      .work-framework-section .work-card-desc {
        font-size: 0.92rem;
        line-height: 1.55;
        font-weight: 400;
        margin: 0;
      }

      @media (max-width: 1080px) {
        .work-framework-section .work-cards-grid {
          grid-template-columns: repeat(2, 1fr);
          gap: 24px;
          padding-bottom: 30px;
        }

        .work-framework-section .work-card {
          min-height: 380px;
        }

        .work-framework-section .work-card-stagger-1 { transform: translateY(0); }
        .work-framework-section .work-card-stagger-2 { transform: translateY(24px); }
        .work-framework-section .work-card-stagger-3 { transform: translateY(0); }
        .work-framework-section .work-card-stagger-4 { transform: translateY(24px); }

        .work-framework-section .work-card-stagger-1:hover { transform: translateY(-6px); }
        .work-framework-section .work-card-stagger-2:hover { transform: translateY(18px); }
        .work-framework-section .work-card-stagger-3:hover { transform: translateY(-6px); }
        .work-framework-section .work-card-stagger-4:hover { transform: translateY(18px); }
      }

      @media (max-width: 640px) {
        .work-framework-section .work-cards-grid {
          grid-template-columns: 1fr;
          gap: 18px;
          margin-top: 36px;
          padding-bottom: 0;
        }

        .work-framework-section .work-card {
          min-height: auto;
          padding: 28px 22px;
          transform: none !important;
        }

        .work-framework-section .work-card:hover {
          transform: translateY(-4px) !important;
        }

        .work-framework-section .work-card-bottom {
          margin-top: 40px;
        }

        .work-framework-section .work-card-title {
          font-size: 1.45rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .work-framework-section .work-card {
          transform: none !important;
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('careers_page.work-framework-v1-section');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'work-framework-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // Card colour: light / dark / blue (anything else = light)
    $style = fn ($raw) => in_array($value = strtolower(trim(strip_tags((string) $raw))), ['light', 'dark', 'blue'], true) ? $value : 'light';

    $steps = collect(!empty($content['steps']) ? $content['steps'] : $defaults['steps'])
        ->filter(fn ($step) => filled(trim(strip_tags($step['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean work-framework-section" id="{{ strip_tags($content['section_id'] ?? '') ?: 'culture' }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            @if(filled(strip_tags($get('badge'))))
            <span class="badge badge-primary">{!! $get('badge') !!}</span>
            @endif
            <h2 id="{{ $uid }}-title" class="section-title">{!! $get('heading') !!}</h2>
            @if(filled(strip_tags($get('description'))))
            <p class="section-desc">{!! $get('description') !!}</p>
            @endif
        </div>

        <div class="work-cards-grid" role="list">
            @foreach($steps as $step)
            <article class="work-card work-card-{{ $style($step['style'] ?? '') }} work-card-stagger-{{ ($loop->index % 4) + 1 }}" role="listitem">
                @if(filled(strip_tags($step['badge'] ?? '')))
                <div class="work-card-badge">{!! $step['badge'] !!}</div>
                @endif
                <div class="work-card-bottom">
                    <svg class="work-card-icon" width="36" height="36" aria-hidden="true">
                        <use href="{{ $iconSprite }}#{{ icon_id($step['icon'] ?? '', 'rocket-launch-01-stroke-rounded') }}"></use>
                    </svg>
                    <h3 class="card-title work-card-title">{!! $step['title'] !!}</h3>
                    @if(filled(strip_tags($step['description'] ?? '')))
                    <p class="card-desc work-card-desc">{!! $step['description'] !!}</p>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
