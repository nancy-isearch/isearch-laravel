{{-- Why Choose Us - numbered editorial grid (v3). Converted from why-choose-us-v3.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ══════════════════════════════════════════════════════════
         WHY CHOOSE US EDITORIAL GRID (Version 3)
         Dynamic, re-usable light-theme divider grid layout.
         Scoped styles strictly for grid borders & number accent bar.
         All typography, headings, badges, and utils use lib/global.css.
         ══════════════════════════════════════════════════════════ */

      .sec-healthcare-choose {
        overflow: hidden;
      }

      /* Editorial Divider Grid (3 Columns with hairline borders) */
      .sec-healthcare-choose .hc-editorial-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        border-top: 1px solid var(--border-light);
        border-bottom: 1px solid var(--border-light);
      }

      /* Editorial Item Cell */
      .sec-healthcare-choose .hc-editorial-item {
        position: relative;
        padding: clamp(32px, 3.5vw, 48px) clamp(24px, 2.5vw, 36px);
        border-right: 1px solid var(--border-light);
        border-bottom: 1px solid var(--border-light);
        display: flex;
        flex-direction: column;
        background-color: transparent;
        transition: background-color 0.25s ease, box-shadow 0.25s ease;
      }

      .sec-healthcare-choose .hc-editorial-item:hover {
        background-color: var(--color-white);
      }

      /* Outer boundary border removals on desktop (3 columns) */
      .sec-healthcare-choose .hc-editorial-item:nth-of-type(3n) {
        border-right: none;
      }

      .sec-healthcare-choose .hc-editorial-item:nth-of-type(n+4) {
        border-bottom: none;
      }

      /* Number with interactive accent underline bar */
      .sec-healthcare-choose .hc-editorial-num {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        margin-bottom: var(--space-6);
      }

      .sec-healthcare-choose .hc-editorial-num > span:first-child {
        font-family: var(--font-headings);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--color-primary);
        letter-spacing: 0.04em;
        line-height: 1.2;
      }

      .sec-healthcare-choose .hc-editorial-num .hc-num-bar {
        display: block;
        width: 20px;
        height: 2.5px;
        background-color: var(--color-primary);
        margin-top: 6px;
        border-radius: var(--radius-xs);
        transition: width 0.3s ease;
      }

      .sec-healthcare-choose .hc-editorial-item:hover .hc-num-bar {
        width: 32px;
      }

      /* Editorial Title */
      .sec-healthcare-choose .hc-editorial-title {
        font-size: clamp(1.15rem, 1.4vw, 1.3rem);
        line-height: 1.35;
        color: var(--text-dark);
        margin-bottom: var(--space-3);
        font-weight: 400;
        letter-spacing: -0.01em;
      }

      .sec-healthcare-choose .hc-editorial-title strong {
        font-weight: 700;
        color: var(--text-dark);
      }

      /* Editorial Description */
      .sec-healthcare-choose .hc-editorial-desc {
        font-size: 0.9375rem;
        line-height: 1.65;
        color: var(--text-muted);
        margin-bottom: 0;
        font-weight: 400;
      }

      /* ══════════════════════════════════════════════════════════
         Responsive Layout Rules
         ══════════════════════════════════════════════════════════ */
      @media (max-width: 991px) {
        .sec-healthcare-choose .hc-editorial-grid {
          grid-template-columns: repeat(2, 1fr);
        }

        .sec-healthcare-choose .hc-editorial-item {
          padding: 34px 24px;
          border-right: 1px solid var(--border-light) !important;
          border-bottom: 1px solid var(--border-light) !important;
        }

        .sec-healthcare-choose .hc-editorial-item:nth-of-type(2n) {
          border-right: none !important;
        }
      }

      @media (max-width: 640px) {
        .sec-healthcare-choose .hc-editorial-grid {
          grid-template-columns: 1fr;
        }

        .sec-healthcare-choose .hc-editorial-item {
          padding: 26px 18px;
          border-right: none !important;
          border-bottom: 1px solid var(--border-light) !important;
        }

        .sec-healthcare-choose .hc-editorial-item:last-of-type {
          border-bottom: none !important;
        }

        .sec-healthcare-choose .hc-editorial-title {
          font-size: 1.15rem;
        }

        .sec-healthcare-choose .hc-editorial-desc {
          font-size: 0.875rem;
        }
      }

      /* ══════════════════════════════════════════════════════════
         Accessibility: Reduced Motion
         ══════════════════════════════════════════════════════════ */
      @media (prefers-reduced-motion: reduce) {
        .sec-healthcare-choose .hc-editorial-item,
        .sec-healthcare-choose .hc-num-bar {
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $uid = 'wu3-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $items = collect(!empty($content['items']) ? $content['items'] : [
            ['title' => 'Healthcare-Native <strong>Expertise</strong>', 'description' => 'Dedicated team with deep understanding of patient psychology, clinical specialties, and medical compliance.'],
            ['title' => 'Full-Funnel <strong>Patient Journeys</strong>', 'description' => 'We align medical SEO, paid ads, and patient communication to confirmed appointments &mdash; not empty traffic.'],
            ['title' => 'Transparent <strong>Practice Reporting</strong>', 'description' => 'Live dashboards with cost-per-patient, consultation volume, and channel ROI. Complete transparency always.'],
            ['title' => 'Clinical <strong>Search Authority</strong>', 'description' => 'Specialized YMYL and medical E-E-A-T architecture built to outrank health aggregators and build clinical prestige.'],
            ['title' => 'Dedicated <strong>Healthcare Pod</strong>', 'description' => 'Senior healthcare strategist, medical content specialist, and HIPAA-compliant performance lead on every account.'],
            ['title' => 'Proven <strong>Clinical Scale</strong>', 'description' => '200+ healthcare brands from private specialty clinics and diagnostic centers to multi-specialty hospital chains.'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean section-clean--surface sec-healthcare-choose" id="{{ strip_tags($get('section_id', 'why-healthcare-advantage')) }}" aria-labelledby="{{ $uid }}-heading">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <span class="badge badge-primary">{!! $get('badge', 'Why iSearch Solution') !!}</span>
            <h2 id="{{ $uid }}-heading" class="section-title">
                {!! $get('heading', 'Why Healthcare Providers <span class="ac">Choose Us</span>') !!}
            </h2>
            <p class="section-desc">
                {!! $get('description', 'What makes iSearch Solution the trusted growth partner for healthcare institutions over generic marketing agencies.') !!}
            </p>
        </div>

        <ul class="hc-editorial-grid list-unstyled mb-0" role="list">
            @foreach($items as $index => $item)
            <li class="hc-editorial-item" role="listitem">
                <article itemscope itemtype="https://schema.org/Thing">
                    <div class="hc-editorial-num" aria-hidden="true">
                        <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="hc-num-bar"></span>
                    </div>
                    <h3 class="card-title hc-editorial-title" itemprop="name">
                        {!! $item['title'] !!}
                    </h3>
                    @if(filled($item['description'] ?? null))
                        <p class="card-desc hc-editorial-desc" itemprop="description">
                            {!! $item['description'] !!}
                        </p>
                    @endif
                </article>
            </li>
            @endforeach
        </ul>
    </div>
</section>
