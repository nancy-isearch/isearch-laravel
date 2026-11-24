{{-- Industry Details Tabs - sticky tab list left, article panels right (v1). Converted from tab-section-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Tab System Section (Healthcare / Industries Details Tabs)
         ========================================================================== */
      .tab-system-wrapper {
        border-block: 1px solid var(--border-light);
        overflow: visible;
      }

      .tab-system {
        display: grid;
        grid-template-columns: 32% 1fr;
        gap: 40px;
        align-items: start;
      }

      .tab-aside {
        position: -webkit-sticky;
        position: sticky;
        top: 110px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        background: var(--bg-secondary);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-light);
      }

      .tab-wrapper {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px 16px 8px;
      }

      .tab-system__label {
        display: block;
        width: 100%;
        padding: 14px 18px;
        background: var(--color-white);
        border-radius: var(--radius-md);
        color: var(--text-body);
        cursor: pointer;
        font-size: 15px;
        font-weight: 500;
        text-align: left;
        border: 1px solid var(--border-light);
        line-height: 1.4;
        transition: var(--transition-smooth);
        user-select: none;
      }

      .tab-system__label:hover,
      .tab-system__input:hover + .tab-system__label {
        background: var(--color-primary);
        color: var(--color-white);
        border-color: var(--color-primary);
      }

      .tab-system__input:checked + .tab-system__label {
        background: var(--color-primary);
        color: var(--color-white);
        border-color: transparent;
        font-weight: 600;
      }

      .tab-aside-footer {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 10px 20px 24px;
      }

      .tab-aside-footer img {
        max-width: 120px;
        height: auto;
        display: block;
        margin-bottom: 14px;
      }

      .tab-aside-footer .btn {
        margin-top: 4px;
      }

      .tab-aside-footer p {
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 0;
      }

      .tab-system__content-wrapper {
        position: relative;
        width: 100%;
        min-height: 480px;
      }

      .tab-system__panel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        opacity: 0;
        visibility: hidden;
        transform: translateY(15px);
        pointer-events: none;
        z-index: 1;
        transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease;
      }

      .tab-system__panel.active {
        position: relative;
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
        z-index: 2;
      }

      .tab-content-article h2 {
        font-size: clamp(1.6rem, 2.4vw, 2.15rem);
        line-height: 1.3;
        color: var(--text-dark);
        margin-bottom: 20px;
      }

      .tab-content-article h3.tab-ss-title {
        font-size: 1.15rem;
        color: var(--text-dark);
        margin-bottom: 12px;
      }

      .tab-content-article p {
        font-size: 1rem;
        line-height: 1.75;
        color: var(--text-body);
        margin-bottom: 16px;
      }

      .tab-content-article ul {
        padding-left: 1.25rem;
        margin-block: 10px 20px;
      }

      .tab-content-article ul li {
        font-size: 0.95rem;
        line-height: 1.7;
      }

      @media (max-width: 991px) {
        .tab-system {
          grid-template-columns: 1fr;
          gap: 24px;
        }

        .tab-aside {
          position: static;
          top: auto;
          margin-bottom: 24px;
        }

        .tab-aside-footer img {
          display: none;
        }

        .tab-system__content-wrapper {
          min-height: auto;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $uid = 'tabsec-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $tabs = collect(!empty($content['tabs']) ? $content['tabs'] : [
            [
                'title'      => 'How Medical SEO Drives Patient Appointments',
                'intro'      => 'In the healthcare industry, digital visibility must translate directly into clinical trust and confirmed appointments. Patients searching for specialist physicians, treatment options, or second opinions have urgent, high-intent needs. By optimizing your hospital or clinic\'s service pages, doctor profiles, and condition guides, our medical SEO strategies eliminate friction between a patient’s search query and your consultation calendar.',
                'list_title' => 'Key Aspects of High-Converting Medical SEO',
                'points'     => "Crawlability &amp; Medical Schema | We implement Schema.org structures (MedicalCondition, MedicalProcedure, Physician) so search engines accurately index your clinical specialties and doctor credentials.\nLocal 3-Pack &amp; Map Optimization | We optimize your Google Business Profiles across clinic locations to dominate Google Maps 3-Pack for local specialist and treatment searches.\nMobile-First Appointment Booking | Responsive, ultra-fast site architectures ensure patients can easily browse doctor profiles and book appointments in under three clicks.\nSecurity &amp; Compliance (HTTPS) | Secure patient inquiry pathways and SSL-certified architectures that protect patient data and establish immediate clinical credibility.",
                'closing'    => 'Through targeted healthcare SEO solutions, we eliminate crawl errors, optimize local doctor listings, and build authoritative medical content that keeps your practice at the forefront of patient choice.',
            ],
            [
                'title'      => 'HIPAA-Compliant Marketing for Patient Privacy',
                'intro'      => 'Healthcare organizations operate in a zero-tolerance regulatory environment. Unlike standard commercial businesses, healthcare providers cannot afford unvetted tracking pixels, third-party cookies, or careless data handling that risks exposing Protected Health Information (PHI). We build privacy-first marketing infrastructures that ensure full HIPAA compliance while maximizing patient inquiry volume.',
                'list_title' => 'Our Healthcare Privacy &amp; Compliance Architecture',
                'points'     => "Server-Side Tracking &amp; Data Isolation | We configure privacy-compliant, server-side data processing that strips patient identifiers before transmitting performance metrics.\nZero-PHI Patient Funnels | End-to-end encrypted inquiry forms and booking workflows engineered to protect sensitive health details from unauthorized disclosure.\nEthical Healthcare Ad Messaging | Compliant paid search and social campaigns adhering to Google, Meta, and national healthcare advertising guidelines without misleading claims.\nRoutine Privacy &amp; Security Audits | Rigorous checks of site code, patient intake pathways, and SSL encryption to maintain absolute clinical confidentiality.",
                'closing'    => 'With our HIPAA-aligned growth approach, your medical institution expands patient reach aggressively while maintaining uncompromised regulatory and ethical standards.',
            ],
            [
                'title'      => 'Mastering Medical E-E-A-T and AI Search',
                'intro'      => 'Google classifies medical and clinical queries under the strictest standard of all: <strong>YMYL (Your Money Your Life)</strong>. Low-quality, unvetted, or purely AI-generated health content is penalized. Today, healthcare providers must not only satisfy Google\'s traditional search algorithms with clinical E-E-A-T (Experience, Expertise, Authoritativeness, and Trustworthiness), but also secure verified citations in Google’s AI Overviews and Large Language Models (LLMs).',
                'list_title' => 'Our Strategy for Clinical Authority &amp; AI Search',
                'points'     => "Physician-Authored &amp; Vetted Content | Every treatment guide, clinical overview, and patient FAQ is authored or reviewed by certified medical specialists with doctor bylines.\nSemantic Entity &amp; Procedural Mapping | We organize your website content into topical clusters, making it easy for generative AI engines to summarize and recommend your practice.\nDirect-Answer Medical Optimization | We structure content to provide direct, medically accurate answers to common patient questions, earning top AI summaries and featured snippets.\nPeer-Reviewed &amp; Authority Backlinks | Earning authoritative backlinks and mentions from respected medical journals, health associations, and accredited healthcare portals.",
                'closing'    => 'We position your physicians and hospital departments as undisputed clinical authorities, ensuring search engines and AI assistants showcase your brand to prospective patients.',
            ],
            [
                'title'      => 'Patient Reviews and Reputation Management',
                'intro'      => 'More than 75% of prospective patients evaluate online physician reviews, clinic ratings, and peer recommendations before scheduling their first consultation. Unaddressed negative feedback or inactive provider listings can severely damage patient trust and curb consultation inquiries. Our dedicated healthcare ORM solutions safeguard your clinical standing and highlight authentic patient satisfaction.',
                'list_title' => 'How We Protect and Elevate Practice Reputation',
                'points'     => "Automated Review Generation | Frictionless SMS and email workflows that encourage treated patients to share positive experiences on Google Maps, Practo, and healthcare directories.\nMulti-Platform Directory Management | Continuous monitoring and profile optimization across Google Business Profile, Practo, Justdial, and regional medical portals.\nHIPAA-Compliant Response Protocols | Empathetic, professionally formulated review responses that diffuse negative reviews without disclosing protected medical information.\nPatient Sentiment &amp; Care Analytics | Natural language processing (NLP) to track recurring patient feedback themes, helping practice administrators improve service quality.",
                'closing'    => 'By transforming patient satisfaction into credible digital social proof, we build lasting clinical prestige that turns local patient searches into lifelong care relationships.',
            ],
        ])
        ->filter(fn ($tab) => filled(trim(strip_tags($tab['title'] ?? ''))))
        ->map(function ($tab) {
            // One point per line: "Bold Label | description" (or just a description)
            $tab['point_list'] = collect(preg_split('/\r\n|\r|\n/', (string) ($tab['points'] ?? '')))
                ->map(fn ($line) => array_map('trim', array_pad(explode('|', $line, 2), 2, '')))
                ->filter(fn ($p) => filled(strip_tags($p[0])) || filled(strip_tags($p[1])))
                ->map(fn ($p) => $p[1] === '' ? ['label' => '', 'text' => $p[0]] : ['label' => $p[0], 'text' => $p[1]])
                ->values();

            return $tab;
        })
        ->values();

    $asideImage = section_image($content['aside_image'] ?? '', 'assets/frontend/images/sections/tab-section-v1/tab-cta-specialist.webp');
    $btnText = $get('btn_text', 'Request a quote');
    $btnLink = trim(strip_tags($content['btn_link'] ?? ''));
    $asideText = $get('aside_text', 'Stay connected with us for updates, insights, and personalized support.');
@endphp

<section class="section-clean section-clean--white tab-system-wrapper" id="{{ strip_tags($get('section_id', 'industry-tabs')) }}">
    <div class="container-fluid">
        <div class="tab-system" id="{{ $uid }}">
            <div class="tab-aside">
                <div class="tab-wrapper">
                    @foreach($tabs as $index => $tab)
                        <input id="{{ $uid }}-tab-{{ $index }}" type="radio" name="{{ $uid }}-group" class="tab-system__input" data-panel="{{ $uid }}-content-{{ $index }}" {{ $index === 0 ? 'checked' : '' }} hidden />
                        <label for="{{ $uid }}-tab-{{ $index }}" class="tab-system__label">{!! $tab['title'] !!}</label>
                    @endforeach
                </div>
                <div class="tab-aside-footer">
                    @if($asideImage !== '')
                        <img src="{{ $asideImage }}" alt="{{ strip_tags($get('aside_image_alt', 'Healthcare SEO Specialist')) }}" width="120" height="140" loading="lazy" role="presentation" />
                    @endif
                    @if(filled(strip_tags($btnText)))
                        @if($btnLink !== '' && $btnLink !== '#')
                            <a href="{{ $btnLink }}" class="btn btn-primary">{!! $btnText !!}</a>
                        @else
                            {{-- No link: opens the site-wide enquiry popup --}}
                            <button type="button" class="btn btn-primary openPopupBtn">{!! $btnText !!}</button>
                        @endif
                    @endif
                    @if(filled(strip_tags($asideText)))
                        <p class="small mt-3">{!! $asideText !!}</p>
                    @endif
                </div>
            </div>

            <div class="tab-system__content-wrapper">
                @foreach($tabs as $index => $tab)
                <div id="{{ $uid }}-content-{{ $index }}" class="tab-system__panel {{ $index === 0 ? 'active' : '' }}">
                    <article class="tab-content-article">
                        <h2 class="fs-3 fw-semibold">{!! filled(strip_tags($tab['heading'] ?? '')) ? $tab['heading'] : $tab['title'] !!}</h2>
                        @if(filled(strip_tags($tab['intro'] ?? '')))
                            <p>{!! $tab['intro'] !!}</p>
                        @endif
                        @if($tab['point_list']->isNotEmpty())
                            <div class="mt-4">
                                @if(filled(strip_tags($tab['list_title'] ?? '')))
                                    <h3 class="tab-ss-title mb-2">{!! $tab['list_title'] !!}</h3>
                                @endif
                                <ul>
                                    @foreach($tab['point_list'] as $point)
                                        <li class="mb-2 text-muted">
                                            @if($point['label'] !== '')<strong>{!! $point['label'] !!}:</strong> @endif{!! $point['text'] !!}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(filled(strip_tags($tab['closing'] ?? '')))
                            <p>{!! $tab['closing'] !!}</p>
                        @endif
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
    // Tab switching - scoped to this section, so the section can be used more than once on a page
    document.addEventListener("DOMContentLoaded", function () {
        var system = document.getElementById("{{ $uid }}");
        if (!system) return;

        var inputs = system.querySelectorAll(".tab-system__input");
        var panels = system.querySelectorAll(".tab-system__panel");
        var labels = system.querySelectorAll(".tab-system__label");
        var contentWrapper = system.querySelector(".tab-system__content-wrapper");

        function syncActivePanel() {
            var checked = system.querySelector(".tab-system__input:checked");
            if (!checked) return;
            var panelId = checked.getAttribute("data-panel");
            panels.forEach(function (panel) {
                panel.classList.toggle("active", panel.id === panelId);
            });
        }

        inputs.forEach(function (input) {
            input.addEventListener("change", syncActivePanel);
        });

        // On mobile the content sits below the tab list - scroll it into view
        labels.forEach(function (label) {
            label.addEventListener("click", function () {
                if (window.innerWidth <= 767 && contentWrapper) {
                    setTimeout(function () {
                        var offset = contentWrapper.getBoundingClientRect().top + window.scrollY - 100;
                        window.scrollTo({ top: offset, behavior: "smooth" });
                    }, 80);
                }
            });
        });

        syncActivePanel();
    });
</script>
