{{-- Testimonials Grid (v1) - "wall of love": category filter tabs, live counter and review cards with brand logos. Converted from isearch-components trust/testimonials-grid-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Interactive Wall of Love (Tabs + Filterable Grid) - Scoped Styles
         ========================================================================== */
      .wall-of-love-section {
        position: relative;
        overflow: hidden;
        background-color: var(--bg-primary, #ffffff);
      }

      .wall-of-love-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 1200px;
        height: 380px;
        background: radial-gradient(ellipse at top, rgba(7, 79, 174, 0.05) 0%, transparent 70%);
        pointer-events: none;
      }

      .wall-of-love-section .testi-toolbar {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        margin-bottom: 32px;
        padding-bottom: 0;
        border-bottom: none;
      }

      .wall-of-love-section .testi-filter-tabs {
        display: flex;
        align-items: center;
        gap: 6px;
        width: max-content;
        max-width: 100%;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 6px;
        margin-inline: auto;
        background: #ffffff;
        border: 1px solid var(--border-light, #e2e8f0);
        border-radius: var(--radius-full, 9999px);
        box-shadow: 0 4px 18px rgba(11, 36, 71, 0.04), 0 1px 3px rgba(11, 36, 71, 0.02);
      }

      .wall-of-love-section .testi-filter-tabs::-webkit-scrollbar {
        display: none;
      }

      .wall-of-love-section .testi-tab-btn {
        appearance: none;
        background: transparent;
        color: var(--text-body, #334155);
        border: 1px solid transparent;
        padding: 8px 20px;
        border-radius: var(--radius-full, 9999px);
        font-family: var(--font-body);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        touch-action: manipulation;
        scroll-snap-align: center;
        flex-shrink: 0;
        white-space: nowrap;
      }

      .wall-of-love-section .testi-tab-btn:hover {
        background: #f1f5f9;
        color: var(--text-dark, #0f172a);
      }

      .wall-of-love-section .testi-tab-btn.is-active {
        background: var(--color-primary, #074fae);
        color: #ffffff;
        border-color: var(--color-primary, #074fae);
        box-shadow: 0 4px 12px rgba(7, 79, 174, 0.25);
      }

      .wall-of-love-section .testi-counter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 24px;
      }

      .wall-of-love-section .testi-counter-text {
        font-family: var(--font-body);
        font-size: 0.875rem;
        color: var(--text-muted, #64748b);
      }

      .wall-of-love-section .wall-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
      }

      .wall-of-love-section .testi-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 18px;
        padding: 26px 24px 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 18px rgba(11, 36, 71, 0.04), 0 1px 3px rgba(11, 36, 71, 0.02);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        position: relative;
        touch-action: manipulation;
      }

      .wall-of-love-section .testi-card:hover {
        transform: translateY(-5px);
        border-color: rgba(7, 79, 174, 0.3);
        box-shadow: 0 18px 36px -8px rgba(7, 79, 174, 0.12), 0 4px 12px rgba(11, 36, 71, 0.04);
      }

      .wall-of-love-section .testi-card.is-hidden {
        display: none;
      }

      .wall-of-love-section .testi-card-body {
        flex-grow: 1;
        margin-bottom: 24px;
      }

      .wall-of-love-section .testi-card-quote {
        font-family: var(--font-body);
        font-size: 0.96rem;
        line-height: 1.68;
        color: var(--text-body, #334155);
        margin-bottom: 0;
      }

      .wall-of-love-section .testi-card-quote mark {
        background: transparent;
        color: var(--color-primary, #074fae);
        font-weight: 600;
        padding: 0;
      }

      .wall-of-love-section .testi-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
        gap: 16px;
      }

      .wall-of-love-section .testi-author-meta {
        display: flex;
        align-items: center;
        min-width: 0;
        flex: 1 1 auto;
      }

      .wall-of-love-section .testi-author-info strong {
        display: block;
        font-family: var(--font-headings);
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-dark, #0f172a);
        line-height: 1.25;
      }

      .wall-of-love-section .testi-author-info span {
        display: block;
        font-family: var(--font-body);
        font-size: 0.8125rem;
        color: var(--text-muted, #64748b);
        line-height: 1.35;
        margin-top: 2px;
      }

      .wall-of-love-section .testi-brand-logo-wrap {
        max-width: 140px;
        min-height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
      }

      .wall-of-love-section .testi-brand-logo {
        max-height: 44px;
        max-width: 135px;
        width: auto;
        height: auto;
        object-fit: contain;
        filter: none;
        opacity: 1;
        transition: transform 0.25s ease;
      }

      .wall-of-love-section .testi-card:hover .testi-brand-logo {
        transform: scale(1.06);
      }

      .wall-of-love-section .testi-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 18px;
        display: none;
      }

      .wall-of-love-section .testi-empty-state.is-visible {
        display: block;
      }

      @media (max-width: 1199.98px) {
        .wall-of-love-section .wall-grid {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (max-width: 767.98px) {
        .wall-of-love-section .wall-grid {
          grid-template-columns: 1fr;
        }
        .wall-of-love-section .testi-toolbar {
          padding-bottom: 14px;
          margin-bottom: 24px;
        }
        .wall-of-love-section .testi-filter-tabs {
          width: 100%;
          padding-inline: 12px;
        }
        .wall-of-love-section .testi-tab-btn {
          scroll-snap-align: start;
        }
        .wall-of-love-section .testi-counter-bar {
          flex-direction: column;
          align-items: flex-start;
          gap: 10px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .wall-of-love-section .testi-card,
        .wall-of-love-section .testi-brand-logo,
        .wall-of-love-section .testi-tab-btn {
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
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'wall-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $dir = 'assets/frontend/images/sections/partners-logos/';
    $slug = fn ($value) => \Illuminate\Support\Str::slug(trim(strip_tags((string) $value)));

    // Filter tabs: the key is matched against each review's category
    $filters = collect(!empty($content['filters']) ? $content['filters'] : [
            ['label' => 'Enterprise SEO', 'key' => 'enterprise'],
            ['label' => 'AI Search &amp; GEO', 'key' => 'ai-search'],
            ['label' => 'E-Commerce &amp; D2C', 'key' => 'ecommerce'],
            ['label' => 'Local &amp; Travel', 'key' => 'local-travel'],
            ['label' => 'B2B &amp; Industrial', 'key' => 'b2b'],
        ])
        ->map(fn ($filter) => ['label' => $filter['label'] ?? '', 'key' => $slug(($filter['key'] ?? '') ?: ($filter['label'] ?? ''))])
        ->filter(fn ($filter) => $filter['key'] !== '' && $filter['key'] !== 'all' && filled(trim(strip_tags($filter['label']))))
        ->unique('key')
        ->values();

    $reviews = collect(!empty($content['reviews']) ? $content['reviews'] : [
            ['quote' => '"iSearch Solution rebuilt our international category architecture from the ground up. In under 14 months, our non-brand organic transactions surged by 342%, and we now dominate Google AI Overviews across UK and European eyewear searches."', 'name' => 'Elena Rostova', 'role' => 'VP Digital Growth, Lenskart', 'category' => 'ecommerce', 'logo' => $dir . 'lenskart.webp', 'logo_alt' => 'Lenskart'],
            ['quote' => '"Managing a platform with over 2 million URLs seemed like an indexation labyrinth. iSearch eliminated crawl bloat, stabilized faceted filters, and got our Core Web Vitals into green. Our enterprise freight quote volume grew by 285%."', 'name' => 'Marcus Vance', 'role' => 'Chief Marketing Officer, Velox Group', 'category' => 'enterprise', 'logo' => $dir . 'agarwal-packers-logo.webp', 'logo_alt' => 'Velox'],
            ['quote' => '"Local intent capture was completely overhauled across our regional travel hubs. Map pack rankings rose to #1 across 42 metro locations, directly yielding a 410% surge in qualified direct phone inquiries and booked weekend itineraries."', 'name' => 'Claire Beaumont', 'role' => 'Managing Director, Cognix Voyages', 'category' => 'local-travel', 'logo' => $dir . 'groweon.webp', 'logo_alt' => 'Cognix'],
            ['quote' => '"Handling 25x seasonal traffic spikes during festive shopping windows without server crashes or indexing drops used to be our biggest nightmare. iSearch executed deep edge caching and structured schema that boosted festive revenue by 480%."', 'name' => 'Devendra Patel', 'role' => 'Founder &amp; CEO, RakhiBazaar', 'category' => 'ecommerce', 'logo' => $dir . 'rakhibazaar.webp', 'logo_alt' => 'RakhiBazaar'],
            ['quote' => '"Our moving and logistics business was struggling against aggregators with massive ad budgets. iSearch helped us dominate hyper-local Google Business Profiles and local service schema, tripling our commercial quote inquiries."', 'name' => 'Liam Gallagher', 'role' => 'Head of Operations, Helpful Movers', 'category' => 'local-travel', 'logo' => $dir . 'helpful-movers.webp', 'logo_alt' => 'Helpful Movers'],
            ['quote' => '"When ChatGPT and Perplexity started answering travel queries directly, our referral traffic felt threatened. iSearch engineered knowledge graph entities and source citations that made our brand the recommended answer engine source."', 'name' => 'Sophia Lindqvist', 'role' => 'Chief Digital Officer, Tailored Tours', 'category' => 'ai-search', 'logo' => $dir . 'Tailored-Tours.webp', 'logo_alt' => 'Tailored Tours'],
            ['quote' => '"In industrial EPC engineering, transactions are multi-million-pound contracts. iSearch crafted technical whitepapers and authoritative B2B landing pages that generated 64 qualified international EPC bids in a single fiscal year."', 'name' => 'Rajesh Singhal', 'role' => 'VP Corporate Communications, NuBerg EPC', 'category' => 'b2b', 'logo' => $dir . 'nuberghfd.webp', 'logo_alt' => 'NuBerg'],
            ['quote' => '"Healthcare SEO requires uncompromising medical review protocols and YMYL compliance. iSearch structured author consensus profiles, physician reviewed citations, and schema markup that insulated us from volatile core updates."', 'name' => 'Dr. Aris Thorne', 'role' => 'Head of Medical Affairs, Apex Health', 'category' => 'enterprise', 'logo' => $dir . 'dr-reddys-logo.webp', 'logo_alt' => 'Apex Health'],
            ['quote' => '"Our premium organic wellness brand scaled from niche recognition to market leadership. Organic product schema, Google Merchant optimization, and visual search targeting grew our subscription repeat customer revenue by 310%."', 'name' => 'Meera Kapoor', 'role' => 'Co-Founder &amp; CMO, Neo Essential Oils', 'category' => 'ecommerce', 'logo' => $dir . 'neoessentialoil.webp', 'logo_alt' => 'Neo Essential Oils'],
            ['quote' => '"Before working with iSearch, 80% of our marketing budget went to costly online aggregators. Today, our localized travel portal ranks in top 3 for over 600 experiential tour itineraries, saving us thousands in commission fees every month."', 'name' => 'S. R. Natarajan', 'role' => 'Director, South Tourism', 'category' => 'local-travel', 'logo' => $dir . 'southtourism.webp', 'logo_alt' => 'South Tourism'],
            ['quote' => '"Maintaining an authority directory requires relentless internal linking and clean architecture. iSearch eliminated duplicate listings, implemented automated canonical hierarchies, and boosted directory page impressions by 450%."', 'name' => 'Vikram Joshi', 'role' => 'General Manager, SurfIndia Portal', 'category' => 'b2b', 'logo' => $dir . 'surfindia.webp', 'logo_alt' => 'SurfIndia'],
            ['quote' => '"Launching in 8 regional languages across US, UK, and APAC required sophisticated hreflang routing. iSearch eliminated cannibalization across territories and increased cross-border organic luxury retail revenue by 265%."', 'name' => 'Hannah Brooks', 'role' => 'E-Commerce Director, UrbanLuxe Fashion', 'category' => 'enterprise', 'logo' => $dir . 'darjuv9export.webp', 'logo_alt' => 'UrbanLuxe'],
            ['quote' => '"Our developer communication API faced stiff competition from well-funded US competitors. iSearch devised programmatic comparison hubs and developer documentation SEO that slashed our cost per trial acquisition by 62%."', 'name' => 'Tariq Al-Mansoor', 'role' => 'VP Growth, TrueSend Communications', 'category' => 'b2b', 'logo' => $dir . 'project-multi-pest.webp', 'logo_alt' => 'TrueSend'],
            ['quote' => '"Scaling city-level landing pages across 120+ operating territories without tripping doorway page filters was a challenge. iSearch engineered custom, dynamic localized entity data that converted high-intent relocators at record rates."', 'name' => 'Harshita Rao', 'role' => 'Digital Marketing Lead, The Packers Movers', 'category' => 'local-travel', 'logo' => $dir . 'thepackersmovers.webp', 'logo_alt' => 'The Packers Movers'],
            ['quote' => '"Thanks to iSearch Solution, our travel agency completely phased out unprofitable Google Ads budgets. Organic search and generative AI answer engines drive 78% of our premium guided tour bookings at zero marginal ad spend."', 'name' => 'Ananya Sen', 'role' => 'Head of Digital, WayToIndia', 'category' => 'ai-search', 'logo' => $dir . 'waytoindia.webp', 'logo_alt' => 'WayToIndia'],
        ])
        ->filter(fn ($review) => filled(trim(strip_tags($review['quote'] ?? ''))))
        ->map(fn ($review) => $review + [
            'category_key' => $slug($review['category'] ?? ''),
            'logo_url'     => section_image($review['logo'] ?? ''),
        ])
        ->values();

    $allText = $get('all_filter_text', 'All Stories');
    // {shown} and {total} are replaced in the counter text, also when a tab is clicked
    $counterText = $get('counter_text', 'Showing {shown} of {total} verified client reviews');
    $badge = $get('badge', 'Testimonials');
@endphp

<section class="section-clean wall-of-love-section" id="{{ strip_tags($get('section_id', 'wall-of-love')) }}" aria-labelledby="{{ $uid }}-heading" data-wall="{{ $uid }}">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center mb-4">
            @unless($hidden($badge))
            <span class="badge badge-primary">{!! $badge !!}</span>
            @endunless
            <h2 id="{{ $uid }}-heading" class="section-title mb-0">
                {!! $get('heading', 'Verified Reviews &amp; <span class="ac">Success Stories</span>') !!}
            </h2>
        </div>

        @if($filters->isNotEmpty())
        <div class="testi-toolbar" role="toolbar" aria-label="Testimonial category filters">
            <div class="testi-filter-tabs" role="tablist">
                <button type="button" class="testi-tab-btn is-active" role="tab" aria-selected="true" data-filter="all">
                    <span>{!! $allText !!}</span>
                </button>
                @foreach($filters as $filter)
                <button type="button" class="testi-tab-btn" role="tab" aria-selected="false" data-filter="{{ $filter['key'] }}">
                    <span>{!! $filter['label'] !!}</span>
                </button>
                @endforeach
            </div>
        </div>
        @endif

        @unless($hidden($counterText))
        <div class="testi-counter-bar">
            <span class="testi-counter-text" data-template="{{ strip_tags($counterText) }}">
                {{ str_replace(['{shown}', '{total}'], [$reviews->count(), $reviews->count()], strip_tags($counterText)) }}
            </span>
        </div>
        @endunless

        <div class="wall-grid">
            @foreach($reviews as $review)
            @php $company = trim(strip_tags($review['logo_alt'] ?? '')) ?: trim(strip_tags($review['name'] ?? '')); @endphp
            <article class="testi-card" data-category="{{ $review['category_key'] }}">
                <div class="testi-card-body">
                    <p class="testi-card-quote">{!! $review['quote'] !!}</p>
                </div>

                <div class="testi-card-footer">
                    <div class="testi-author-meta">
                        <div class="testi-author-info">
                            <strong>{!! $review['name'] ?? '' !!}</strong>
                            @if(filled(strip_tags($review['role'] ?? '')))
                            <span>{!! $review['role'] !!}</span>
                            @endif
                        </div>
                    </div>
                    @if($review['logo_url'] !== '')
                    <div class="testi-brand-logo-wrap">
                        <img src="{{ $review['logo_url'] }}" alt="{{ $company }}" class="testi-brand-logo" loading="lazy" width="120" height="38" />
                    </div>
                    @endif
                </div>
            </article>
            @endforeach

            <div class="testi-empty-state">
                <svg class="icon-svg mb-3" width="40" height="40" style="color: var(--text-muted);" aria-hidden="true">
                    <use href="{{ $iconSprite }}#user-search-01-stroke-rounded"></use>
                </svg>
                <h3 class="h5 font-weight-600 mb-2">{!! $get('empty_title', 'No Reviews Found Matching Your Criteria') !!}</h3>
                <p class="text-muted mb-3">{!! $get('empty_text', 'Try selecting a different industry category tab.') !!}</p>
                <button type="button" class="btn btn-secondary btn-sm testi-reset-btn">{!! $get('reset_text', 'Reset All Filters') !!}</button>
            </div>
        </div>
    </div>
</section>

<script>
    // Category filter - scoped to this section, so the section can be used more than once on a page
    document.addEventListener("DOMContentLoaded", function () {
        var section = document.querySelector('[data-wall="{{ $uid }}"]');
        if (!section) return;

        var tabBtns = section.querySelectorAll(".testi-tab-btn");
        var cards = section.querySelectorAll(".testi-card");
        var counterEl = section.querySelector(".testi-counter-text");
        var emptyStateEl = section.querySelector(".testi-empty-state");
        var resetBtn = section.querySelector(".testi-reset-btn");
        var activeCategory = "all";

        function applyFilters() {
            var visibleCount = 0;
            cards.forEach(function (card) {
                var show = activeCategory === "all" || card.getAttribute("data-category") === activeCategory;
                card.classList.toggle("is-hidden", !show);
                if (show) visibleCount++;
            });
            if (counterEl) {
                counterEl.textContent = (counterEl.getAttribute("data-template") || "")
                    .replace("{shown}", visibleCount)
                    .replace("{total}", cards.length);
            }
            if (emptyStateEl) {
                emptyStateEl.classList.toggle("is-visible", visibleCount === 0);
            }
        }

        function activate(filter) {
            activeCategory = filter;
            tabBtns.forEach(function (b) {
                var isActive = b.getAttribute("data-filter") === filter;
                b.classList.toggle("is-active", isActive);
                b.setAttribute("aria-selected", isActive ? "true" : "false");
                if (isActive) b.scrollIntoView({ behavior: "smooth", block: "nearest", inline: "center" });
            });
            applyFilters();
        }

        tabBtns.forEach(function (btn) {
            btn.addEventListener("click", function () {
                activate(btn.getAttribute("data-filter") || "all");
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener("click", function () {
                activate("all");
            });
        }

        applyFilters();
    });
</script>
