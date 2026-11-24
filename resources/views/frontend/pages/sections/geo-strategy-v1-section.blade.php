{{-- GEO Strategy - dark 6-step process grid (v1). Converted from geo-strategy-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .geo-strategy-section {
        background-color: #223246;
        color: #ffffff;
        position: relative;
        overflow: hidden;
      }

      /* Subtle Ambient Background Gradients */
      .geo-strategy-section::after,
      .geo-strategy-section::before {
        content: "";
        position: absolute;
        width: 45vw;
        height: 45vw;
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
      }
      .geo-strategy-section::before {
        top: -15%;
        left: -10%;
        background: radial-gradient(circle, rgba(7, 79, 174, 0.22) 0%, rgba(11, 36, 71, 0) 70%);
      }

      .geo-strategy-section::after {
        bottom: -20%;
        right: -10%;
        background: radial-gradient(circle, rgba(124, 58, 237, 0.16) 0%, rgba(11, 36, 71, 0) 70%);
      }

      .geo-strategy-container {
        position: relative;
        z-index: 1;
      }

      /* Center Header Styling */
      .geo-strategy-head {
        text-align: center;
        max-width: 780px;
        margin-inline: auto;
        margin-bottom: clamp(36px, 5vw, 60px);
      }

      .geo-strategy-head .section-title {
        color: #ffffff;
        margin-bottom: var(--space-3);
      }

      .geo-strategy-head .section-desc {
        color: rgba(255, 255, 255, 0.8);
        max-width: 640px;
      }

      /* 3-Column Responsive Process Grid */
      .geo-strategy-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        column-gap: clamp(24px, 3.5vw, 44px);
        row-gap: clamp(36px, 5vw, 56px);
        list-style: none;
        padding: 0;
        margin: 0;
        position: relative;
      }

      /* Process Step Card */
      .geo-strategy-card {
        position: relative;
        text-align: center;
        padding-inline: clamp(12px, 2vw, 24px);
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      /* Glowing Icon Hub */
      .geo-icon-wrapper {
        --size: 60px;
        width: var(--size);
        height: var(--size);
        border-radius: 50%;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: var(--space-4);
        position: relative;
        z-index: 2;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease;
      }

      .geo-icon-wrapper svg.icon--cc {
        --cc-icon-size: 28px;
        color: var(--color-primary-dark);
        transition: color 0.3s ease;
      }

      .geo-strategy-card:hover .geo-icon-wrapper {
        transform: translateY(-4px) scale(1.08);
        box-shadow: 0 12px 30px rgba(2, 132, 199, 0.35);
      }

      .geo-strategy-card:hover .geo-icon-wrapper svg.icon--cc {
        color: var(--color-primary);
      }

      /* Step Number Badge */


      /* Typography within Card */
      .geo-card-title {
        font-family: var(--font-headings);
        font-size: 16px;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 10px;
        line-height: 1.35;
      }

      .geo-card-desc {
        font-size: 14px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.75);
        margin-bottom: 0;
        max-width: 320px;
      }

      /* Connecting Decorative Flow Arrows (Desktop only) */
      .geo-flow-arrow {
        position: absolute;
        width: 100px;
        height: auto;
        opacity: 0.45;
        pointer-events: none;
        z-index: 1;
        transition: opacity 0.3s ease;
      }

      .geo-strategy-card:hover .geo-flow-arrow {
        opacity: 0.85;
      }

      /* Step 1 -> Step 2 Arrow */
      .geo-flow-arrow-1 {
        right: -50px;
        top: 10px;
      }

      /* Step 2 -> Step 3 Arrow */
      .geo-flow-arrow-2 {
        right: -50px;
        top: 25px;
        transform: scaleY(-1);
      }

      /* Step 4 -> Step 5 Arrow */
      .geo-flow-arrow-4 {
        right: -50px;
        top: 10px;
        transform: scaleX(-1);
      }

      /* Step 5 -> Step 6 Arrow */
      .geo-flow-arrow-5 {
        right: -50px;
        top: 25px;
        transform: scale(-1, -1);
      }

      /* Tablet & Mobile Breakpoints */
      @media (max-width: 991px) {
        .geo-strategy-grid {
          grid-template-columns: repeat(2, 1fr);
          gap: 36px 24px;
        }

        .geo-flow-arrow {
          display: none !important;
        }

        .geo-strategy-head {
          text-align: start !important;
          margin-inline: 0 !important;
        }

        .geo-strategy-head .section-desc {
          margin-inline: 0 !important;
          text-align: start !important;
        }
      }

      @media (max-width: 575px) {
        .geo-strategy-grid {
          grid-template-columns: 1fr;
          gap: 32px;
        }

        .geo-strategy-card {
          padding-inline: 0;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .geo-icon-wrapper,
        .geo-flow-arrow {
          transition: none !important;
          transform: none !important;
        }
      }

      /* Muted highlight inside the white heading (was an inline style) */
      .geo-strategy-head .section-title .ac {
        color: #ffffff85 !important;
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'geostr-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $arrow = asset('assets/frontend/svg/arrow-vector-v2.svg');

    $steps = collect(!empty($content['steps']) ? $content['steps'] : [
            ['title' => 'Identify AI Search Behaviour', 'description' => 'By interpreting queries, context, and intent, we understand how AI platforms work and align', 'icon' => 'artificial-intelligence-04-stroke-rounded'],
            ['title' => 'Map Conversional Keywords', 'description' => 'Beyond basic keywords, we target natural, question-based phrases that people use in AI', 'icon' => 'bubble-chat-spark-01-stroke-rounded'],
            ['title' => 'Structure Content for AI Readability', 'description' => 'We logically structure the content with clear sections and direct answers so AI tools can', 'icon' => 'ai-content-generator-01-stroke-rounded'],
            ['title' => 'Build Entity and Context', 'description' => 'By connecting your brand with relevant topics, services, and industry terms of AI systems, we', 'icon' => 'left-to-right-list-bullet-stroke-rounded'],
            ['title' => 'Create Authority and Trust Signals', 'description' => 'We include accurate information, clear messaging, and signals to improve your brand', 'icon' => 'shield-01-stroke-rounded'],
            ['title' => 'Optimising Content for AI Trends', 'description' => 'AI searches are changing continuously. By tracking performance and updating your', 'icon' => 'analytics-up-stroke-rounded'],
        ])
        ->filter(fn ($step) => filled(trim(strip_tags($step['title'] ?? ''))))
        ->values();
@endphp

<section
    class="section-clean geo-strategy-section"
    id="{{ strip_tags($get('section_id', 'geo-strategy')) }}"
    aria-labelledby="{{ $uid }}-title"
    itemscope
    itemtype="https://schema.org/HowTo"
>
    <div class="container-fluid geo-strategy-container">
        <header class="clean-section-head clean-section-head--center geo-strategy-head">
            <span class="badge badge-white">{!! $get('badge', 'Proven AI Growth Framework') !!}</span>
            <h2 id="{{ $uid }}-title" class="section-title section-title-white" itemprop="name">
                {!! $get('heading', 'Our Proven GEO Strategy for <span class="ac">AI Search Growth</span>') !!}
            </h2>
            <p class="section-desc section-desc-white" itemprop="description">
                {!! $get('description', 'We don’t follow traditional search patterns; we work on how your brand appears inside AI-powered search platforms.') !!}
            </p>
        </header>

        <ol class="geo-strategy-grid" role="list">
            @foreach($steps as $index => $step)
            @php
                // Arrows join the cards of a 3-column row (not after the last card of a row
                // or of the list); every other row flips them, like the original design.
                $col = $index % 3;
                $row = intdiv($index, 3);
                $showArrow = $col < 2 && $index < $steps->count() - 1;
                $arrowClass = 'geo-flow-arrow-' . ($row % 2 === 0 ? ($col === 0 ? 1 : 2) : ($col === 0 ? 4 : 5));
            @endphp
            <li role="listitem">
                <article class="geo-strategy-card" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                    <meta itemprop="position" content="{{ $index + 1 }}" />
                    <div class="geo-icon-wrapper" aria-hidden="true">
                        <svg class="icon--cc"><use href="{{ $iconSprite }}#{{ icon_id($step['icon'] ?? '') }}"></use></svg>
                    </div>
                    <h3 class="geo-card-title" itemprop="name">{!! $step['title'] !!}</h3>
                    @if(filled($step['description'] ?? null))
                        <p class="geo-card-desc" itemprop="text">{!! $step['description'] !!}</p>
                    @endif
                    @if($showArrow)
                        <img src="{{ $arrow }}" class="geo-flow-arrow {{ $arrowClass }} d-none d-lg-block" alt="" aria-hidden="true" role="presentation" width="147" height="129" loading="lazy" decoding="async" />
                    @endif
                </article>
            </li>
            @endforeach
        </ol>
    </div>
</section>
