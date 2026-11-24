{{-- Clients Gallery (v1) - category filter tabs over a grid of client logos (pure CSS filter). Converted from isearch-components trust/clients-gallery-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Client Logos Directory Matrix (v1) - Scoped Styles
         Active tab / filter rules are generated per section below.
         ========================================================================== */
      .gallery-section {
        background-color: var(--bg-secondary);
        position: relative;
        contain: layout paint;
      }

      .gallery-section .client-filter-radio {
        position: absolute;
        opacity: 0;
        pointer-events: none;
        width: 0;
        height: 0;
        margin: 0;
      }

      .gallery-section .client-tabs-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 32px;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 4px 4px 10px 4px;
        scroll-behavior: smooth;
      }

      .gallery-section .client-tabs-nav::-webkit-scrollbar {
        display: none;
      }

      .gallery-section .client-tab-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 16px;
        border-radius: var(--radius-full);
        border: 1px solid var(--border-light);
        background: #ffffff;
        font-family: var(--font-body);
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-body);
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        touch-action: manipulation;
        user-select: none;
        white-space: nowrap;
        flex-shrink: 0;
        scroll-snap-align: start;
        box-shadow: 0 2px 8px rgba(11, 36, 71, 0.03);
      }

      .gallery-section .client-tab-label:hover {
        border-color: var(--color-primary);
        color: var(--color-primary);
        background: #ffffff;
      }

      .gallery-section .client-directory-matrix {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        border-top: 1px solid var(--border-light);
        border-left: 1px solid var(--border-light);
        background: #ffffff;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(11, 36, 71, 0.04);
      }

      .gallery-section .client-matrix-cell {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 140px;
        padding: 20px;
        background: #ffffff;
        border-right: 1px solid var(--border-light);
        border-bottom: 1px solid var(--border-light);
        text-align: center;
        text-decoration: none;
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
        box-sizing: border-box;
      }

      .gallery-section .client-matrix-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        width: 100%;
      }

      .gallery-section .client-matrix-logo img {
        max-height: 52px;
        max-width: 140px;
        width: auto;
        height: auto;
        object-fit: contain;
        opacity: 0.8;
        transition: filter 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .gallery-section .client-matrix-cell:hover .client-matrix-logo img {
        opacity: 1;
        transform: scale(1.06);
      }

      @media (max-width: 1199.98px) {
        .gallery-section .client-directory-matrix {
          grid-template-columns: repeat(4, 1fr);
        }
      }

      @media (max-width: 991.98px) {
        .gallery-section .client-tabs-nav {
          justify-content: flex-start;
          padding-left: 14px;
          padding-right: 14px;
          gap: 8px;
        }
      }

      @media (max-width: 860px) {
        .gallery-section .client-directory-matrix {
          grid-template-columns: repeat(3, 1fr);
        }
        .gallery-section .client-matrix-cell {
          min-height: 106px;
          padding: 20px 14px;
        }
        .gallery-section .client-matrix-logo {
          height: 44px;
        }
        .gallery-section .client-matrix-logo img {
          max-height: 38px;
          max-width: 120px;
        }
      }

      @media (max-width: 575.98px) {
        .gallery-section .client-directory-matrix {
          grid-template-columns: repeat(2, 1fr);
        }
        .gallery-section .client-matrix-cell {
          min-height: 94px;
          padding: 16px 10px;
        }
        .gallery-section .client-matrix-logo {
          height: 38px;
        }
        .gallery-section .client-matrix-logo img {
          max-height: 32px;
          max-width: 105px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .gallery-section .client-matrix-cell,
        .gallery-section .client-matrix-logo img,
        .gallery-section .client-tab-label {
          animation: none !important;
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $hidden = fn ($value) => trim(strip_tags((string) $value)) === '' || trim(strip_tags((string) $value)) === '-';
    $uid = 'gallery-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $dir = 'assets/frontend/images/sections/partners-logos/';
    $slug = fn ($value) => \Illuminate\Support\Str::slug(trim(strip_tags((string) $value)));

    // Filter tabs: the key is matched against each logo's "categories" (comma separated)
    $filters = collect(!empty($content['filters']) ? $content['filters'] : [
            ['label' => 'D2C &amp; E-Commerce', 'key' => 'ecommerce'],
            ['label' => 'Enterprise &amp; Logistics', 'key' => 'enterprise'],
            ['label' => 'Travel &amp; Hospitality', 'key' => 'travel'],
            ['label' => 'B2B &amp; Exporters', 'key' => 'exporter'],
            ['label' => 'Media &amp; Tech', 'key' => 'others'],
        ])
        ->map(fn ($filter) => ['label' => $filter['label'] ?? '', 'key' => $slug(($filter['key'] ?? '') ?: ($filter['label'] ?? ''))])
        ->filter(fn ($filter) => $filter['key'] !== '' && filled(trim(strip_tags($filter['label']))))
        ->unique('key')
        ->values();

    $logos = collect(!empty($content['logos']) ? $content['logos'] : [
            ['name' => 'Lenskart', 'link' => 'https://www.lenskart.com/', 'categories' => 'ecommerce', 'logo' => $dir . 'lenskart.webp'],
            ['name' => 'Agarwal Packers & Movers (APML)', 'link' => 'https://www.agarwalpackers.com/', 'categories' => 'enterprise', 'logo' => $dir . 'agarwal-packers-logo.webp'],
            ['name' => 'TUI UK', 'link' => 'https://www.tui.co.uk/', 'categories' => 'travel', 'logo' => $dir . 'tui-Logo.webp'],
            ['name' => 'IGP', 'link' => 'https://www.igp.com/', 'categories' => 'ecommerce', 'logo' => $dir . 'igp.webp'],
            ['name' => 'Surf India', 'link' => 'https://www.surfindia.com/', 'categories' => 'others, enterprise', 'logo' => $dir . 'surfindia.webp'],
            ['name' => 'Hawks Cay Resort', 'link' => 'https://www.hawkscay.com/', 'categories' => 'travel', 'logo' => $dir . 'hawks-key-resorts.webp'],
            ['name' => 'Hello Travel', 'link' => 'https://www.hellotravel.com/', 'categories' => 'travel', 'logo' => $dir . 'hellotravel.webp'],
            ['name' => 'RakhiBazaar', 'link' => 'https://www.rakhibazaar.com/', 'categories' => 'ecommerce', 'logo' => $dir . 'rakhibazaar.webp'],
            ['name' => 'Darjuv9 Enterprises', 'link' => 'https://www.darjuv9.com/', 'categories' => 'exporter, enterprise', 'logo' => $dir . 'darjuv9export.webp'],
            ['name' => 'The Packers Movers', 'link' => 'https://www.thepackersmovers.com/', 'categories' => 'enterprise', 'logo' => $dir . 'thepackersmovers.webp'],
            ['name' => 'Auto Gorilla', 'link' => 'https://www.autogorilla.com/', 'categories' => 'exporter, enterprise', 'logo' => $dir . 'autogorilla.webp'],
            ['name' => 'Flower UAE', 'link' => 'https://www.floweruae.com/', 'categories' => 'ecommerce', 'logo' => $dir . 'floweruae.png'],
            ['name' => 'India Today Tak', 'link' => 'https://www.tak.live/', 'categories' => 'others', 'logo' => $dir . 'tak-motherbrand.png'],
            ['name' => 'Giftalove', 'link' => 'https://www.giftalove.com/', 'categories' => 'ecommerce', 'logo' => $dir . 'giftalove.webp'],
            ['name' => 'Groweon', 'link' => 'https://www.groweon.com/', 'categories' => 'exporter, enterprise', 'logo' => $dir . 'groweon.webp'],
            ['name' => 'Herbs & Hills', 'link' => 'https://www.herbsandhills.com/', 'categories' => 'ecommerce, exporter', 'logo' => $dir . 'Herbs_and_Hills_Logo.webp'],
            ['name' => 'Indian Panorama', 'link' => 'https://www.indianpanorama.in/', 'categories' => 'travel', 'logo' => $dir . 'indianpanorama.webp'],
            ['name' => 'Neo Essential Oil', 'link' => 'https://www.neoessentialoil.com/', 'categories' => 'exporter', 'logo' => $dir . 'neoessentialoil.png'],
            ['name' => 'Nuberghfd', 'link' => 'https://www.nuberghfd.com/', 'categories' => 'enterprise, exporter', 'logo' => $dir . 'nuberghfd.png'],
            ['name' => 'South Tourism', 'link' => 'https://www.southtourism.in/', 'categories' => 'travel', 'logo' => $dir . 'southtourism.webp'],
            ['name' => 'Way To India', 'link' => 'https://www.waytoindia.com/', 'categories' => 'travel', 'logo' => $dir . 'waytoindia.png'],
            ['name' => 'Cholan Tours', 'link' => 'https://www.cholantour.com/', 'categories' => 'travel', 'logo' => $dir . 'cholantour.webp'],
            ['name' => 'Top Travel', 'link' => 'https://www.toptravel.info/', 'categories' => 'travel', 'logo' => $dir . 'top-travel.webp'],
            ['name' => 'Tailored Tours', 'link' => 'https://www.tailoredtours.com/', 'categories' => 'travel', 'logo' => $dir . 'Tailored-Tours.webp'],
            ['name' => 'Helpful Movers', 'link' => 'https://www.helpfulmovers.co.uk/', 'categories' => 'enterprise', 'logo' => $dir . 'helpful-movers.webp'],
            ['name' => 'Hyppernation', 'link' => 'https://www.hyppernation.com/', 'categories' => 'ecommerce', 'logo' => $dir . 'hyppernation.webp'],
            ['name' => "Dr. Reddy's Laboratories", 'link' => 'https://www.drreddys.com/', 'categories' => 'enterprise, exporter', 'logo' => $dir . 'dr-reddys-logo.webp'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['logo'] ?? ''))))
        ->map(fn ($item) => [
            'name'     => trim(strip_tags(html_entity_decode($item['name'] ?? ''))),
            'link'     => trim(strip_tags($item['link'] ?? '')),
            'logo_url' => section_image($item['logo']),
            'cats'     => collect(preg_split('/[,|]/', strip_tags((string) ($item['categories'] ?? ''))))->map($slug)->filter()->unique()->values()->all(),
        ])
        ->values();

    $allText = $get('all_filter_text', 'All Clients');
    $badge = $get('badge', 'Complete Client Directory');
    $description = $get('description', 'Filter by business model or industry vertical to review the brands scaling their digital reach and compounding search equity with our strategies.');
@endphp

{{-- Active tab + filter rules for this section's own radio ids --}}
<style>
    #{{ $uid }}-all:checked ~ .client-tabs-nav label[for="{{ $uid }}-all"]@foreach($filters as $filter),
    #{{ $uid }}-f-{{ $filter['key'] }}:checked ~ .client-tabs-nav label[for="{{ $uid }}-f-{{ $filter['key'] }}"]@endforeach {
        background: var(--color-primary);
        color: #ffffff;
        border-color: var(--color-primary);
    }
    @foreach($filters as $filter)
    #{{ $uid }}-f-{{ $filter['key'] }}:checked ~ .client-directory-matrix .client-matrix-cell:not(.cat-{{ $filter['key'] }}) { display: none !important; }
    @endforeach
</style>

<section class="section-clean gallery-section" id="{{ strip_tags($get('section_id', 'clients-gallery')) }}" aria-labelledby="{{ $uid }}-heading">
    <div class="container-fluid">

        <div class="clean-section-head clean-section-head--center">
            @unless($hidden($badge))
            <span class="badge badge-primary">{!! $badge !!}</span>
            @endunless
            <h2 id="{{ $uid }}-heading" class="section-title">
                {!! $get('heading', 'Explore All Brand <span class="gradient-text-ai">Partnerships</span>') !!}
            </h2>
            @unless($hidden($description))
            <p class="section-desc">{!! $description !!}</p>
            @endunless
        </div>

        @if($filters->isNotEmpty())
        <!-- Pure CSS radio inputs for instant zero-JS filtering -->
        <input type="radio" name="{{ $uid }}-filter" id="{{ $uid }}-all" class="client-filter-radio" checked />
        @foreach($filters as $filter)
        <input type="radio" name="{{ $uid }}-filter" id="{{ $uid }}-f-{{ $filter['key'] }}" class="client-filter-radio" />
        @endforeach

        <div class="client-tabs-nav" role="tablist" aria-label="Client Categories">
            <label for="{{ $uid }}-all" class="client-tab-label" role="tab">{!! $allText !!}</label>
            @foreach($filters as $filter)
            <label for="{{ $uid }}-f-{{ $filter['key'] }}" class="client-tab-label" role="tab">{!! $filter['label'] !!}</label>
            @endforeach
        </div>
        @endif

        <div class="client-directory-matrix">
            @foreach($logos as $item)
            @php $cellClass = 'client-matrix-cell ' . collect($item['cats'])->map(fn ($c) => 'cat-' . $c)->implode(' '); @endphp
            @if($item['link'] !== '')
            <a href="{{ $item['link'] }}" @if(\Illuminate\Support\Str::startsWith($item['link'], ['http://', 'https://'])) target="_blank" rel="noopener noreferrer" @endif class="{{ $cellClass }}" title="{{ $item['name'] }}">
            @else
            <div class="{{ $cellClass }}" title="{{ $item['name'] }}">
            @endif
                <div class="client-matrix-logo">
                    <img src="{{ $item['logo_url'] }}" alt="{{ $item['name'] }}" loading="lazy" decoding="async" width="140" height="44" />
                </div>
            @if($item['link'] !== '')
            </a>
            @else
            </div>
            @endif
            @endforeach
        </div>

    </div>
</section>

<script>
    // Keep the clicked tab in view in the snap-scroll nav on mobile (filtering itself is pure CSS)
    document.addEventListener("DOMContentLoaded", function () {
        var section = document.getElementById("{{ $uid }}-heading");
        var nav = section ? section.closest(".gallery-section").querySelector(".client-tabs-nav") : null;
        if (!nav) return;
        nav.addEventListener("click", function (e) {
            var tab = e.target.closest(".client-tab-label");
            if (tab) tab.scrollIntoView({ behavior: "smooth", block: "nearest", inline: "start" });
        });
    });
</script>
