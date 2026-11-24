{{-- CMS Platforms Grid (v1). Converted from cms-platforms-v1.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
      .cms-platforms-section {
        overflow: hidden;
      }

      .platforms-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-6);
      }

      .platform-card {
        background: var(--bg-primary);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-xl);
        padding: clamp(22px, 3vw, 32px) clamp(18px, 2.5vw, 26px);
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                    border-color 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        touch-action: manipulation;
        will-change: transform, box-shadow;
      }

      .platform-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        transform: scaleX(0);
        transform-origin: left;
      }

      .platform-card:hover,
      .platform-card:focus-within {
        border-color: rgba(7, 79, 174, 0.25);
        box-shadow: var(--shadow-lg);
        transform: translateY(-6px);
      }

      .platform-card:hover::before,
      .platform-card:focus-within::before {
        transform: scaleX(1);
      }

      .platform-card:focus-within {
        outline: 2px solid var(--color-primary);
        outline-offset: 4px;
      }

      /* Platform Accent Color Bars */
      .pc-wp::before { background: #21759b; }
      .pc-shopify::before { background: #96bf48; }
      .pc-drupal::before { background: #0678be; }
      .pc-joomla::before { background: #f97b2c; }
      .pc-magento::before { background: #ee672f; }
      .pc-custom::before { background: var(--color-primary); }

      /* Platform Logo Wrappers */
      .platform-logo-wrap {
        width: 54px;
        height: 54px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: var(--space-5);
        color: var(--color-white);
        transition: var(--transition-smooth);
        flex-shrink: 0;
      }

      .platform-logo-wrap svg {
        width: 28px;
        height: 28px;
        color: inherit;
        fill: currentColor;
      }

      .pc-wp .platform-logo-wrap { background: #21759b; }
      .pc-shopify .platform-logo-wrap { background: #96bf48; }
      .pc-drupal .platform-logo-wrap { background: #0678be; }
      .pc-joomla .platform-logo-wrap { background: #f97b2c; }
      .pc-magento .platform-logo-wrap { background: #ee672f; }
      .pc-custom .platform-logo-wrap { background: var(--color-primary); }

      .pc-magento .platform-logo-wrap svg {
        fill: #ffffff !important;
        color: #ffffff !important;
      }

      .platform-card:hover .platform-logo-wrap,
      .platform-card:focus-within .platform-logo-wrap {
        transform: rotate(-6deg) scale(1.06);
      }

      /* Best / Popular Badge */
      .pc-best-badge {
        position: absolute;
        top: 18px;
        right: 18px;
        background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-primary) 100%);
        color: var(--color-white);
        font-size: 0.6875rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: var(--radius-full);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        box-shadow: 0 2px 10px rgba(7, 79, 174, 0.22);
      }

      /* Card Title & Typography */
      .platform-card .card-title {
        font-size: clamp(1.15rem, 1.3vw, 1.28rem);
        margin-bottom: var(--space-2, 8px);
        color: var(--text-main);
        transition: color 0.2s ease;
      }

      .platform-card:hover .card-title,
      .platform-card:focus-within .card-title {
        color: var(--color-primary);
      }

      .platform-card .card-desc {
        margin-bottom: var(--space-5, 20px);
        flex-grow: 1;
      }

      /* Capability Tag Pills */
      .platform-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: auto;
      }

      .platform-tag {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: var(--radius-pill);
        background: var(--color-primary-light);
        color: var(--color-primary);
        letter-spacing: 0.01em;
      }

      /* Responsive Grid */
      @media (max-width: 1024px) {
        .platforms-grid {
          grid-template-columns: repeat(2, 1fr);
          gap: 20px;
        }
      }

      @media (max-width: 640px) {
        .platforms-grid {
          grid-template-columns: 1fr;
          gap: 16px;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        .platform-card,
        .platform-card::before,
        .platform-logo-wrap {
          transition: none !important;
          transform: none !important;
        }
      }

      /* Card accent colour comes from the page builder (--pc-accent) */
      .platform-card {
        --pc-accent: var(--color-primary);
      }

      .platform-card::before,
      .platform-card .platform-logo-wrap {
        background: var(--pc-accent);
      }
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'cmsp-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $lines = fn ($text) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)), fn ($l) => $l !== ''));
    $color = fn ($raw) => preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i', trim(strip_tags((string) $raw))) ? trim(strip_tags((string) $raw)) : null;

    $platforms = collect(!empty($content['platforms']) ? $content['platforms'] : [
            ['title' => 'WordPress', 'description' => 'As a trusted CMS solutions company, we shape it around your needs, so your team can handle updates, pages, and content without digging through complicated menus.', 'icon' => 'wordpress-stroke-rounded', 'color' => '#21759b', 'badge' => 'Most Popular', 'tags' => "Theme Development\nPlugin Dev\nWooCommerce\nMultisite"],
            ['title' => 'Shopify', 'description' => 'We build Shopify stores that are easy to manage and ready for growth. Products, collections, orders, all handled in one clean setup.', 'icon' => 'shopify-stroke-rounded', 'color' => '#96bf48', 'tags' => "Custom Theme\nShopify Plus\nApp Integration\nLiquid Dev"],
            ['title' => 'Drupal', 'description' => 'If your platform handles large amounts of content, multiple users, or different languages, Drupal gives you the structure to manage it all.', 'icon' => 'drupal-icon', 'color' => '#0678be', 'tags' => "Module Dev\nMultilingual\nEnterprise\nMigrations"],
            ['title' => 'Joomla', 'description' => 'We set it up in a way that keeps your content easy to manage while giving you full control over your website.', 'icon' => 'joomla-brands-solid', 'color' => '#f97b2c', 'tags' => "Extension Dev\nTemplate Dev\nCommunity Sites\nUpgrades"],
            ['title' => 'Magento / Adobe Commerce', 'description' => 'We build Magento platforms with advanced features, custom setups, and strong performance so your store runs smoothly at every stage.', 'icon' => 'adobe-commerce', 'color' => '#ee672f', 'tags' => "Custom Modules\nB2B Commerce\nMulti-Store\nPerformance"],
            ['title' => 'Custom / Headless CMS', 'description' => 'We build your CMS from the ground up so every feature, every workflow, and every page works exactly how you want.', 'icon' => 'code-simple-stroke-rounded', 'color' => '', 'tags' => "Headless\nREST + GraphQL\nNext.js / Nuxt\nFully Custom"],
        ])
        ->filter(fn ($platform) => filled(trim(strip_tags($platform['title'] ?? ''))))
        ->values();
@endphp

<section class="section-clean section-clean--surface cms-platforms-section" id="{{ strip_tags($get('section_id', 'cms-platforms')) }}" aria-labelledby="{{ $uid }}-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $get('badge', 'CMS Platforms') !!}</div>
            <h2 id="{{ $uid }}-title" class="section-title">
                {!! $get('heading', 'Expert CMS Development <span class="ac">Across Every Platform</span>') !!}
            </h2>
            <p class="section-desc">
                {!! $get('description', 'Leading as a CMS development agency, we don\'t push one platform on everyone. We listen, plan, and build something that matches your day-to-day work.') !!}
            </p>
        </div>

        <ul class="platforms-grid list-unstyled m-0 p-0" role="list">
            @foreach($platforms as $platform)
            @php($accent = $color($platform['color'] ?? ''))
            <li role="listitem">
                <article class="platform-card" itemscope itemtype="https://schema.org/Service" @if($accent) style="--pc-accent: {{ $accent }};" @endif>
                    <meta itemprop="serviceType" content="{{ strip_tags($platform['title']) }}" />
                    <meta itemprop="provider" content="iSearch Solution" />
                    @if(filled($platform['badge'] ?? null))
                        <span class="pc-best-badge">{!! $platform['badge'] !!}</span>
                    @endif
                    <div class="platform-logo-wrap" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <use href="{{ $iconSprite }}#{{ icon_id($platform['icon'] ?? '', 'code-simple-stroke-rounded') }}"></use>
                        </svg>
                    </div>
                    <h3 class="card-title line-clamp-1" itemprop="name">{!! $platform['title'] !!}</h3>
                    @if(filled($platform['description'] ?? null))
                        <p class="card-desc line-clamp-3" itemprop="description">{!! $platform['description'] !!}</p>
                    @endif
                    @if($tags = $lines($platform['tags'] ?? ''))
                        <div class="platform-tags" aria-label="{{ strip_tags($platform['title']) }} Capabilities">
                            @foreach($tags as $tag)
                                <span class="platform-tag">{!! $tag !!}</span>
                            @endforeach
                        </div>
                    @endif
                </article>
            </li>
            @endforeach
        </ul>
    </div>
</section>
