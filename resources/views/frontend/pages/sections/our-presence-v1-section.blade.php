<style>
  /* ==========================================================================
     OUR PRESENCE IN OTHER CITIES (v1) — RESPONSIVE DIVIDED GRID ARCHITECTURE
     - Desktop (>= 992px): 3 Columns with vertical dividers & separated horizontal lines
     - Tablet (641px - 991px): 2 Columns with center vertical divider
     - Mobile (<= 640px): 1 Column clean stacked list
     ========================================================================== */
  .presence-section {
    position: relative;
    background-color: var(--bg-primary);
    padding-block: clamp(3.5rem, 6vw, 5.5rem);
    overflow: hidden;
  }

  /* Ambient soft radial primary blue glow */
  .presence-section::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    max-width: 1050px;
    height: 500px;
    background: radial-gradient(
      ellipse at center,
      rgba(7, 79, 174, 0.035) 0%,
      rgba(2, 132, 199, 0.012) 50%,
      transparent 75%
    );
    pointer-events: none;
    z-index: 1;
  }

  .presence-inner {
    position: relative;
    z-index: 2;
    max-width: 1120px;
    margin-inline: auto;
  }

  /* Standardized Section Head spacing */
  .presence-inner .clean-section-head {
    margin-bottom: clamp(32px, 4.5vw, 48px);
  }

  /* Responsive Cities Grid Container */
  .presence-cities-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    column-gap: clamp(28px, 4.5vw, 56px);
    row-gap: 0;
    max-width: 1060px;
    margin-inline: auto;
  }

  /* City Row Item (Divided Style) */
  .city-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 4px;
    border-bottom: 1px solid rgba(226, 232, 240, 0.85);
    text-decoration: none;
    color: var(--text-dark);
    position: relative;
    transition: border-color 0.25s ease;
    cursor: pointer;
  }

  .city-item:hover {
    border-bottom-color: var(--color-primary);
  }

  .city-item__name {
    font-family: var(--font-headings);
    font-size: 1rem;
    font-weight: 500;
    color: var(--text-dark);
    letter-spacing: -0.01em;
    transition: color 0.2s ease, transform 0.2s ease;
  }

  .city-item:hover .city-item__name {
    color: var(--color-primary);
    transform: translateX(4px);
  }

  .city-item__arrow {
    color: var(--color-primary);
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .city-item:hover .city-item__arrow {
    transform: translateX(4px);
  }

  /* Desktop (3 Columns): Vertical divider between column 1 & 2, and 2 & 3 */
  .city-item:not(:nth-child(3n))::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    right: calc(clamp(28px, 4.5vw, 56px) / -2);
    width: 1px;
    background-color: rgba(226, 232, 240, 0.85);
    pointer-events: none;
  }

  /* Tablet Breakpoint (641px - 991px): 2 Columns */
  @media (max-width: 991px) {
    .presence-cities-grid {
      grid-template-columns: repeat(2, 1fr);
      column-gap: 36px;
      max-width: 720px;
    }

    /* Hide 3-col vertical dividers */
    .city-item:not(:nth-child(3n))::after {
      display: none;
    }

    /* Center vertical divider between 2 columns (on odd items) */
    .city-item:nth-child(odd)::after {
      display: block;
      content: "";
      position: absolute;
      top: 0;
      bottom: 0;
      right: -18px;
      width: 1px;
      background-color: rgba(226, 232, 240, 0.85);
      pointer-events: none;
    }

    .city-item {
      padding: 15px 4px;
    }
  }

  /* Mobile Breakpoint (<= 640px): 1 Column */
  @media (max-width: 640px) {
    .presence-cities-grid {
      grid-template-columns: 1fr;
      column-gap: 0;
      max-width: 480px;
    }

    /* Remove all vertical dividers */
    .city-item:nth-child(odd)::after,
    .city-item:not(:nth-child(3n))::after {
      display: none !important;
    }

    .city-item {
      padding: 14px 4px;
    }
  }
</style>

@php
    $cities = !empty($content['cities'])
              ? $content['cities']
              : [
                  ['name' => 'SEO Company in Bangalore', 'link' => '#bangalore'],
                  ['name' => 'SEO Company in Delhi', 'link' => '#delhi'],
                  ['name' => 'SEO Company in Mumbai', 'link' => '#mumbai'],
                  ['name' => 'SEO Company in Noida', 'link' => '#noida'],
                  ['name' => 'SEO Company in Jaipur', 'link' => '#jaipur'],
                  ['name' => 'SEO Company in Gurgaon', 'link' => '#gurgaon'],
              ];
@endphp

<!-- Our Presence Section -->
<section class="presence-section" id="our-presence" aria-labelledby="presence-title">
    <div class="container-fluid">
        <div class="presence-inner">
            <div class="clean-section-head clean-section-head--center">
                <div class="badge badge-primary">{!! $content['badge'] ?? 'Our Presence' !!}</div>
                <h2 class="section-title" id="presence-title">{!! $content['heading'] ?? 'Our Presence in Other <span class="ac">Cities</span>' !!}</h2>
                <p class="section-desc">
                    {!! $content['description'] ?? 'Delivering result-driven SEO services across India, helping businesses grow in every major city.' !!}
                </p>
            </div>

            <!-- Presence Cities Grid (Desktop: 3-Col, Tablet: 2-Col, Mobile: 1-Col) -->
            <div class="presence-cities-grid">
                @foreach($cities as $city)
                @if(!empty(trim(strip_tags($city['name'] ?? ''))))
                <a href="{{ $city['link'] ?? '#' }}" class="city-item" aria-label="{{ strip_tags($city['name']) }}">
                    <span class="city-item__name">{!! $city['name'] !!}</span>
                    <svg class="city-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
