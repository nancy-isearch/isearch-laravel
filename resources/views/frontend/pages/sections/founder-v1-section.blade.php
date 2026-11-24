{{-- Founder & Leadership - text + buttons left, animated portrait right (v1). Converted from founder-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Founder Section Component Styles (Scoped)
         ========================================================================== */
      .founder-section {
        position: relative;
        overflow: hidden;
        background: linear-gradient(
          145deg,
          rgba(255, 0, 208, 0.05) 0%,
          rgba(0, 200, 255, 0.06) 37%,
          rgba(0, 100, 88, 0.05) 69%,
          rgba(7, 79, 174, 0.06) 100%
        );
      }

      /* SVG Graphic Background Ambient Shapes */
      .founder-section .founder-sec-bg {
        position: absolute;
        top: 0;
        right: 0;
        width: 55%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
      }

      @media (max-width: 768px) {
        .founder-section .founder-sec-bg {
          width: 100%;
          opacity: 0.7;
        }
      }

      /* Content Container Layer */
      .founder-section .founder-content-wrap {
        position: relative;
        z-index: 1;
      }

      /* Left Text Column */
      .founder-section .founder-text-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      /* Decorative Gradient Accent Bar */
      .founder-section .tbar {
        width: 48px;
        height: 4px;
        border-radius: 4px;
        background: linear-gradient(90deg, var(--color-primary, #074fae), var(--color-accent, #0284c7));
        margin: 18px 0 20px;
      }

      /* CTA Buttons Group */
      .founder-section .founder-cta-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
      }

      /* Right Visual Presentation */
      .founder-section .wwa-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
      }

      /* Organic Morphing Ambient Blob */
      .founder-section .wwa-blob {
        position: absolute;
        width: 460px;
        height: 460px;
        border-radius: 60% 40% 55% 45% / 45% 60% 40% 55%;
        background: linear-gradient(
          135deg,
          rgba(7, 79, 174, 0.12),
          rgba(2, 132, 199, 0.08)
        );
        animation: founderBlobMorph 9s ease-in-out infinite;
        pointer-events: none;
      }

      /* Rotating Dashed Accent Rings */
      .founder-section .wring {
        position: absolute;
        border-radius: 50%;
        border: 1.5px dashed;
        pointer-events: none;
      }

      .founder-section .wr1 {
        width: 460px;
        height: 460px;
        border-color: rgba(7, 79, 174, 0.18);
        animation: founderSpinCW 28s linear infinite;
      }

      .founder-section .wr2 {
        width: 330px;
        height: 330px;
        border-color: rgba(2, 132, 199, 0.16);
        animation: founderSpinCCW 20s linear infinite;
      }

      /* Orbiting Planetary Dots */
      .founder-section .wod {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin: -6px;
        transform-origin: 0 0;
        pointer-events: none;
      }

      .founder-section .wod-blue {
        background: var(--color-primary, #074fae);
        box-shadow: 0 0 14px rgba(7, 79, 174, 0.45);
        --oa: 0deg;
        --or: 220px;
        animation: founderOrbit 7s linear infinite;
      }

      .founder-section .wod-amber {
        background: var(--color-warning, #f59e0b);
        box-shadow: 0 0 14px rgba(245, 158, 11, 0.45);
        width: 10px;
        height: 10px;
        margin: -5px;
        --oa: 130deg;
        --or: 170px;
        animation: founderOrbit 5s linear infinite;
      }

      .founder-section .wod-violet {
        background: var(--color-violet, #7c3aed);
        box-shadow: 0 0 14px rgba(124, 58, 237, 0.45);
        width: 8px;
        height: 8px;
        margin: -4px;
        --oa: 250deg;
        --or: 200px;
        animation: founderOrbit 9s linear infinite reverse;
      }

      /* Portrait Frame */
      .founder-section .wwa-frame {
        position: relative;
        z-index: 2;
        width: 360px;
        height: 440px;
        border-radius: 28px;
        overflow: visible;
        box-shadow: 0 24px 60px rgba(7, 79, 174, 0.18), 0 8px 24px rgba(15, 23, 42, 0.08);
        border: 3px solid rgba(255, 255, 255, 0.95);
        background: #ffffff;
        animation: founderFloat 7s ease-in-out infinite;
      }

      .founder-section .wwa-frame-inner {
        position: relative;
        width: 100%;
        height: 100%;
        aspect-ratio: 360 / 440;
        border-radius: 25px;
        overflow: hidden;
        background: #f1f5f9;
      }

      .founder-section .wwa-frame-inner img {
        width: 100%;
        height: 100%;
        aspect-ratio: 360 / 440;
        object-fit: cover;
        display: block;
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .founder-section .wwa-frame:hover .wwa-frame-inner img {
        transform: scale(1.04);
      }

      /* Decorative Corner Accents */
      .founder-section .frame-accent {
        position: absolute;
        width: 40px;
        height: 40px;
        border: 3px solid var(--color-primary, #074fae);
        pointer-events: none;
        z-index: 3;
      }

      .founder-section .fa-tl {
        top: 14px;
        left: 14px;
        border-right: none;
        border-bottom: none;
        border-radius: 8px 0 0 0;
      }

      .founder-section .fa-br {
        bottom: 14px;
        right: 14px;
        border-left: none;
        border-top: none;
        border-radius: 0 0 8px 0;
      }

      /* Floating Founder LinkedIn Pill Badge */
      .founder-section .wwa-founder-linkedin {
        position: absolute;
        bottom: -20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        padding: 4px 10px 4px 4px;
        border-radius: var(--radius-pill, 50px);
        border: 2px solid #ffffff;
        box-shadow: 0 10px 28px rgba(7, 79, 174, 0.2), 0 2px 8px rgba(15, 23, 42, 0.08);
        color: var(--text-dark, #0f172a);
        text-decoration: none;
        font-family: var(--font-headings);
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        white-space: nowrap;
        touch-action: manipulation;
      }

      .founder-section .wwa-founder-linkedin:hover {
        transform: translateX(-50%) translateY(-3px);
        box-shadow: 0 14px 34px rgba(10, 102, 194, 0.28), 0 4px 12px rgba(15, 23, 42, 0.12);
        color: #0a66c2;
      }

      .founder-section .wwa-founder-linkedin .wfl-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #0a66c2;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.3s ease, background-color 0.3s ease;
      }

      .founder-section .wwa-founder-linkedin:hover .wfl-icon {
        transform: scale(1.08);
        background: #004182;
      }

      .founder-section .wwa-founder-linkedin .wfl-text {
        font-weight: 600;
        line-height: 1;
      }

      .founder-section .wwa-founder-linkedin .wfl-arrow {
        color: #94a3b8;
        transition: transform 0.3s ease, color 0.3s ease;
        flex-shrink: 0;
      }

      .founder-section .wwa-founder-linkedin:hover .wfl-arrow {
        transform: translate(2px, -2px);
        color: #0a66c2;
      }

      /* Graphic Circular Experience Counter Badge */
      .founder-section .wwa-badge-circle {
        position: absolute;
        bottom: 35px;
        right: 25px;
        z-index: 10;
        width: 90px;
        height: 90px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 50%;
        box-shadow: 0 10px 30px rgba(7, 79, 174, 0.16);
        animation: founderFloat 6s ease-in-out infinite 2s;
        border: 2px solid rgba(255, 255, 255, 0.9);
      }

      .founder-section .badge-ring-svg {
        position: absolute;
        inset: 0;
        animation: founderSpinCW 20s linear infinite;
      }

      .founder-section .wwa-badge-circle span {
        font-family: var(--font-headings);
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--color-primary, #074fae);
        line-height: 1;
      }

      .founder-section .wwa-badge-circle small {
        font-size: 0.65rem;
        font-weight: 700;
        color: var(--text-muted, #64748b);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-top: 2px;
      }

      /* ==========================================================================
         Keyframe Animations
         ========================================================================== */
      @keyframes founderBlobMorph {
        0%, 100% {
          border-radius: 60% 40% 55% 45% / 45% 60% 40% 55%;
        }
        33% {
          border-radius: 35% 65% 40% 60% / 60% 30% 70% 40%;
        }
        66% {
          border-radius: 65% 35% 60% 40% / 30% 65% 35% 70%;
        }
      }

      @keyframes founderSpinCW {
        to {
          transform: rotate(360deg);
        }
      }

      @keyframes founderSpinCCW {
        to {
          transform: rotate(-360deg);
        }
      }

      @keyframes founderFloat {
        0%, 100% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-14px);
        }
      }

      @keyframes founderOrbit {
        from {
          transform: rotate(var(--oa)) translateX(var(--or)) rotate(calc(-1 * var(--oa)));
        }
        to {
          transform: rotate(calc(var(--oa) + 360deg)) translateX(var(--or)) rotate(calc(-1 * (var(--oa) + 360deg)));
        }
      }

      /* ==========================================================================
         Responsive Adjustments
         ========================================================================== */
      @media (max-width: 991.98px) {
        .founder-section .wwa-visual {
          height: 480px;
          margin-top: 10px;
        }

        .founder-section .wwa-frame {
          width: 300px;
          height: 380px;
        }

        .founder-section .wwa-blob {
          width: 380px;
          height: 380px;
        }

        .founder-section .wr1 {
          width: 380px;
          height: 380px;
        }

        .founder-section .wr2 {
          width: 280px;
          height: 280px;
        }

        .founder-section .wod-blue {
          --or: 180px;
        }

        .founder-section .wod-amber {
          --or: 140px;
        }

        .founder-section .wod-violet {
          --or: 160px;
        }

        .founder-section .wwa-badge-circle {
          bottom: 25px;
          right: 15px;
          width: 80px;
          height: 80px;
        }

        .founder-section .wwa-badge-circle span {
          font-size: 1.25rem;
        }
      }

      @media (max-width: 575.98px) {
        .founder-section .wwa-visual {
          height: 400px;
        }

        .founder-section .wwa-frame {
          width: 240px;
          height: 310px;
          border-radius: 20px;
        }

        .founder-section .wwa-frame-inner {
          border-radius: 17px;
        }

        .founder-section .wwa-blob {
          width: 290px;
          height: 290px;
        }

        .founder-section .wr1 {
          width: 290px;
          height: 290px;
        }

        .founder-section .wr2 {
          width: 220px;
          height: 220px;
        }

        .founder-section .wod-blue {
          --or: 140px;
        }

        .founder-section .wod-amber {
          --or: 110px;
        }

        .founder-section .wod-violet {
          --or: 125px;
        }

        .founder-section .wwa-badge-circle {
          bottom: 15px;
          right: 5px;
          width: 72px;
          height: 72px;
        }

        .founder-section .wwa-badge-circle span {
          font-size: 1.15rem;
        }

        .founder-section .wwa-badge-circle small {
          font-size: 0.58rem;
        }

        .founder-section .wwa-founder-linkedin {
          bottom: -16px;
          font-size: 0.8rem;
          padding: 3px 8px 3px 3px;
        }

        .founder-section .wwa-founder-linkedin .wfl-icon {
          width: 26px;
          height: 26px;
        }

        .founder-section .wwa-founder-linkedin .wfl-icon svg {
          width: 14px;
          height: 14px;
        }
      }

      /* Reduced Motion Accessibility */
      @media (prefers-reduced-motion: reduce) {
        .founder-section .wwa-blob,
        .founder-section .wr1,
        .founder-section .wr2,
        .founder-section .wod,
        .founder-section .wwa-frame,
        .founder-section .wwa-badge-circle,
        .founder-section .badge-ring-svg {
          animation: none !important;
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'founder-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $name = $get('founder_name', 'Deelip Kumar');
    $plainName = trim(strip_tags($name));
    $image = section_image($content['image'] ?? '', 'assets/frontend/images/professionals/CEO-sir.webp');
    $imageAlt = $get('image_alt', $plainName . ', Founder and CEO of iSearch Solution');
    $linkedin = trim(strip_tags($get('linkedin_url', 'https://in.linkedin.com/in/deelip')));
    $yearsNumber = $get('years_number', '15+');
    $yearsLabel = $get('years_label', 'Years');

    // Empty link: the original link. "#": the button opens the site's enquiry popup.
    $button = function ($textKey, $textDefault, $linkKey, $linkDefault) use ($get) {
        $link = trim(strip_tags((string) $get($linkKey, $linkDefault)));

        return ['text' => $get($textKey, $textDefault), 'link' => $link, 'popup' => $link === '' || $link === '#'];
    };
    $primary = $button('primary_btn_text', 'Contact Us', 'primary_btn_link', '/corporate/contact.html');
    $secondary = $button('secondary_btn_text', 'Explore Services', 'secondary_btn_link', '/our-services.html');
@endphp

<section class="section-clean founder-section" id="{{ strip_tags($get('section_id', 'founder')) }}" aria-labelledby="{{ $uid }}-title" itemscope itemtype="https://schema.org/Person">
    <svg class="founder-sec-bg" viewBox="0 0 700 800" preserveAspectRatio="xMaxYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <ellipse cx="560" cy="300" rx="340" ry="340" fill="url(#{{ $uid }}-g1)" opacity=".12" />
        <circle cx="680" cy="120" r="90" fill="url(#{{ $uid }}-g2)" opacity=".18" />
        <circle cx="400" cy="600" r="140" fill="url(#{{ $uid }}-g3)" opacity=".08" />
        <pattern id="{{ $uid }}-pdots" x="0" y="0" width="28" height="28" patternUnits="userSpaceOnUse">
            <circle cx="2" cy="2" r="1.5" fill="#2455e8" opacity=".12" />
        </pattern>
        <rect width="700" height="800" fill="url(#{{ $uid }}-pdots)" />
        <defs>
            <radialGradient id="{{ $uid }}-g1" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#2455e8" />
                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="{{ $uid }}-g2" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#7c3aed" />
                <stop offset="100%" stop-color="#7c3aed" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="{{ $uid }}-g3" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#0ea5e9" />
                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0" />
            </radialGradient>
        </defs>
    </svg>

    <div class="container-fluid founder-content-wrap">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 founder-text-col">
                @if(filled(strip_tags($get('badge', 'Founder &amp; Leadership'))))
                    <div class="badge badge-primary">{!! $get('badge', 'Founder &amp; Leadership') !!}</div>
                @endif
                <h2 id="{{ $uid }}-title" class="section-title">
                    {!! $get('heading', 'Meet the Mind Behind <br /><span class="ac">iSearch Solution</span>') !!}
                </h2>
                <div class="tbar" aria-hidden="true"></div>
                <p class="section-desc" itemprop="description">
                    {!! $get('description', 'Under the visionary leadership of <strong>Deelip Kumar</strong>, Founder &amp; CEO, we are redefining our digital progress: driving innovation, setting new standards of excellence, and enabling scalable growth through intelligent design and advanced technology.') !!}
                </p>

                @if(filled(strip_tags($primary['text'])) || filled(strip_tags($secondary['text'])))
                <div class="founder-cta-group">
                    @if(filled(strip_tags($primary['text'])))
                        <a href="{{ $primary['popup'] ? '#' : $primary['link'] }}" role="button" class="btn btn-primary {{ $primary['popup'] ? 'openPopupBtn' : '' }}">
                            <span>{!! $primary['text'] !!}</span>
                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                        </a>
                    @endif
                    @if(filled(strip_tags($secondary['text'])))
                        <a href="{{ $secondary['popup'] ? '#' : $secondary['link'] }}" role="button" class="btn btn-secondary {{ $secondary['popup'] ? 'openPopupBtn' : '' }}">
                            <span>{!! $secondary['text'] !!}</span>
                        </a>
                    @endif
                </div>
                @endif

                {{-- Microdata for rich snippets --}}
                <meta itemprop="name" content="{{ $plainName }}" />
                <meta itemprop="jobTitle" content="{{ trim(strip_tags($get('job_title', 'Founder &amp; CEO'))) }}" />
                <meta itemprop="worksFor" content="iSearch Solution Pvt. Ltd." />
                @if($linkedin !== '')
                    <link itemprop="sameAs" href="{{ $linkedin }}" />
                @endif
            </div>

            <div class="col-lg-6">
                <div class="wwa-visual" aria-hidden="true">
                    <div class="wwa-blob"></div>
                    <div class="wring wr1"></div>
                    <div class="wring wr2"></div>
                    <span class="wod wod-blue"></span>
                    <span class="wod wod-amber"></span>
                    <span class="wod wod-violet"></span>

                    <div class="wwa-frame">
                        <div class="wwa-frame-inner">
                            <img src="{{ $image }}" alt="{{ strip_tags($imageAlt) }}" width="360" height="440" loading="lazy" decoding="async" itemprop="image" />
                            <div class="frame-accent fa-tl"></div>
                            <div class="frame-accent fa-br"></div>
                        </div>

                        @if($linkedin !== '')
                        <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="wwa-founder-linkedin" aria-label="Connect with {{ $plainName }} on LinkedIn (opens in a new tab)" title="Connect with {{ $plainName }} on LinkedIn">
                            <span class="wfl-icon">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
                                    <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9v8.37H9.2V10.9H6.46M7.83 6.64a1.64 1.64 0 0 0-1.64 1.64 1.64 1.64 0 0 0 1.64 1.64 1.64 1.64 0 0 0 1.64-1.64 1.64 1.64 0 0 0-1.64-1.64Z"/>
                                </svg>
                            </span>
                            <span class="wfl-text">{!! $name !!}</span>
                            <svg class="wfl-arrow" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                <polyline points="7 7 17 7 17 17"></polyline>
                            </svg>
                        </a>
                        @endif
                    </div>

                    @if(filled(strip_tags($yearsNumber)))
                    <div class="wwa-badge-circle">
                        <svg viewBox="0 0 100 100" class="badge-ring-svg">
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#2455e8" stroke-width="1.5" stroke-dasharray="4 4" opacity=".4" />
                        </svg>
                        <span>{!! $yearsNumber !!}</span>
                        <small>{!! $yearsLabel !!}</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
