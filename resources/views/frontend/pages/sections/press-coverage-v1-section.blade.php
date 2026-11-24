{{-- Press Coverage & News - media mention cards with a year filter (v1). Converted from press-coverage-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      /* ==========================================================================
         Press Coverage & News Component Styles (Scoped)
         ========================================================================== */

      /* Year Filter Navigation (Centered on desktop, horizontal snap-scroll on mobile) */
      .press-coverage-section .year-filter-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 24px;
        margin-bottom: 40px;
        width: 100%;
      }

      .press-coverage-section .year-filter-nav {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: nowrap;
        gap: 6px;
        background: var(--bg-primary, #ffffff);
        padding: 6px 8px;
        border-radius: 60px;
        border: 1px solid var(--border-light, rgba(7, 79, 174, 0.12));
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE/Edge */
        scroll-padding-inline: 8px;
      }

      .press-coverage-section .year-filter-nav::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
      }

      .press-coverage-section .year-filter-btn {
        background: transparent;
        border: none;
        outline: none;
        padding: 8px 22px;
        font-family: var(--font-headings, inherit);
        font-size: 14.5px;
        font-weight: 600;
        color: var(--text-muted, #64748b);
        border-radius: var(--radius-pill, 50px);
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        touch-action: manipulation;
        flex-shrink: 0;
        scroll-snap-align: center;
      }

      .press-coverage-section .year-filter-btn:hover {
        color: var(--color-primary, #074fae);
        background: var(--color-primary-light, rgba(7, 79, 174, 0.06));
      }

      .press-coverage-section .year-filter-btn.active {
        background: var(--color-primary, #074fae);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(7, 79, 174, 0.28);
      }

      .press-coverage-section .news-item {
        transition: opacity 0.3s ease, transform 0.3s ease;
      }

      .press-coverage-section .news-item.is-hidden {
        display: none !important;
      }

      /* Modern Media Coverage Cards */
      .press-coverage-section .news-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-light, #e2e8f0);
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        color: inherit;
        position: relative;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: var(--shadow-xs, 0 4px 18px rgba(15, 23, 42, 0.04));
        cursor: default;
      }

      .press-coverage-section .news-card:hover {
        border-color: #93c5fd;
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(7, 79, 174, 0.1);
      }

      .press-coverage-section .news-card:focus-within {
        outline: 2px solid var(--color-primary, #074fae);
        outline-offset: 4px;
      }

      .press-coverage-section .media-logo-banner {
        background: var(--bg-secondary, #f8fafc);
        border-bottom: 1px solid #edf2f7;
        padding: 24px 28px;
        height: 110px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: background 0.3s ease;
      }

      .press-coverage-section .news-card .media-logo-banner.banner-dark,
      .press-coverage-section .news-card .media-logo-banner.is-dark {
        background: #0f172a;
        border-bottom: 1px solid #1e293b;
      }

      .press-coverage-section .news-card .media-logo-img {
        max-height: 48px;
        max-width: 220px;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .press-coverage-section .news-card:hover .media-logo-img {
        transform: scale(1.08);
      }

      .press-coverage-section .news-card .card-body-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
      }

      .press-coverage-section .news-card .media-source-tag {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-primary, #074fae);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 7px;
      }

      .press-coverage-section .news-card .media-source-tag .icon--cc {
        width: 14px;
        height: 14px;
        color: var(--color-primary, #074fae);
        flex-shrink: 0;
      }

      .press-coverage-section .news-card .card-title {
        font-family: var(--font-headings);
        font-size: 1.12rem;
        font-weight: 600;
        line-height: 1.4;
        color: var(--text-main, #0b2447);
        margin: 0 0 22px;
        flex: 1;
      }

      .press-coverage-section .news-card .card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s ease;
        display: inline;
        cursor: pointer;
        touch-action: manipulation;
      }

      .press-coverage-section .news-card .card-title a:hover {
        color: var(--color-primary, #074fae);
      }

      .press-coverage-section .news-card .card-footer-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        font-size: 13px;
        color: var(--text-muted, #64748b);
        margin-top: auto;
      }

      .press-coverage-section .news-card .card-footer-row .date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
      }

      .press-coverage-section .news-card .card-footer-row .date .icon--cc {
        width: 14px;
        height: 14px;
        color: var(--text-muted, #64748b);
        flex-shrink: 0;
      }

      /* Read More Button Link */
      .press-coverage-section .news-card .card-footer-row .read-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-primary, #074fae);
        background: var(--color-primary-light, #e8f0fc);
        padding: 6px 14px;
        border-radius: var(--radius-pill, 50px);
        text-decoration: none;
        transition: all 0.25s ease;
        cursor: pointer;
        touch-action: manipulation;
      }

      .press-coverage-section .news-card .card-footer-row .read-pill:hover,
      .press-coverage-section .news-card:hover .card-footer-row .read-pill {
        background: var(--color-primary, #074fae);
        color: #ffffff;
        transform: translateX(3px);
      }

      .press-coverage-section .news-card .card-footer-row .read-pill .icon--cc {
        width: 13px;
        height: 13px;
        color: currentColor;
        transition: transform 0.25s ease;
        flex-shrink: 0;
      }

      .press-coverage-section .news-card:hover .card-footer-row .read-pill .icon--cc {
        transform: translateX(3px);
      }

      /* Responsive adjustments */
      @media (max-width: 768px) {
        .press-coverage-section .year-filter-wrapper {
          margin-top: 16px;
          margin-bottom: 28px;
          justify-content: flex-start;
        }
        .press-coverage-section .year-filter-nav {
          gap: 6px;
          padding: 6px 8px;
          border-radius: 50px;
          scroll-padding-inline: 8px;
        }
        .press-coverage-section .year-filter-btn {
          padding: 7px 16px;
          font-size: 13.5px;
          scroll-snap-align: start;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .press-coverage-section .news-card,
        .press-coverage-section .news-card .media-logo-img,
        .press-coverage-section .news-card .card-footer-row .read-pill,
        .press-coverage-section .year-filter-btn,
        .press-coverage-section .news-item {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'press-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $logoDir = 'assets/frontend/images/sections/press-coverage-v1/';

    // Year filters: "2025-2026" (a range) or "2024" (one year). A card goes under the first filter its date falls in.
    $filters = collect(!empty($content['filters']) ? $content['filters'] : [
            ['label' => '2025 – 2026', 'years' => '2025-2026'],
            ['label' => '2020 – 2024', 'years' => '2020-2024'],
            ['label' => '2015 – 2019', 'years' => '2015-2019'],
            ['label' => '2010 – 2014', 'years' => '2010-2014'],
        ])
        ->map(function ($filter) {
            preg_match_all('/\d{4}/', strip_tags((string) ($filter['years'] ?? '')), $m);
            if (empty($m[0])) {
                return null;
            }
            [$from, $to] = [(int) min($m[0]), (int) max($m[0])];
            $label = filled(trim(strip_tags($filter['label'] ?? ''))) ? $filter['label'] : ($from === $to ? $from : "{$from} – {$to}");

            return ['label' => $label, 'key' => "{$from}-{$to}", 'from' => $from, 'to' => $to];
        })
        ->filter()
        ->values();

    $items = collect(!empty($content['items']) ? $content['items'] : [
            ['publisher' => 'Hindustan Times', 'logo' => $logoDir . 'ht-logo.svg', 'dark_banner' => 'yes', 'title' => 'iSearch Solution launches AI SEO, AEO and GEO services for brands in the AI search era', 'link' => 'https://www.hindustantimes.com/', 'date' => '2026-03-12'],
            ['publisher' => 'Outlook Magazine', 'logo' => $logoDir . 'logo_outlook.svg', 'dark_banner' => '', 'title' => 'Deelip Kumar on building search authority for brands in a zero-click world', 'link' => 'https://www.outlookindia.com/', 'date' => '2025-10-08'],
            ['publisher' => 'NogenTech', 'logo' => $logoDir . 'nogentech-logo.png', 'dark_banner' => '', 'title' => 'How LLMs and Generative Search Engines choose which brands to recommend', 'link' => 'https://nogentech.com/', 'date' => '2025-06-21'],
            ['publisher' => 'Advertising Review', 'logo' => $logoDir . 'advertising-review-logo.svg', 'dark_banner' => '', 'title' => 'How a Delhi agency helps D2C brands scale organic revenue &amp; conversions', 'link' => 'https://advertisingreview.com/', 'date' => '2024-11-14'],
            ['publisher' => 'Hindustan Times', 'logo' => $logoDir . 'ht-logo.svg', 'dark_banner' => 'yes', 'title' => '5 technical SEO mistakes that quietly cost small businesses organic leads', 'link' => 'https://www.hindustantimes.com/', 'date' => '2023-08-03'],
            ['publisher' => 'Outlook National', 'logo' => $logoDir . 'logo_outlook.svg', 'dark_banner' => '', 'title' => 'iSearch Solution crosses 800 global clients across SEO and web development', 'link' => 'https://www.outlookindia.com/', 'date' => '2022-04-18'],
            ['publisher' => 'Silicon India', 'logo' => $logoDir . 'silicon_logo.png', 'dark_banner' => '', 'title' => 'iSearch Solution named among India\'s 10 Most Promising SEO Companies', 'link' => 'https://www.siliconindia.com/', 'date' => '2018-10-14'],
            ['publisher' => 'Advertising Review', 'logo' => $logoDir . 'advertising-review-logo.svg', 'dark_banner' => '', 'title' => 'How mobile-first indexing reshaped ecommerce search visibility and organic clicks', 'link' => 'https://advertisingreview.com/', 'date' => '2017-07-22'],
            ['publisher' => 'Hindustan Times', 'logo' => $logoDir . 'ht-logo.svg', 'dark_banner' => 'yes', 'title' => 'Emerging digital agencies in Delhi NCR driving international SEO &amp; web projects', 'link' => 'https://www.hindustantimes.com/', 'date' => '2013-05-16'],
        ])
        ->filter(fn ($item) => filled(trim(strip_tags($item['title'] ?? ''))))
        ->map(function ($item) use ($filters) {
            try {
                $date = filled(trim(strip_tags($item['date'] ?? ''))) ? \Illuminate\Support\Carbon::parse(trim(strip_tags($item['date']))) : null;
            } catch (\Throwable $e) {
                $date = null;
            }
            $filter = $date ? $filters->first(fn ($f) => $date->year >= $f['from'] && $date->year <= $f['to']) : null;

            return $item + [
                'date_obj'   => $date,
                'year_key'   => $filter['key'] ?? 'other',
                'logo_url'   => section_image($item['logo'] ?? ''),
                'link_url'   => trim(strip_tags($item['link'] ?? '')),
                'is_dark'    => in_array(strtolower(trim(strip_tags($item['dark_banner'] ?? ''))), ['yes', 'y', '1', 'dark', 'true'], true),
            ];
        })
        ->values();

    $allText = $get('all_filter_text', 'All');
    $readMore = $get('read_more_text', 'Read More');
@endphp

<section class="section-clean press-coverage-section" id="{{ strip_tags($get('section_id', 'press-coverage')) }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            @if(filled(strip_tags($get('badge', 'Press Coverage &amp; News'))))
                <div class="badge badge-primary">{!! $get('badge', 'Press Coverage &amp; News') !!}</div>
            @endif
            <h2 id="{{ $uid }}-title" class="section-title">
                {!! $get('heading', 'Latest Media <span class="ac">Coverage</span>') !!}
            </h2>
            @if(filled(strip_tags($desc = $get('description', 'Featured publications, interviews and coverage from top media outlets.'))))
                <p class="section-desc">{!! $desc !!}</p>
            @endif

            @if($filters->isNotEmpty())
                <div class="year-filter-wrapper" role="toolbar" aria-label="Filter media coverage by year">
                    <div class="year-filter-nav" id="{{ $uid }}-filters" role="tablist">
                        <button type="button" class="year-filter-btn active" data-year="all" role="tab" aria-selected="true">{!! $allText !!}</button>
                        @foreach($filters as $filter)
                            <button type="button" class="year-filter-btn" data-year="{{ $filter['key'] }}" role="tab" aria-selected="false">{!! $filter['label'] !!}</button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <ul class="row g-4 list-unstyled mb-0" id="{{ $uid }}-grid" role="list">
            @foreach($items as $item)
            @php
                $publisher = $item['publisher'] ?? '';
                $plainTitle = trim(strip_tags(html_entity_decode($item['title'])));
            @endphp
            <li class="col-md-6 col-lg-4 news-item" data-year="{{ $item['year_key'] }}" role="listitem">
                <article class="news-card" itemscope itemtype="https://schema.org/NewsArticle">
                    <div class="media-logo-banner {{ $item['is_dark'] ? 'banner-dark' : '' }}">
                        @if($item['logo_url'] !== '')
                            <img src="{{ $item['logo_url'] }}" alt="{{ strip_tags($publisher) }}" class="media-logo-img" width="180" height="42" loading="lazy" decoding="async" />
                        @else
                            <span class="media-logo-img fw-bold">{!! $publisher !!}</span>
                        @endif
                    </div>
                    <div class="card-body-content">
                        @if(filled(strip_tags($publisher)))
                            <div class="media-source-tag">
                                <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#checkmark-badge-02-stroke-rounded"></use></svg>
                                <span itemprop="publisher" itemscope itemtype="https://schema.org/Organization"><span itemprop="name">{!! $publisher !!}</span></span>
                            </div>
                        @endif
                        <h3 class="card-title" itemprop="headline">
                            @if($item['link_url'] !== '')
                                <a href="{{ $item['link_url'] }}" target="_blank" rel="noopener noreferrer">
                                    {!! $item['title'] !!}
                                    <span class="visually-hidden">(opens in a new tab)</span>
                                </a>
                            @else
                                {!! $item['title'] !!}
                            @endif
                        </h3>
                        <div class="card-footer-row">
                            @if($item['date_obj'])
                                <span class="date">
                                    <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#clock-01-stroke-rounded"></use></svg>
                                    <time itemprop="datePublished" datetime="{{ $item['date_obj']->format('Y-m-d') }}">{{ $item['date_obj']->format('F j, Y') }}</time>
                                </span>
                            @endif
                            @if($item['link_url'] !== '' && filled(strip_tags($readMore)))
                                <a href="{{ $item['link_url'] }}" target="_blank" rel="noopener noreferrer" class="read-pill" aria-label="Read more: {{ $plainTitle }}">
                                    {!! $readMore !!}
                                    <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                                    <span class="visually-hidden">(opens in a new tab)</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            </li>
            @endforeach
        </ul>
    </div>
</section>

<script>
    // Year filter - scoped to this section, so the section can be used more than once on a page
    document.addEventListener("DOMContentLoaded", function () {
        var nav = document.getElementById("{{ $uid }}-filters");
        var grid = document.getElementById("{{ $uid }}-grid");
        if (!nav || !grid) return;

        var filterBtns = nav.querySelectorAll(".year-filter-btn");
        var newsItems = grid.querySelectorAll(".news-item");

        filterBtns.forEach(function (btn) {
            btn.addEventListener("click", function () {
                filterBtns.forEach(function (b) {
                    b.classList.remove("active");
                    b.setAttribute("aria-selected", "false");
                });
                btn.classList.add("active");
                btn.setAttribute("aria-selected", "true");

                // Keep the active button centred in the snap-scroll nav on mobile
                btn.scrollIntoView({ behavior: "smooth", block: "nearest", inline: "center" });

                var selectedYear = btn.getAttribute("data-year");

                newsItems.forEach(function (item) {
                    if (selectedYear === "all" || item.getAttribute("data-year") === selectedYear) {
                        item.classList.remove("is-hidden");
                        item.style.opacity = "0";
                        item.style.transform = "translateY(12px)";
                        setTimeout(function () {
                            item.style.opacity = "1";
                            item.style.transform = "translateY(0)";
                        }, 40);
                    } else {
                        item.classList.add("is-hidden");
                    }
                });
            });
        });
    });
</script>
