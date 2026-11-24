{{-- Industry Solutions - numbered 9-card services grid (v1). Converted from industry-solutions-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ══════════════════════════════════════════════════════════
         INDUSTRY SOLUTIONS SECTION (Masonry Services Grid)
         Scoped styles strictly for grid layout, card effects & themes.
         All typography, headings, badges, and utils use lib/global.css.
         ══════════════════════════════════════════════════════════ */

      /* Section Custom Scope */
      .sec-healthcare-solutions {
        overflow: hidden;
      }

      /* Services Masonry Grid Container */
      .sec-healthcare-solutions .services-masonry {
        counter-reset: serial-number;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-6);
      }

      /* Service Card */
      .sec-healthcare-solutions .sc {
        background: var(--color-white);
        border-radius: var(--radius-2xl);
        border: 1px solid var(--border-light);
        padding: clamp(24px, 3vw, 32px) clamp(22px, 2.5vw, 28px) clamp(24px, 2.5vw, 28px);
        position: relative;
        overflow: hidden;
        transition: var(--transition-smooth);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        touch-action: manipulation;
        height: 100%;
      }

      /* Gradient Bottom Indicator Bar */
      .sec-healthcare-solutions .sc::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
      }

      .sec-healthcare-solutions .sc:hover,
      .sec-healthcare-solutions .sc:focus-within {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
        border-color: var(--border-glow);
      }

      .sec-healthcare-solutions .sc:hover::after,
      .sec-healthcare-solutions .sc:focus-within::after {
        transform: scaleX(1);
      }

      .sec-healthcare-solutions .sc:focus-within {
        outline: 2px solid var(--color-primary);
        outline-offset: 3px;
      }

      /* Watermark Serial Number Counter */
      .sec-healthcare-solutions .sc-num {
        counter-increment: serial-number;
        position: absolute;
        top: 18px;
        right: 22px;
        font-size: clamp(2.8rem, 3.5vw, 3.5rem);
        font-weight: 600;
        color: rgba(15, 23, 42, 0.05);
        line-height: 1;
        user-select: none;
        pointer-events: none;
      }

      .sec-healthcare-solutions .sc-num::before {
        content: counter(serial-number, decimal-leading-zero);
      }

      /* Card Icon Box */
      .sec-healthcare-solutions .sc-ico {
        width: 62px;
        height: 62px;
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: var(--space-5);
        flex-shrink: 0;
        transition: var(--transition-smooth);
      }

      .sec-healthcare-solutions .sc-ico .icon--cc {
        --cc-icon-size: 28px;
      }

      .sec-healthcare-solutions .sc:hover .sc-ico {
        transform: scale(1.08) rotate(-6deg);
      }

      /* Icon Color Themes (Mapping to global.css Palette Tokens) */
      .sec-healthcare-solutions .ic-blue {
        background: var(--color-primary-light);
        color: var(--color-primary);
      }
      .sec-healthcare-solutions .ic-coral {
        background: #ffe8e8;
        color: var(--color-danger);
      }
      .sec-healthcare-solutions .ic-amber {
        background: #fef3c7;
        color: var(--color-warning);
      }
      .sec-healthcare-solutions .ic-violet {
        background: #ede9fe;
        color: var(--color-violet);
      }
      .sec-healthcare-solutions .ic-teal {
        background: var(--color-accent-light);
        color: var(--color-accent);
      }
      .sec-healthcare-solutions .ic-green {
        background: var(--color-emerald-light);
        color: var(--color-emerald);
      }

      /* Card Description override for flex column expansion */
      .sec-healthcare-solutions .card-desc {
        flex: 1;
        margin-bottom: 0;
      }

      /* Card Action Link */
      .sec-healthcare-solutions .sc-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: auto;
        padding-top: var(--space-5);
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--color-primary);
        text-decoration: none;
        transition: var(--transition-smooth);
        touch-action: manipulation;
      }

      .sec-healthcare-solutions .sc-link .icon--cc {
        --cc-icon-size: 16px;
        transition: transform 0.25s ease;
      }

      .sec-healthcare-solutions .sc-link:hover {
        gap: 10px;
        color: var(--color-primary-hover);
      }

      .sec-healthcare-solutions .sc-link:hover .icon--cc {
        transform: translate(2px, -2px);
      }

      /* ══════════════════════════════════════════════════════════
         Responsive Layout Rules
         ══════════════════════════════════════════════════════════ */
      @media (max-width: 1100px) {
        .sec-healthcare-solutions .services-masonry {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (max-width: 768px) {
        .sec-healthcare-solutions .services-masonry {
          grid-template-columns: 1fr;
          gap: var(--space-4);
        }

        .sec-healthcare-solutions .sc {
          padding: 24px 20px 22px;
        }
      }

      /* ══════════════════════════════════════════════════════════
         Accessibility: Reduced Motion
         ══════════════════════════════════════════════════════════ */
      @media (prefers-reduced-motion: reduce) {
        .sec-healthcare-solutions .sc,
        .sec-healthcare-solutions .sc::after,
        .sec-healthcare-solutions .sc-ico,
        .sec-healthcare-solutions .sc-link,
        .sec-healthcare-solutions .sc-link .icon--cc {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'indsol-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // Icon tile colours (.ic-<colour>); cards without one cycle through the list
    $colors = ['blue', 'coral', 'amber', 'violet', 'teal', 'green'];
    $linkText = $get('link_text', 'Learn More');

    $services = collect(!empty($content['services']) ? $content['services'] : [
            ['title' => 'Medical SEO &amp; Local Visibility', 'description' => 'We optimize your hospital or clinic for local Google 3-Pack, treatment keywords, and doctor profiles to drive high-intent patient inquiries.', 'icon' => 'search-01-stroke-rounded', 'color' => 'blue', 'link' => '/search-engine-optimization/seo-services.html'],
            ['title' => 'Healthcare Google Ads (PPC)', 'description' => 'Target high-intent patients searching for emergency care, elective procedures, and specialist consultations with compliant search campaigns.', 'icon' => 'megaphone-01-stroke-rounded', 'color' => 'coral', 'link' => '/search-engine-marketing/pay_per_click_management.html'],
            ['title' => 'Medical Social Media Marketing', 'description' => 'Build patient trust through verified health tips, doctor interviews, treatment awareness, and engaging educational content across platforms.', 'icon' => 'instagram-stroke-rounded', 'color' => 'amber', 'link' => '/social-media/social-media-optimization.html'],
            ['title' => 'Clinic &amp; Hospital UI/UX Design', 'description' => 'We design accessible, patient-friendly medical websites with intuitive appointment scheduling, doctor directories, and mobile usability.', 'icon' => 'pencil-edit-02-stroke-rounded', 'color' => 'violet', 'link' => '/web-design/website-design.html'],
            ['title' => 'Healthcare Web Development', 'description' => 'We build ultra-fast, secure, and HIPAA-compliant medical websites and patient portals integrated with EHRs and booking systems.', 'icon' => 'code-simple-stroke-rounded', 'color' => 'teal', 'link' => '/website-design-development-company.html'],
            ['title' => 'Medical Content &amp; Authority', 'description' => 'Doctor-vetted, medically accurate articles and patient guides that establish clinical authority and dominate Google’s health algorithms.', 'icon' => 'strategy-stroke-rounded', 'color' => 'green', 'link' => '/website-development/cms-solutions.html'],
            ['title' => 'Patient Recall &amp; Email Automation', 'description' => 'Automate follow-up reminders, preventive check-up alerts, and post-treatment care emails to improve patient retention and lifetime care.', 'icon' => 'mail-01-stroke-rounded', 'color' => 'blue', 'link' => '/search-engine-marketing/email-marketing.html'],
            ['title' => 'Healthcare Analytics &amp; Reporting', 'description' => 'Track patient acquisition costs, appointment conversions, and channel performance with privacy-first, HIPAA-compliant medical analytics.', 'icon' => 'clock-01-stroke-rounded', 'color' => 'coral', 'link' => '/analytics/web-analytics.html'],
            ['title' => 'Doctor &amp; Hospital Brand Identity', 'description' => 'Visual branding, clinic signage guidelines, and doctor reputation systems that inspire clinical confidence and long-term patient trust.', 'icon' => 'CheckmarkBadge01Icon', 'color' => 'violet', 'link' => '/online-reputation-management/online-branding.html'],
        ])
        ->filter(fn ($service) => filled(trim(strip_tags($service['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean section-clean--surface sec-healthcare-solutions" id="{{ strip_tags($get('section_id', 'all-services-grid')) }}" aria-labelledby="{{ $uid }}-heading">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <span class="badge badge-primary">{!! $get('badge', 'Healthcare Solutions') !!}</span>
            <h2 id="{{ $uid }}-heading" class="section-title">
                {!! $get('heading', 'Specialized Digital Services for <span class="ac">Healthcare &amp; Medicine</span>') !!}
            </h2>
            <p class="section-desc">
                {!! $get('description', 'From multi-specialty hospitals to private clinics, our medical marketing solutions are designed to drive qualified patient appointments.') !!}
            </p>
        </div>

        <ul class="services-masonry list-unstyled mb-0" role="list">
            @foreach($services as $index => $service)
            @php
                $color = strtolower(trim(strip_tags($service['color'] ?? '')));
                $color = in_array($color, $colors, true) ? $color : $colors[$index % count($colors)];
                $title = html_entity_decode(strip_tags($service['title']));
                $link = trim(strip_tags($service['link'] ?? ''));
            @endphp
            <li role="listitem">
                <article class="sc" itemscope itemtype="https://schema.org/Service">
                    <meta itemprop="serviceType" content="{{ $title }}" />
                    <meta itemprop="provider" content="iSearch Solution" />
                    {{-- Serial number (01, 02 ...) comes from a CSS counter --}}
                    <div class="sc-num" aria-hidden="true"></div>
                    <div class="sc-ico ic-{{ $color }}" aria-hidden="true">
                        <svg class="icon--cc"><use href="{{ $iconSprite }}#{{ icon_id($service['icon'] ?? '') }}"></use></svg>
                    </div>
                    <h3 class="card-title" itemprop="name">{!! $service['title'] !!}</h3>
                    @if(filled($service['description'] ?? null))
                        <p class="card-desc line-clamp-3" itemprop="description">{!! $service['description'] !!}</p>
                    @endif
                    @if($link !== '')
                        <a href="{{ $link }}" class="sc-link" itemprop="url">
                            <span>{!! $linkText !!}</span>
                            <span class="visually-hidden"> about {{ $title }}</span>
                            <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                        </a>
                    @endif
                </article>
            </li>
            @endforeach
        </ul>
    </div>
</section>
