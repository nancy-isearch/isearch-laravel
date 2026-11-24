{{-- Industries We Serve - image card carousel (v1). Converted from industries-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .ind-section {
        overflow: hidden;
      }

      .ind-swiper {
        overflow: hidden;
        padding-bottom: 50px;
        position: relative;
        --swiper-theme-color: var(--color-primary);
      }

      .ind-card {
        border-radius: var(--radius-xl);
        overflow: hidden;
        position: relative;
        height: clamp(320px, 40vw, 380px);
        background-color: var(--color-primary);
        content-visibility: auto;
        contain-intrinsic-size: 380px;
        touch-action: manipulation;
        transition: var(--transition-smooth);
      }

      .ind-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--img-hover-transition);
        display: block;
        aspect-ratio: 360 / 380;
      }

      .ind-card:hover img,
      .ind-card:focus-within img {
        transform: scale(var(--img-hover-scale));
      }

      .ind-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.05) 20%, rgba(7, 79, 174, 0.95) 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: clamp(18px, 3vw, 24px);
        color: var(--color-white);
        z-index: 2;
      }

      .ind-overlay .card-title {
        margin-bottom: var(--space-2);
        line-height: 1.3;
      }

      .ind-overlay .card-desc {
        line-height: 1.45;
        margin-bottom: 0;
      }

      /* Swiper Pagination Bullets using Global Design Tokens */
      .ind-swiper .swiper-pagination-bullet {
        width: 10px;
        height: 10px;
        background: var(--color-primary);
        opacity: 0.35;
        transition: var(--transition-smooth);
      }

      .ind-swiper .swiper-pagination-bullet-active {
        opacity: 1;
        width: 26px;
        border-radius: var(--radius-sm);
      }

      /* Keyboard Focus Outline */
      .ind-card:focus-within {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
      }

      @media (prefers-reduced-motion: reduce) {
        .ind-card img,
        .ind-card {
          transition: none !important;
          transform: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $uid = 'ind-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    $industries = collect(!empty($content['industries']) ? $content['industries'] : [
            ['title' => 'SaaS &amp; Tech Companies', 'description' => 'Increase product visibility and generate qualified leads with our expert SaaS link-building agency.', 'image' => 'assets/frontend/images/card-img/saas-card-img-98333.webp'],
            ['title' => 'E-commerce Businesses', 'description' => 'Drive more shoppers to your online store, strengthen product and category pages, and build website authority.', 'image' => 'assets/frontend/images/card-img/e-commerce-card-img.webp'],
            ['title' => 'Local Businesses', 'description' => 'Reach more customers in your area through local backlinks to improve local search visibility and build trust.', 'image' => 'assets/frontend/images/card-img/small-businesses-startups.webp'],
            ['title' => 'Healthcare &amp; Financial Services', 'description' => 'Earn backlinks from trusted websites and build credibility in highly competitive sectors.', 'image' => 'assets/frontend/images/card-img/healthcare-card-img.webp'],
            ['title' => 'Real Estate Companies', 'description' => 'Increase your visibility with strategic backlinks that help buyers, sellers, and investors discover your properties.', 'image' => 'assets/frontend/images/card-img/real-estate-card-img.webp'],
            ['title' => 'Travel &amp; Hospitality Brands', 'description' => 'Reach more travellers through high-quality backlinks from relevant travel, tourism, and lifestyle websites.', 'image' => 'assets/frontend/images/card-img/travel-card-img.webp'],
        ])
        ->filter(fn ($industry) => filled(trim(strip_tags($industry['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean section-clean--surface ind-section" id="{{ strip_tags($get('section_id', 'industries-we-serve')) }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $get('badge', 'Who We Help') !!}</div>
            <h2 id="{{ $uid }}-title" class="section-title">
                {!! $get('heading', 'Link Building That Works <span class="ac">for Every Industry</span>') !!}
            </h2>
            <p class="section-desc">
                {!! $get('description', 'No matter your industry, the right backlinks build trust and drive sustainable growth. That\'s where our link-building solutions can help.') !!}
            </p>
        </div>

        <div class="swiper ind-swiper" id="{{ $uid }}-swiper" role="region" aria-roledescription="carousel" aria-label="{{ html_entity_decode(strip_tags($get('heading', 'Industries We Serve'))) }} Carousel">
            <ul class="swiper-wrapper list-unstyled m-0 p-0" role="list">
                @foreach($industries as $index => $industry)
                @php
                    $title = html_entity_decode(strip_tags($industry['title']));
                    $link = trim(strip_tags($industry['link'] ?? ''));
                @endphp
                <li class="swiper-slide" role="listitem" aria-roledescription="slide" aria-label="{{ $index + 1 }} of {{ $industries->count() }}: {{ $title }}">
                    <article class="ind-card img-zoom-hover" itemscope itemtype="https://schema.org/Service">
                        <meta itemprop="serviceType" content="{{ $title }}" />
                        <meta itemprop="provider" content="iSearch Solution" />
                        @if(filled($industry['image'] ?? null))
                            <img src="{{ $imageUrl($industry['image']) }}" alt="" role="presentation" aria-hidden="true" width="360" height="380" loading="lazy" decoding="async" />
                        @endif
                        <div class="ind-overlay">
                            <h3 class="card-title card-title-white line-clamp-1" itemprop="name" title="{{ $title }}">
                                @if($link !== '')
                                    <a href="{{ $link }}" class="stretched-link text-white text-decoration-none">
                                        {!! $industry['title'] !!}
                                        <span class="visually-hidden">(learn more)</span>
                                    </a>
                                @else
                                    {!! $industry['title'] !!}
                                @endif
                            </h3>
                            @if(filled($industry['description'] ?? null))
                                <p class="card-desc card-desc-white line-clamp-3" itemprop="description">{!! $industry['description'] !!}</p>
                            @endif
                        </div>
                    </article>
                </li>
                @endforeach
            </ul>
            <div class="swiper-pagination" aria-label="Carousel pagination"></div>
        </div>
    </div>
</section>

<script>
    // Swiper is loaded by the layout after the page content, so wait for DOMContentLoaded
    document.addEventListener("DOMContentLoaded", function () {
        var el = document.getElementById("{{ $uid }}-swiper");
        if (typeof Swiper === "undefined" || !el) return;

        new Swiper(el, {
            slidesPerView: 1.15,
            spaceBetween: 16,
            grabCursor: true,
            keyboard: { enabled: true },
            pagination: {
                el: el.querySelector(".swiper-pagination"),
                clickable: true,
            },
            breakpoints: {
                480: { slidesPerView: 1.4, spaceBetween: 16 },
                640: { slidesPerView: 2.2, spaceBetween: 20 },
                1024: { slidesPerView: 3.2, spaceBetween: 24 },
                1280: { slidesPerView: 4.2, spaceBetween: 24 }
            }
        });
    });
</script>
