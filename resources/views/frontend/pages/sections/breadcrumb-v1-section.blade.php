{{-- Breadcrumb navigation with Schema.org BreadcrumbList microdata (v1). Converted from isearch-components common/breadcrumb.html; trail comes from the page builder ($content): parent links + current page (defaults to Home > page name). --}}
<style>
      .breadcrumb.breadcrumb-v1 {
        padding: 14px 0 0;
        background-color: var(--bg-primary, #ffffff);
        border-top: 1px solid var(--border-light, #e2e8f0);
        margin-bottom: 1rem;
        list-style: none;
      }

      /* Breadcrumb Trail Container */
      .breadcrumb-v1 .bc-in {
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: var(--font-body);
        font-size: 14px;
        color: var(--color-text-secondary, #6b7280);
        flex-wrap: wrap;
        line-height: 1.6;
        padding-left: 0;
        margin-bottom: 0;
        list-style: none;
      }

      .breadcrumb-v1 .bc-in .bc-item {
        display: inline-flex;
        align-items: center;
      }

      /* Interactive Path Links - Brand Primary Blue */
      .breadcrumb-v1 .bc-link,
      .breadcrumb-v1 .bc-link span {
        color: var(--color-primary) !important;
        text-decoration: none;
        font-weight: 400;
        transition: color 0.2s ease;
      }

      .breadcrumb-v1 .bc-link:hover,
      .breadcrumb-v1 .bc-link:hover span {
        color: var(--color-primary-hover) !important;
      }

      /* Separator Chevron Icon */
      .breadcrumb-v1 .bc-separator {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--color-text-secondary, #6b7280);
        flex-shrink: 0;
        user-select: none;
        line-height: 1;
      }

      .breadcrumb-v1 .bc-separator .icon--cc {
        --cc-icon-size: 14px;
        --cc-icon-color: var(--color-text-secondary, #6b7280);
        width: var(--cc-icon-size);
        height: var(--cc-icon-size);
        min-width: var(--cc-icon-size);
        min-height: var(--cc-icon-size);
        color: var(--cc-icon-color);
        stroke: currentColor;
        stroke-width: 1.5;
        fill: none;
        display: inline-block;
        vertical-align: middle;
        flex-shrink: 0;
      }

      /* Active / Current Page Label */
      .breadcrumb-v1 .bc-current {
        color: var(--color-text-secondary, #6b7280) !important;
        font-weight: 400;
      }

      @media (prefers-reduced-motion: reduce) {
        .breadcrumb-v1 .bc-link {
          transition: none !important;
        }
      }
</style>

@php
    $content = $content ?? [];
    $iconSprite = local_asset('assets/frontend/icons.svg');

    $trail = collect(!empty($content['items']) ? $content['items'] : [['label' => 'Home', 'link' => '/']])
        ->filter(fn ($item) => filled(trim(strip_tags($item['label'] ?? ''))))
        ->values();

    // Current page: the field, else the page builder page's name
    $current = filled($content['current_label'] ?? null)
        ? $content['current_label']
        : (isset($page) && filled($page->name ?? null) ? e($page->name) : null);
@endphp

<nav class="breadcrumb breadcrumb-v1" aria-label="Breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
    <div class="container-fluid">
        <ol class="bc-in list-unstyled mb-0" role="list">
            @foreach($trail as $item)
                @if(!$loop->first)
                <li class="bc-separator" aria-hidden="true">
                    <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                </li>
                @endif
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="bc-item">
                    <a href="{{ filled($item['link'] ?? null) ? $item['link'] : '/' }}" itemprop="item" class="bc-link">
                        <span itemprop="name">{!! $item['label'] !!}</span>
                    </a>
                    <meta itemprop="position" content="{{ $loop->iteration }}" />
                </li>
            @endforeach

            @if($current)
                @if($trail->isNotEmpty())
                <li class="bc-separator" aria-hidden="true">
                    <svg class="icon--cc" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                </li>
                @endif
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="bc-item" aria-current="page">
                    <span itemprop="name" class="bc-current">{!! $current !!}</span>
                    <meta itemprop="position" content="{{ $trail->count() + 1 }}" />
                </li>
            @endif
        </ol>
    </div>
</nav>
