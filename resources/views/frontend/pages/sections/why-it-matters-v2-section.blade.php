{{-- Why It Matters - sticky heading + tagged item list (v2). Converted from why-it-matters-v2.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* Section Shell & Offset */
      .section-why-matters {
        position: relative;
        overflow: visible;
        scroll-margin-top: 85px;
      }

      /* Editorial Split Grid Layout */
      .why-matters-grid {
        display: grid;
        grid-template-columns: 520px 1fr;
        gap: clamp(40px, 4.5vw, 64px);
        align-items: start;
        max-width: 1320px;
        margin-inline: auto;
      }

      /* Left Sticky Column */
      .why-matters-sticky-col {
        position: -webkit-sticky;
        position: sticky;
        top: clamp(24px, 5vw, 100px);
        align-self: flex-start;
        z-index: 10;
      }

      /* Right Editorial Items Stack */
      .why-matters-list {
        display: flex;
        flex-direction: column;
      }

      /* Individual Editorial Item (Semantic li) */
      .why-matters-item {
        padding: 36px 0;
        border-bottom: 1px solid var(--border-light);
        transition: var(--transition-smooth);
      }

      .why-matters-item:first-child {
        padding-top: 0;
      }

      .why-matters-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
      }

      /* Category Tags & Meta Information Strip */
      .why-item-tags-row {
        display: flex;
        align-items: center;
        gap: var(--space-3);
        margin-bottom: var(--space-3);
        flex-wrap: wrap;
      }

      .why-item-tags-row .badge {
        letter-spacing: 0.06em;
      }

      .why-item-meta {
        font-family: var(--font-body);
        font-size: var(--font-size-meta);
        font-weight: 600;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 0.08em;
      }

      /* Item Heading & Content */
      .why-item-title {
        color: var(--text-dark);
        line-height: 1.2;
        margin-bottom: var(--space-2);
        letter-spacing: -0.015em;
      }

      .why-item-desc {
        font-size: var(--font-size-body);
        line-height: 1.6;
        color: var(--text-muted);
        margin-bottom: var(--space-5);
        max-width: 680px;
      }

      /* Action Button Enhancement (Extending .btn .btn-outline .btn-sm) */
      .why-item-btn {
        letter-spacing: 0.06em;
        padding: 7px 18px;
        touch-action: manipulation;
      }

      .why-item-btn svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        stroke-width: 2.5;
        transition: transform 0.25s ease;
      }

      .why-item-btn:hover {
        background: var(--color-primary);
        border-color: var(--color-primary);
        color: var(--color-white) !important;
        box-shadow: var(--shadow-glow-primary);
      }

      .why-item-btn:hover svg {
        transform: translate(2px, -2px);
      }

      .why-item-btn:focus-visible {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
      }

      /* Responsive Rules */
      @media (max-width: 1199px) {
        .why-matters-grid {
          grid-template-columns: 420px 1fr;
          gap: 36px;
        }
      }

      @media (max-width: 991px) {
        .why-matters-grid {
          grid-template-columns: 1fr;
          gap: 36px;
        }

        .why-matters-sticky-col {
          position: static;
          top: auto;
        }

        .why-matters-sticky-col .section-desc {
          margin-bottom: 24px;
        }

        .why-matters-item:first-child {
          padding-top: 24px;
          border-top: 1px solid var(--border-light);
        }
      }

      /* Accessibility: Reduced Motion */
      @media (prefers-reduced-motion: reduce) {
        .why-item-btn,
        .why-item-btn svg {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'wim2-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // Tag badge colours available in global.css (.badge-<colour>); items without one cycle through the list
    $tagColors = ['cyan', 'danger', 'success', 'purple', 'primary', 'warning'];
    $itemBtnText = $get('item_btn_text', 'View Impact');

    $items = collect(!empty($content['items']) ? $content['items'] : [
            ['tag' => 'Compliance &amp; Trust', 'tag_color' => 'cyan', 'meta' => 'HIPAA • E-E-A-T Standard', 'title' => 'Clinical Trust &amp; Medical Compliance', 'description' => 'HIPAA-aligned strategies and medical E-E-A-T authority that build patient trust, meet healthcare regulatory standards, and significantly boost confirmed clinical consultations.', 'link' => '#all-services-grid'],
            ['tag' => 'Patient Acquisition', 'tag_color' => 'danger', 'meta' => 'High-Intent Search', 'title' => 'High-Intent Patient Acquisition', 'description' => 'Precision targeting and localized medical search optimization that eliminate ad spend waste, securing prospective patients searching for specialist and elective procedures.', 'link' => '#all-services-grid'],
            ['tag' => 'Conversion Journeys', 'tag_color' => 'success', 'meta' => 'Zero Friction Booking', 'title' => 'Frictionless Patient Conversion', 'description' => 'Streamlined appointment scheduling, mobile booking pathways, and automated inquiry funnels engineered to remove friction and convert online visitors into actual clinic appointments.', 'link' => '#all-services-grid'],
            ['tag' => 'Reputation &amp; Care', 'tag_color' => 'purple', 'meta' => '5-Star Local Standing', 'title' => 'Proactive Reputation &amp; Provider Authority', 'description' => 'Over 75% of patients evaluate physician reviews before scheduling. We automate patient feedback workflows, optimize medical profiles, and safeguard your clinical practice\'s market reputation.', 'link' => '#all-services-grid'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['title'] ?? ''))))
        ->values();

    $btnText = $get('btn_text', 'Get Started');
    $btnLink = trim(strip_tags($content['btn_link'] ?? ''));
@endphp

<section class="section-clean section-clean--white section-why-matters" id="{{ strip_tags($get('section_id', 'why-it-matters')) }}" aria-labelledby="{{ $uid }}-heading">
    <div class="container-fluid">
        <div class="why-matters-grid">
            <div class="why-matters-sticky-col">
                <div class="badge badge-primary">{!! $get('badge', 'Why It Matters') !!}</div>
                <h2 id="{{ $uid }}-heading" class="section-title">
                    {!! $get('heading', 'Why Digital Excellence <span class="ac">Matters for Healthcare</span>') !!}
                </h2>
                <p class="section-desc">
                    {!! $get('description', 'In a trust-critical medical landscape, patient confidence and clinical authority dictate growth. Here is why a specialized digital strategy is vital for healthcare providers.') !!}
                </p>
                @if(filled(trim(strip_tags($btnText))))
                    @if($btnLink !== '')
                        <a href="{{ $btnLink }}" class="btn btn-primary">
                            <span>{!! $btnText !!}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                            </svg>
                        </a>
                    @else
                        {{-- No link: opens the site-wide enquiry popup --}}
                        <button type="button" class="btn btn-primary openPopupBtn">
                            <span>{!! $btnText !!}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                            </svg>
                        </button>
                    @endif
                @endif
            </div>

            <ul class="why-matters-list list-unstyled mb-0" role="list">
                @foreach($items as $index => $item)
                @php
                    $tagColor = strtolower(trim(strip_tags($item['tag_color'] ?? '')));
                    $tagColor = in_array($tagColor, $tagColors, true) ? $tagColor : $tagColors[$index % 4];
                    $link = trim(strip_tags($item['link'] ?? ''));
                @endphp
                <li class="why-matters-item" role="listitem">
                    <article itemscope itemtype="https://schema.org/Service">
                        @if(filled($item['tag'] ?? null) || filled($item['meta'] ?? null))
                            <div class="why-item-tags-row">
                                @if(filled($item['tag'] ?? null))
                                    <span class="badge badge-{{ $tagColor }} badge-sm badge-no-dot">{!! $item['tag'] !!}</span>
                                @endif
                                @if(filled($item['meta'] ?? null))
                                    <span class="why-item-meta">{!! $item['meta'] !!}</span>
                                @endif
                            </div>
                        @endif
                        <h3 class="card-title why-item-title" itemprop="name">{!! $item['title'] !!}</h3>
                        @if(filled($item['description'] ?? null))
                            <p class="card-desc why-item-desc" itemprop="description">{!! $item['description'] !!}</p>
                        @endif
                        @if($link !== '' && filled(trim(strip_tags($itemBtnText))))
                            <a href="{{ $link }}" class="btn btn-outline btn-sm why-item-btn" itemprop="url">
                                <span>{!! $itemBtnText !!}</span>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use>
                                </svg>
                            </a>
                        @endif
                    </article>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
