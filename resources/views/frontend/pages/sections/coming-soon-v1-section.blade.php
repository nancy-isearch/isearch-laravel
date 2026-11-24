{{-- Coming Soon hero with animated vector background (v1). Converted from coming-soon-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         PHARMA DIGITAL MARKETING HERO BANNER (PURE CSS & SVG BACKGROUND)
         Exact Recreation of Reference UI: Curved Luminous Arcs & Organic Waves
         ========================================================================== */

      .hero-reference-layout {
        position: relative;
        overflow: hidden;
        min-height: clamp(620px, 86vh, 880px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding-block: clamp(4.5rem, 7.5vw, 6.5rem) clamp(3.5rem, 5vw, 4.5rem);
        background-color: #ffffff;
        /* Pure CSS Radial Gradients simulating soft corner lighting */
        background-image: 
          radial-gradient(ellipse 650px 520px at -2% 0%, rgba(219, 234, 254, 0.7) 0%, rgba(239, 246, 255, 0.35) 45%, transparent 70%),
          radial-gradient(ellipse 650px 520px at 102% 102%, rgba(219, 234, 254, 0.7) 0%, rgba(239, 246, 255, 0.35) 45%, transparent 70%),
          radial-gradient(ellipse 700px 300px at 50% 0%, rgba(240, 249, 255, 0.6) 0%, transparent 60%);
        color: var(--text-dark, #0f172a);
        border-bottom: 1px solid rgba(7, 79, 174, 0.08);
      }

      /* Vector Background Backdrop Canvas */
      .cs-vector-backdrop {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
        overflow: hidden;
      }

      /* Fixed 1:1 Aspect Ratio Deco Clusters (Prevents any SVG Non-Uniform Stretching) */
      .cs-vector-cluster {
        position: absolute;
        pointer-events: none;
        width: clamp(480px, 42vw, 680px);
        height: clamp(480px, 42vw, 680px);
        aspect-ratio: 1 / 1;
        transition: transform 0.4s ease, opacity 0.4s ease;
      }

      .cs-vector-cluster svg {
        width: 100%;
        height: 100%;
        display: block;
      }

      /* Desktop: Upper Top-Left and Bottom-Right Corners */
      .cs-cluster-left {
        top: -60px;
        left: -60px;
        bottom: auto;
        right: auto;
        transform: none;
      }

      .cs-cluster-right {
        bottom: -60px;
        right: -60px;
        transform: none;
      }

      /* ==========================================================================
         PLANETARY ORBIT ROTATION (Dots orbiting along circular path lines)
         ========================================================================== */
      @keyframes csOrbitSpinCW {
        from {
          transform: rotate(0deg);
        }
        to {
          transform: rotate(360deg);
        }
      }

      /* Halo breathing pulse effect */
      @keyframes csBeaconPulse {
        0%, 100% {
          opacity: 0.6;
        }
        50% {
          opacity: 1;
        }
      }

      .cs-node-halo {
        animation: csBeaconPulse 3s ease-in-out infinite;
      }

      /* Left Cluster Orbit Tracks (Center of curvature: 0px 0px) */
      .cs-cluster-left .cs-orbit-outer {
        transform-box: view-box;
        transform-origin: 0px 0px;
        animation: csOrbitSpinCW 34s linear infinite;
        will-change: transform;
      }

      .cs-cluster-left .cs-orbit-mid {
        transform-box: view-box;
        transform-origin: 0px 0px;
        animation: csOrbitSpinCW 22s linear infinite;
        will-change: transform;
      }

      /* Right Cluster Orbit Tracks (Center of curvature: 600px 600px) */
      .cs-cluster-right .cs-orbit-outer {
        transform-box: view-box;
        transform-origin: 600px 600px;
        animation: csOrbitSpinCW 34s linear infinite;
        will-change: transform;
      }

      .cs-cluster-right .cs-orbit-mid {
        transform-box: view-box;
        transform-origin: 600px 600px;
        animation: csOrbitSpinCW 22s linear infinite;
        will-change: transform;
      }

      /* Center Content Wrapper */
      .coming-soon-wrapper {
        position: relative;
        z-index: 3;
        max-width: 820px;
        margin-inline: auto;
        text-align: center;
        padding-inline: 16px;
      }

      /* Top Reference Pill Badge (Matching Image) */
      .cs-launch-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 18px;
        background: #ffffff;
        border: 1px solid rgba(7, 79, 174, 0.16);
        border-radius: var(--radius-pill, 9999px);
        box-shadow: 0 4px 14px rgba(7, 79, 174, 0.06);
        font-family: var(--font-headings);
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--color-primary, #074fae);
        margin-bottom: clamp(1.25rem, 2.5vw, 1.75rem);
      }

      .cs-badge-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--color-primary, #074fae);
        box-shadow: 0 0 0 3px rgba(7, 79, 174, 0.18);
        flex-shrink: 0;
      }

      /* Master Hero Title (Exact Two-Line Rhythm from Reference) */
      .cs-hero-title {
        font-family: var(--font-headings);
        font-size: clamp(2.5rem, 5.8vw, 4.25rem);
        font-weight: 700;
        line-height: 1.12;
        letter-spacing: -0.035em;
        color: var(--text-dark, #0f172a);
        margin-bottom: clamp(1.2rem, 2.2vw, 1.5rem);
        text-wrap: balance;
      }

      .cs-title-accent {
        color: var(--color-primary, #074fae);
        display: inline;
      }

      /* Description Text */
      .cs-hero-desc {
        font-family: var(--font-body);
        font-size: clamp(1.025rem, 1.25vw, 1.15rem);
        line-height: 1.6;
        color: #475569;
        max-width: 820px;
        margin-inline: auto;
        margin-bottom: clamp(2rem, 3.5vw, 2.75rem);
        text-wrap: pretty;
      }

      /* Action Buttons Group (Consuming Master global.css tokens) */
      .coming-soon-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-bottom: clamp(2.5rem, 4vw, 3.5rem);
      }

      .coming-soon-actions .btn {
        padding: 12px 30px;
        font-size: 0.95rem;
      }

      /* Primary CTA with Trailing Arrow */
      .btn-arrow-icon {
        margin-left: 4px;
        transition: transform 0.25s ease;
      }

      .btn-primary:hover .btn-arrow-icon {
        transform: translateX(4px);
      }

      /* Inline "Get Notified" form (posts to /enquiry via enquiry-form.js) */
      .cs-notify-bar {
        display: none;
        width: 100%;
        max-width: 760px;
        margin-inline: auto;
        margin-top: -15px;
        margin-bottom: clamp(2rem, 3.5vw, 3rem);
        animation: csSlideDown 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      }

      .cs-notify-bar.is-open {
        display: block;
      }

      @keyframes csSlideDown {
        0% { opacity: 0; transform: translateY(-8px); }
        100% { opacity: 1; transform: translateY(0); }
      }

      .cs-notify-shell {
        padding: 8px;
        background: #ffffff;
        border: 1px solid rgba(7, 79, 174, 0.25);
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(7, 79, 174, 0.12);
      }

      .cs-notify-fields {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
        align-items: center;
        gap: 6px;
      }

      .cs-notify-input {
        width: 100%;
        min-width: 0;
        border: 1px solid transparent;
        border-radius: 12px;
        outline: none;
        padding: 9px 14px;
        font-family: var(--font-body);
        font-size: 0.9375rem;
        color: var(--text-dark, #0f172a);
        background: #f8fafc;
        transition: border-color 0.2s ease, background-color 0.2s ease;
      }

      .cs-notify-input:focus {
        border-color: rgba(7, 79, 174, 0.45);
        background: #ffffff;
      }

      .cs-notify-input::placeholder {
        color: #94a3b8;
      }

      .cs-notify-shell .enquiry-form-status {
        margin: 8px 0 2px;
      }

      /* Lead saved: hide the inputs, keep the thank-you message */
      .cs-notify-bar.is-done .cs-notify-fields {
        display: none;
      }

      .cs-notify-bar.is-done .enquiry-form-status {
        margin: 6px 0;
        font-weight: 600;
      }

      @media (max-width: 767px) {
        .cs-notify-fields {
          grid-template-columns: 1fr;
        }

        .cs-notify-fields .btn {
          width: 100%;
          justify-content: center;
        }
      }

      /* Bottom Reference Trust Strip (Matching Image Exactly) */
      .cs-bottom-trust-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: clamp(14px, 2.5vw, 32px);
      }

      .cs-trust-unit {
        display: inline-flex;
        align-items: center;
        gap: 10px;
      }

      .cs-trust-unit-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #eef6ff;
        color: var(--color-primary, #074fae);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .cs-trust-unit-text {
        font-family: var(--font-headings);
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        letter-spacing: -0.01em;
      }

      .cs-trust-vertical-divider {
        width: 1px;
        height: 22px;
        background-color: #cbd5e1;
        opacity: 0.6;
      }

      /* Responsive Precision */
      @media (max-width: 991px) {
        .hero-reference-layout {
          background-image: 
            radial-gradient(ellipse 480px 420px at -5% -5%, rgba(219, 234, 254, 0.75) 0%, rgba(239, 246, 255, 0.35) 50%, transparent 70%),
            radial-gradient(ellipse 480px 420px at 105% 105%, rgba(219, 234, 254, 0.75) 0%, rgba(239, 246, 255, 0.35) 50%, transparent 70%),
            radial-gradient(ellipse 500px 300px at 50% 50%, rgba(255, 255, 255, 0.95) 0%, transparent 80%);
        }

        /* Responsive Framing: Left Cluster strictly in Upper Top-Left & Right Cluster in Bottom-Right */
        .cs-cluster-left {
          top: -80px;
          left: -80px;
          bottom: auto;
          right: auto;
          width: clamp(320px, 70vw, 440px);
          height: clamp(320px, 70vw, 440px);
          transform: none;
          opacity: 0.85;
        }

        .cs-cluster-right {
          bottom: -80px;
          right: -80px;
          top: auto;
          left: auto;
          width: clamp(320px, 70vw, 440px);
          height: clamp(320px, 70vw, 440px);
          transform: none;
          opacity: 0.85;
        }
      }

      @media (max-width: 768px) {
        .hero-reference-layout {
          padding-block: 4rem 3rem;
        }

        .cs-bottom-trust-strip {
          gap: 16px;
        }

        .cs-trust-vertical-divider {
          display: none;
        }
      }

      @media (max-width: 575px) {
        .cs-cluster-left {
          top: -60px;
          left: -60px;
          right: auto;
          bottom: auto;
          width: clamp(280px, 85vw, 360px);
          height: clamp(280px, 85vw, 360px);
        }

        .cs-cluster-right {
          bottom: -60px;
          right: -60px;
          left: auto;
          top: auto;
          width: clamp(280px, 85vw, 360px);
          height: clamp(280px, 85vw, 360px);
        }

        .coming-soon-actions {
          flex-direction: column;
          width: 100%;
        }

        .coming-soon-actions .btn {
          width: 100%;
          justify-content: center;
        }

        .cs-bottom-trust-strip {
          flex-direction: column;
          align-items: flex-start;
          gap: 12px;
          padding-left: 20px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .cs-orbit-outer,
        .cs-orbit-mid,
        .cs-node-halo {
          animation: none !important;
        }

        .btn {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'cs-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $heading = $get('heading', 'Digital Marketing<br>for <span class="cs-title-accent">Pharma</span>');
    $serviceType = $get('service_type', 'Pharma Digital Marketing Services');

    $primaryText = $get('primary_btn_text', 'Get Notified');
    $primaryLink = trim(strip_tags($content['primary_btn_link'] ?? ''));
    $secondaryText = $get('secondary_btn_text', 'Explore Other Services');
    $secondaryLink = trim(strip_tags($get('secondary_btn_link', '/')));

    // "Get Notified" form: saved as an enquiry (name, mobile and email are required there)
    $serviceName = html_entity_decode(strip_tags($serviceType));
    $formLabel = strip_tags($get('form_label', 'Coming Soon Notify - ' . $serviceName));
    $formRequirement = strip_tags($get('form_requirement', 'Wants to be notified when ' . $serviceName . ' launches.'));
    $namePlaceholder = strip_tags($get('name_placeholder', 'Full name*'));
    $mobilePlaceholder = strip_tags($get('mobile_placeholder', 'Phone number*'));
    $emailPlaceholder = strip_tags($get('email_placeholder', 'Corporate email*'));
    $submitText = $get('submit_btn_text', 'Notify Me');
    $successMessage = strip_tags($get('success_message', 'You are on the priority list! We\'ll notify you upon release.'));

    $trustItems = collect(!empty($content['trust_items']) ? $content['trust_items'] : [
            ['text' => 'Trusted Expertise', 'icon' => 'user-multiple-02-stroke-rounded'],
            ['text' => 'Evidence-based Approach', 'icon' => 'shield-energy-stroke-rounded'],
            ['text' => 'Responsible Growth', 'icon' => 'analytics-up-stroke-rounded'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['text'] ?? ''))))
        ->values();
@endphp

<section
    class="hero-reference-layout"
    id="{{ strip_tags($get('section_id', 'coming-soon')) }}"
    aria-labelledby="{{ $uid }}-title"
    itemscope
    itemtype="https://schema.org/Service"
>
    <meta itemprop="serviceType" content="{{ strip_tags($serviceType) }}" />
    <meta itemprop="provider" content="iSearch Solution" />

    {{-- Decorative vector background (fixed design); gradient ids are unique per section --}}
    <div class="cs-vector-backdrop" aria-hidden="true">
      <!-- Cluster 1: Upper Top-Left (Desktop & Responsive) -->
      <div class="cs-vector-cluster cs-cluster-left">
        <svg viewBox="0 0 600 600" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <radialGradient id="{{ $uid }}-waveGradLeft" cx="0%" cy="0%" r="95%">
              <stop offset="0%" stop-color="#bae6fd" stop-opacity="0.65"/>
              <stop offset="45%" stop-color="#e0f2fe" stop-opacity="0.35"/>
              <stop offset="85%" stop-color="#ffffff" stop-opacity="0"/>
            </radialGradient>
          </defs>

          <!-- Organic Soft Hill / Wave at Top-Left Corner -->
          <path d="M 0 0 L 0 280 C 110 270 210 180 270 100 C 310 50 320 0 320 0 Z" fill="url(#{{ $uid }}-waveGradLeft)"/>

          <!-- Concentric Circular Arcs (True Mathematical Circles, Zero Stretch) -->
          <!-- Outer Arc (Radius 480px) -->
          <circle cx="0" cy="0" r="480" stroke="rgba(7, 79, 174, 0.13)" stroke-width="1.2" fill="none"/>
          <!-- Mid Arc (Radius 350px) -->
          <circle cx="0" cy="0" r="350" stroke="rgba(2, 132, 199, 0.15)" stroke-width="1.2" fill="none"/>
          <!-- Inner Subtle Arc (Radius 220px) -->
          <circle cx="0" cy="0" r="220" stroke="rgba(7, 79, 174, 0.08)" stroke-width="1" stroke-dasharray="4 4" fill="none"/>

          <!-- Orbiting Planetary Nodes on Outer Arc (r=480, continuous 360° celestial rotation) -->
          <g class="cs-orbit-outer">
            <g>
              <circle class="cs-node-halo" cx="339" cy="339" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="339" cy="339" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="339" cy="339" r="2" fill="#0284c7"/>
            </g>
            <g transform="rotate(90 0 0)">
              <circle class="cs-node-halo" cx="339" cy="339" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="339" cy="339" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="339" cy="339" r="2" fill="#0284c7"/>
            </g>
            <g transform="rotate(180 0 0)">
              <circle class="cs-node-halo" cx="339" cy="339" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="339" cy="339" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="339" cy="339" r="2" fill="#0284c7"/>
            </g>
            <g transform="rotate(270 0 0)">
              <circle class="cs-node-halo" cx="339" cy="339" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="339" cy="339" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="339" cy="339" r="2" fill="#0284c7"/>
            </g>
          </g>

          <!-- Orbiting Planetary Nodes on Mid Arc (r=350, faster harmonic orbit) -->
          <g class="cs-orbit-mid">
            <g>
              <circle class="cs-node-halo" cx="287" cy="200" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="287" cy="200" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="287" cy="200" r="1.5" fill="#074fae"/>
            </g>
            <g transform="rotate(90 0 0)">
              <circle class="cs-node-halo" cx="287" cy="200" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="287" cy="200" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="287" cy="200" r="1.5" fill="#074fae"/>
            </g>
            <g transform="rotate(180 0 0)">
              <circle class="cs-node-halo" cx="287" cy="200" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="287" cy="200" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="287" cy="200" r="1.5" fill="#074fae"/>
            </g>
            <g transform="rotate(270 0 0)">
              <circle class="cs-node-halo" cx="287" cy="200" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="287" cy="200" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="287" cy="200" r="1.5" fill="#074fae"/>
            </g>
          </g>
        </svg>
      </div>

      <!-- Cluster 2: Right on Desktop, Niche (Bottom-Left) on Mobile -->
      <div class="cs-vector-cluster cs-cluster-right">
        <svg viewBox="0 0 600 600" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <radialGradient id="{{ $uid }}-waveGradRight" cx="100%" cy="100%" r="95%">
              <stop offset="0%" stop-color="#bae6fd" stop-opacity="0.65"/>
              <stop offset="45%" stop-color="#e0f2fe" stop-opacity="0.35"/>
              <stop offset="85%" stop-color="#ffffff" stop-opacity="0"/>
            </radialGradient>
          </defs>

          <!-- Organic Soft Hill / Wave at Corner -->
          <path d="M 600 600 L 600 320 C 490 330 390 420 330 500 C 290 550 280 600 280 600 Z" fill="url(#{{ $uid }}-waveGradRight)"/>

          <!-- Concentric Circular Arcs (True Mathematical Circles, Zero Stretch) -->
          <!-- Outer Arc (Radius 480px) -->
          <circle cx="600" cy="600" r="480" stroke="rgba(7, 79, 174, 0.13)" stroke-width="1.2" fill="none"/>
          <!-- Mid Arc (Radius 350px) -->
          <circle cx="600" cy="600" r="350" stroke="rgba(2, 132, 199, 0.15)" stroke-width="1.2" fill="none"/>
          <!-- Inner Subtle Arc (Radius 220px) -->
          <circle cx="600" cy="600" r="220" stroke="rgba(7, 79, 174, 0.08)" stroke-width="1" stroke-dasharray="4 4" fill="none"/>

          <!-- Orbiting Planetary Nodes on Outer Arc (r=480, center at 600 600) -->
          <g class="cs-orbit-outer">
            <g>
              <circle class="cs-node-halo" cx="261" cy="261" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="261" cy="261" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="261" cy="261" r="2" fill="#0284c7"/>
            </g>
            <g transform="rotate(90 600 600)">
              <circle class="cs-node-halo" cx="261" cy="261" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="261" cy="261" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="261" cy="261" r="2" fill="#0284c7"/>
            </g>
            <g transform="rotate(180 600 600)">
              <circle class="cs-node-halo" cx="261" cy="261" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="261" cy="261" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="261" cy="261" r="2" fill="#0284c7"/>
            </g>
            <g transform="rotate(270 600 600)">
              <circle class="cs-node-halo" cx="261" cy="261" r="14" fill="rgba(2, 132, 199, 0.12)"/>
              <circle cx="261" cy="261" r="5.5" fill="#ffffff" stroke="#0284c7" stroke-width="1.8"/>
              <circle cx="261" cy="261" r="2" fill="#0284c7"/>
            </g>
          </g>

          <!-- Orbiting Planetary Nodes on Mid Arc (r=350, center at 600 600) -->
          <g class="cs-orbit-mid">
            <g>
              <circle class="cs-node-halo" cx="313" cy="400" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="313" cy="400" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="313" cy="400" r="1.5" fill="#074fae"/>
            </g>
            <g transform="rotate(90 600 600)">
              <circle class="cs-node-halo" cx="313" cy="400" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="313" cy="400" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="313" cy="400" r="1.5" fill="#074fae"/>
            </g>
            <g transform="rotate(180 600 600)">
              <circle class="cs-node-halo" cx="313" cy="400" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="313" cy="400" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="313" cy="400" r="1.5" fill="#074fae"/>
            </g>
            <g transform="rotate(270 600 600)">
              <circle class="cs-node-halo" cx="313" cy="400" r="11" fill="rgba(7, 79, 174, 0.12)"/>
              <circle cx="313" cy="400" r="4.5" fill="#ffffff" stroke="#074fae" stroke-width="1.6"/>
              <circle cx="313" cy="400" r="1.5" fill="#074fae"/>
            </g>
          </g>
        </svg>
      </div>
    </div>

    <div class="container-fluid">
        <div class="coming-soon-wrapper">
            <div class="cs-launch-badge" role="status">
                <span class="cs-badge-dot" aria-hidden="true"></span>
                <span>{!! $get('badge', 'Coming Soon') !!}</span>
            </div>

            <h1 id="{{ $uid }}-title" class="cs-hero-title" itemprop="name">
                {!! $heading !!}
            </h1>

            <p class="cs-hero-desc" itemprop="description">
                {!! $get('description', 'We help pharmaceutical enterprises build authoritative brand awareness, educate healthcare professionals and patients, and drive digital growth responsibly.') !!}
            </p>

            <div class="coming-soon-actions">
                @if($primaryLink !== '')
                    <a href="{{ $primaryLink }}" class="btn btn-primary">
                        <span>{!! $primaryText !!}</span>
                        <svg class="icon--cc btn-arrow-icon" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                    </a>
                @else
                    {{-- No link: opens the inline notify form below --}}
                    <button type="button" class="btn btn-primary" data-cs-notify-toggle="{{ $uid }}" aria-expanded="false" aria-controls="{{ $uid }}-notify">
                        <span>{!! $primaryText !!}</span>
                        <svg class="icon--cc btn-arrow-icon" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                    </button>
                @endif

                @if(filled(trim(strip_tags($secondaryText))) && $secondaryLink !== '')
                    <a href="{{ $secondaryLink }}" class="btn btn-secondary">
                        <span>{!! $secondaryText !!}</span>
                    </a>
                @endif
            </div>

            @if($primaryLink === '')
                <div class="cs-notify-bar" id="{{ $uid }}-notify">
                    {{-- Submitted by enquiry-form.js to /enquiry; listed in Admin > Enquiries under the form label --}}
                    <form class="cs-notify-shell" action="{{ url('/enquiry') }}" method="POST"
                          data-enquiry-form="{{ $formLabel }}" data-success-message="{{ $successMessage }}"
                          aria-label="{{ strip_tags($primaryText) }}">
                        @csrf
                        <input type="hidden" name="service" value="{{ $serviceName }}" />
                        <input type="hidden" name="requirement" value="{{ $formRequirement }}" />
                        <div class="cs-notify-fields">
                            <input type="text" name="name" class="cs-notify-input" placeholder="{{ $namePlaceholder }}"
                                   autocomplete="name" minlength="2" maxlength="100" required aria-label="Full name" />
                            <input type="tel" name="mobile" class="cs-notify-input" placeholder="{{ $mobilePlaceholder }}"
                                   autocomplete="tel" required aria-label="Phone number" />
                            <input type="email" name="email" class="cs-notify-input" placeholder="{{ $emailPlaceholder }}"
                                   autocomplete="email" maxlength="255" required aria-label="Email address" />
                            <button type="submit" class="btn btn-primary btn-sm">
                                <span>{!! $submitText !!}</span>
                            </button>
                        </div>
                        <p class="enquiry-form-status" role="status" aria-live="polite"></p>
                    </form>
                </div>
            @endif

            @if($trustItems->isNotEmpty())
                <div class="cs-bottom-trust-strip" aria-label="Core Capabilities">
                    @foreach($trustItems as $index => $item)
                        @if($index > 0)
                            <div class="cs-trust-vertical-divider" aria-hidden="true"></div>
                        @endif
                        <div class="cs-trust-unit">
                            <div class="cs-trust-unit-icon" aria-hidden="true">
                                <svg class="icon--cc" style="--cc-icon-size: 17px;"><use href="{{ $iconSprite }}#{{ icon_id($item['icon'] ?? '') }}"></use></svg>
                            </div>
                            <span class="cs-trust-text">{!! $item['text'] !!}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

@if($primaryLink === '')
<script>
    (function () {
        // Scoped to this section so several coming-soon sections on one page don't clash
        var toggle = document.querySelector('[data-cs-notify-toggle="{{ $uid }}"]');
        var bar = document.getElementById("{{ $uid }}-notify");
        if (!toggle || !bar) return;

        toggle.addEventListener("click", function () {
            var open = !bar.classList.contains("is-open");
            bar.classList.toggle("is-open", open);
            toggle.setAttribute("aria-expanded", open ? "true" : "false");
            if (open && !bar.classList.contains("is-done")) {
                var first = bar.querySelector('input[name="name"]');
                if (first) first.focus();
            }
        });

        // enquiry-form.js saves the lead; then show only the thank-you message
        bar.addEventListener("enquiry:success", function () {
            bar.classList.add("is-done");
        });
    })();
</script>
@endif
