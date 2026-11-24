{{-- Capabilities Marquee Ticker (v1). Converted from ticker-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
/* ==========================================================================
   Capabilities Marquee Ticker (v1)
   ========================================================================== */
.ticker-wrap {
  --ticker-bg: #f0f5fc;
  --ticker-border: var(--border-light);
  --ticker-color: var(--text-main);
  --ticker-color-hover: var(--color-primary);
  --ticker-dot: var(--color-primary);
  --ticker-dot-glow: rgba(7, 79, 174, 0.35);
  --ticker-speed: 60s;

  position: relative;
  overflow: hidden;
  padding: clamp(12px, 1.8vw, 16px) 0;
  background-color: var(--ticker-bg);
  border-top: 1px solid var(--ticker-border);
  border-bottom: 1px solid var(--ticker-border);
  width: 100%;
  max-width: 100%;
  user-select: none;

  /* Premium Edge Fade Gradient Mask */
  -webkit-mask-image: linear-gradient(
    to right,
    rgba(0, 0, 0, 0) 0%,
    rgba(0, 0, 0, 1) 4%,
    rgba(0, 0, 0, 1) 96%,
    rgba(0, 0, 0, 0) 100%
  );
  mask-image: linear-gradient(
    to right,
    rgba(0, 0, 0, 0) 0%,
    rgba(0, 0, 0, 1) 4%,
    rgba(0, 0, 0, 1) 96%,
    rgba(0, 0, 0, 0) 100%
  );
}

/* Optional Theme Modifiers */
.ticker-wrap--white {
  --ticker-bg: #ffffff;
}

.ticker-wrap--dark {
  --ticker-bg: var(--color-secondary, #0b2447);
  --ticker-border: rgba(255, 255, 255, 0.12);
  --ticker-color: rgba(255, 255, 255, 0.9);
  --ticker-color-hover: #ffffff;
  --ticker-dot: #38bdf8;
  --ticker-dot-glow: rgba(56, 189, 248, 0.5);
}

.ticker-track {
  display: flex;
  align-items: center;
  width: max-content;
  will-change: transform;
  animation: tickerScroll var(--ticker-speed) linear infinite;
}

/* Pause on hover and keyboard focus for optimal accessibility */
.ticker-wrap:hover .ticker-track,
.ticker-wrap:focus-within .ticker-track {
  animation-play-state: paused;
}

.ticker-item {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 0 clamp(20px, 3.2vw, 36px);
  font-family: var(--font-headings, "Inter", sans-serif);
  font-size: clamp(0.8125rem, 1vw + 0.35rem, 0.9375rem);
  font-weight: 600;
  color: var(--ticker-color);
  white-space: nowrap;
  letter-spacing: -0.01em;
  transition: color 0.2s ease;
  cursor: default;
}

.ticker-item:hover {
  color: var(--ticker-color-hover);
}

.ticker-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background-color: var(--ticker-dot);
  box-shadow: 0 0 0 2px var(--ticker-dot-glow);
  flex-shrink: 0;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.ticker-item:hover .ticker-dot {
  transform: scale(1.3);
  box-shadow: 0 0 8px var(--ticker-dot-glow);
}

@keyframes tickerScroll {
  0% {
    transform: translate3d(0, 0, 0);
  }
  100% {
    transform: translate3d(-50%, 0, 0);
  }
}

/* Reduced Motion Optimization (WCAG 2.2 Compliance) */
@media (prefers-reduced-motion: reduce) {
  .ticker-wrap {
    -webkit-mask-image: none;
    mask-image: none;
  }
  .ticker-track {
    animation: none;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: thin;
    padding-bottom: 4px;
    width: 100%;
  }
  .ticker-item {
    scroll-snap-align: start;
  }
  .ticker-item[aria-hidden="true"] {
    display: none;
  }
}
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;

    $items = collect(!empty($content['items']) ? $content['items'] : [
            ['text' => 'High-Quality Backlinks'],
            ['text' => 'Guest Post Outreach'],
            ['text' => 'Digital PR &amp; Brand Mentions'],
            ['text' => 'Niche Edits Placement'],
            ['text' => 'White Hat Link Building'],
            ['text' => 'Backlink Gap Analysis'],
            ['text' => 'Broken Link Reclamation'],
            ['text' => 'High-DA Authority Outreach'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['text'] ?? ''))))
        ->values();

    // tickerScroll moves the track by -50%, so it must be two identical halves,
    // each long enough to fill wide screens: repeat short lists (~16 per half).
    $repeat = $items->count() ? max(1, (int) ceil(16 / $items->count())) : 0;
    $half = collect(range(1, max($repeat, 1)))->flatMap(fn () => $items)->values();

    $theme = strtolower(trim(strip_tags($get('theme', ''))));
    $themeClass = in_array($theme, ['white', 'dark'], true) ? ' ticker-wrap--' . $theme : '';
    $speed = (int) $get('speed', 0);
@endphp

@if($items->isNotEmpty())
<section class="ticker-wrap{{ $themeClass }}" aria-label="{{ strip_tags($get('aria_label', 'Core Link Building Offerings and Highlights')) }}" role="region"
         @if($speed > 0) style="--ticker-speed: {{ $speed }}s;" @endif>
    <div class="ticker-track">
        @foreach([$half, $half] as $copy => $list)
            @foreach($list as $i => $item)
                {{-- only the first run of items is read by screen readers --}}
                <div class="ticker-item" @if($copy > 0 || $i >= $items->count()) aria-hidden="true" @endif>
                    <span class="ticker-dot" aria-hidden="true"></span>
                    <span>{!! $item['text'] !!}</span>
                </div>
            @endforeach
        @endforeach
    </div>
</section>
@endif
