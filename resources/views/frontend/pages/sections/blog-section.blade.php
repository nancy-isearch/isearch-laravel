<style>
  .blogs-news-section {
    padding-block: var(--section-padding-block, 80px);
    background: linear-gradient(145deg, rgba(255, 0, 208, 0.07) 0%, rgba(0, 200, 255, 0.08) 37%, rgba(0, 100, 88, 0.07) 69%, rgba(7, 79, 174, 0.07) 100%);
    width: 100%;
    overflow: hidden;
  }

  .blogs-news-section .blogs-wrapper {
    display: flex;
    gap: var(--space-10, 40px);
    align-items: center;
  }

  /* Vertical Section Heading */
  .blogs-news-section .blogs-heading {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    font-family: var(--font-headings, "Inter", sans-serif);
    font-size: var(--font-size-section-title-vertical, clamp(2rem, 3.5vw, 2.75rem));
    font-weight: 800;
    letter-spacing: 2px;
    line-height: 1.15;
    max-height: 12ch;
    margin: 0;
    text-align: center;
    color: #333333;
    text-transform: uppercase;
    align-self: center;
    user-select: none;
  }

  .blogs-news-section .blogs-heading span.ac {
    color: #88909b !important;
  }

  /* Semantic Blog List Container */
  .blogs-news-section .blogs-list {
    flex: 1;
    list-style: none;
    padding: 0;
    margin: 0;
  }

  /* Blog Item Card: Transparent with Stretched Clickable Area & Zero CLS */
  .blogs-news-section .blog-item {
    position: relative;
    display: flex;
    gap: var(--space-8, 32px);
    margin-bottom: var(--space-10, 40px);
    align-items: center;
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
    touch-action: manipulation;
  }

  /* Remove bottom margin from the last card */
  .blogs-news-section .blogs-list > li:last-child .blog-item {
    margin-bottom: 0;
  }

  /* Accessible Keyboard Focus Indicator */
  .blogs-news-section .blog-item:focus-within {
    outline: 2px solid var(--color-primary, #074fae);
    outline-offset: 8px;
    border-radius: var(--radius-lg, 12px);
  }

  /* Blog Thumbnail Container - Zero CLS Layout Stability */
  .blogs-news-section .blog-img {
    width: var(--card-img-width-lg, 370px);
    height: var(--card-img-height-lg, 235px);
    aspect-ratio: 370 / 235;
    border-radius: var(--radius-xl, 16px);
    overflow: hidden;
    flex-shrink: 0;
    background-color: var(--bg-surface, #f1f5f9);
    content-visibility: auto;
    contain-intrinsic-size: 370px 235px;
  }

  .blogs-news-section .blog-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1);
    transition: var(--img-hover-transition, transform 0.5s cubic-bezier(0.25, 1, 0.5, 1));
    display: block;
    will-change: transform;
  }

  /* Hover Interaction: Only Image Zoom */
  .blogs-news-section .blog-item:hover .blog-img img,
  .blogs-news-section .blog-item:focus-within .blog-img img {
    transform: scale(var(--img-hover-scale, 1.08));
  }

  /* Blog Content Area */
  .blogs-news-section .blog-content {
    flex: 1;
    min-width: 0;
  }

  /* Heading: 2 Lines Clamped & Semantic Title Link */
  .blogs-news-section .blog-content h3 {
    font-family: var(--font-headings, "Inter", sans-serif);
    font-size: var(--font-size-card-title, 1.35rem);
    font-weight: 600;
    color: var(--text-main, #0b2447);
    margin-bottom: var(--space-3, 12px);
    line-height: 1.35;
  }

  .blogs-news-section .blog-link {
    color: var(--text-main, #0b2447);
    text-decoration: none;
    display: inline;
    outline: none;
  }

  .blogs-news-section .blog-item:hover .blog-link,
  .blogs-news-section .blog-link:hover,
  .blogs-news-section .blog-link:focus {
    color: var(--text-main, #0b2447);
    text-decoration: none;
  }

  /* Stretched Link: Makes Entire Card Clickable Accurately */
  .blogs-news-section .stretched-link::after {
    position: absolute;
    inset: 0;
    z-index: 1;
    content: "";
    cursor: pointer;
  }

  .blogs-news-section .blog-content p {
    font-family: var(--font-body, "Inter", sans-serif);
    font-size: var(--font-size-body, 1rem);
    color: var(--text-muted, #64748b);
    line-height: 1.65;
    margin-bottom: 0;
  }

  /* Author Meta Area */
  .blogs-news-section .blog-meta {
    margin-top: var(--space-4, 16px);
    display: flex;
    gap: var(--space-3, 12px);
    align-items: center;
  }

  .blogs-news-section .blog-profile {
    width: 46px;
    height: 46px;
    aspect-ratio: 1 / 1;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    border-radius: var(--radius-full, 9999px);
    flex-shrink: 0;
    border: 2px solid var(--color-white, #ffffff);
    box-shadow: var(--shadow-sm, 0 2px 8px rgba(15, 23, 42, 0.06));
    background-color: var(--bg-surface, #f1f5f9);
  }

  .blogs-news-section .blog-profile img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .blogs-news-section .author-name {
    font-family: var(--font-headings, "Inter", sans-serif);
    font-size: var(--font-size-body-sm, 0.95rem);
    font-weight: 600;
    color: var(--text-main, #0b2447);
    display: block;
    line-height: 1.3;
  }

  .blogs-news-section .meta-details {
    display: flex;
    align-items: center;
    gap: 6px;
    font-family: var(--font-body, "Inter", sans-serif);
    font-size: var(--font-size-meta, 0.85rem);
    color: var(--text-muted, #64748b);
  }

  .blogs-news-section .publish-date {
    color: var(--text-muted, #64748b);
  }

  .blogs-news-section .reading-time {
    color: var(--text-muted, #64748b);
  }

  /* Bottom CTA Button */
  .blogs-news-section .blogs-btn {
    margin-top: var(--space-6, 24px);
    position: relative;
    z-index: 2;
  }

  /* Screen Reader Only Utility (Fallback) */
  .visually-hidden {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
  }

  /* Accessibility: Respect Reduced Motion Preference */
  @media (prefers-reduced-motion: reduce) {
    .blogs-news-section .blog-img img,
    .blogs-news-section .btn {
      transition: none !important;
      transform: none !important;
    }
  }

  /* Responsive Structural Media Queries */
  @media (max-width: 1180px) {
    .blogs-news-section .blogs-wrapper {
      flex-direction: column;
      gap: var(--space-4, 16px);
    }

    .blogs-news-section .blogs-heading {
      writing-mode: initial;
      transform: none;
      margin-bottom: var(--space-4, 16px);
      text-align: center;
      max-height: auto;
    }

    .blogs-news-section .blogs-btn {
      margin-top: var(--space-10, 40px);
    }
  }

  @media (max-width: 768px) {
    .blogs-news-section .blog-item {
      flex-direction: column;
      align-items: flex-start;
      gap: var(--space-4, 16px);
      margin-bottom: var(--space-8, 32px);
    }

    .blogs-news-section .blog-img {
      width: 100%;
      height: 240px;
      aspect-ratio: auto;
    }
  }

  @media (max-width: 576px) {
    .blogs-news-section .blogs-wrapper {
      gap: var(--space-2, 8px);
    }

    .blogs-news-section .blog-img {
      height: 200px;
    }
  }
</style>

<!-- Our Blog Section (Semantic Landmark & Schema.org) -->
<section class="blogs-news-section" id="blogs" aria-labelledby="blogs-section-title">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-11">
        <div class="blogs-wrapper">
          <!-- Section Title Landmark -->
          <h2 id="blogs-section-title" class="blogs-heading">
            {!! $content['heading'] ?? 'OUR <span class="ac">CREATIVE BLOGS</span> &&nbsp;NEWS' !!}
          </h2>

          <!-- Accessible Semantic Feed List -->
          <ul class="blogs-list" role="list">
            @php
              $blogs = $content['blogs'] ?? [
                [
                  'title' => 'Upcoming Trends in Website Development and Digital Marketing Solutions You Should Know',
                  'link' => 'https://www.isearchsolution.com/blog/upcoming-trends-in-website-development-and-digital-marketing-solutions-you-should-know/',
                  'image' => 'assets/frontend/images/blog-img/blog-post-img1.webp',
                  'excerpt' => 'The digital world is evolving constantly nowadays, and online presence becomes an essential part, not an option, for every business, service provider and brand. Social media is no longer enough to grow a business. Website or ads alone aren’t enough.',
                  'author_name' => 'Mukesh Kumar',
                  'author_avatar' => 'assets/frontend/images/avatar.webp',
                  'date' => 'February 26, 2026',
                  'date_published' => '2026-02-26',
                  'reading_time' => ''
                ],
                [
                  'title' => 'Importance of Social Media Marketing: The One Growth Strategy Most Businesses Ignore',
                  'link' => 'https://www.isearchsolution.com/blog/importance-of-social-media-marketing-the-one-growth-strategy-most-businesses-ignore/',
                  'image' => 'assets/frontend/images/blog-img/blog-post-img2.webp',
                  'excerpt' => 'From finding new products and services to connecting with friends and family, social media has completely changed the way we connect with each other-how companies engage with their audience and how we stay in touch with our family even when we are miles apart. This clearly highlights the Importance of Social Media Marketing in today’s digital world. Many people still wonder, amongst all the different types of marketing, why social media marketing is so important. Businesses should leverage social media marketing to remain competitive and expand their audience.',
                  'author_name' => 'Mukesh Kumar',
                  'author_avatar' => 'assets/frontend/images/avatar.webp',
                  'date' => 'February 20, 2026',
                  'date_published' => '2026-02-20',
                  'reading_time' => '4 min'
                ]
              ];
            @endphp

            @foreach($blogs as $blog)
              @php
                $blogTitle = $blog['title'] ?? $blog['blog_title'] ?? '';
                $blogLink = $blog['link'] ?? $blog['blog_link'] ?? '#';
                $blogExcerpt = $blog['excerpt'] ?? $blog['blog_description'] ?? ($blog['description'] ?? '');
                $authorName = $blog['author_name'] ?? 'Mukesh Kumar';
                $publishDate = $blog['date'] ?? $blog['blog_meta'] ?? 'February 26, 2026';
                $publishDatetime = $blog['date_published'] ?? $blog['datetime'] ?? '2026-02-26';
                $readingTime = $blog['reading_time'] ?? '';

                $rawImg = $blog['image'] ?? $blog['blog_image'] ?? '';
                if (!empty($rawImg)) {
                  if (\Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://', '/assets/', 'assets/'])) {
                    $blogImg = asset(ltrim($rawImg, '/'));
                  } elseif (\Illuminate\Support\Str::startsWith($rawImg, ['storage/', '/storage/'])) {
                    $blogImg = asset(ltrim($rawImg, '/'));
                  } else {
                    $blogImg = asset('storage/' . ltrim($rawImg, '/'));
                  }
                } else {
                  $blogImg = asset('assets/frontend/images/blog-img/blog-post-img' . ($loop->iteration % 2 == 0 ? '2' : '1') . '.webp');
                }

                $rawAvatar = $blog['author_avatar'] ?? $blog['author_image'] ?? '';
                if (!empty($rawAvatar)) {
                  if (\Illuminate\Support\Str::startsWith($rawAvatar, ['http://', 'https://', '/assets/', 'assets/'])) {
                    $authorImg = asset(ltrim($rawAvatar, '/'));
                  } elseif (\Illuminate\Support\Str::startsWith($rawAvatar, ['storage/', '/storage/'])) {
                    $authorImg = asset(ltrim($rawAvatar, '/'));
                  } else {
                    $authorImg = asset('storage/' . ltrim($rawAvatar, '/'));
                  }
                } else {
                  $authorImg = asset('assets/frontend/images/avatar.webp');
                }
              @endphp

              <li role="listitem">
                <article class="blog-item" itemscope itemtype="https://schema.org/BlogPosting">
                  <link itemprop="mainEntityOfPage" href="{{ $blogLink }}" />

                  <!-- Thumbnail with explicit dimensions & Zero CLS -->
                  <div class="blog-img" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                    <img
                      src="{{ $blogImg }}"
                      alt="{{ $blogTitle }}"
                      class="img-hover"
                      width="370"
                      height="235"
                      loading="lazy"
                      decoding="async"
                      itemprop="url"
                    />
                    <meta itemprop="width" content="370" />
                    <meta itemprop="height" content="235" />
                  </div>

                  <!-- Article Body Content -->
                  <div class="blog-content">
                    <h3 class="line-clamp-2" itemprop="headline">
                      <a
                        href="{{ $blogLink }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="blog-link stretched-link"
                        title="{{ strip_tags($blogTitle) }}"
                      >
                        {!! $blogTitle !!}
                        <span class="visually-hidden">(opens in a new tab)</span>
                      </a>
                    </h3>

                    <p class="line-clamp-2" itemprop="description">
                      {!! $blogExcerpt !!}
                    </p>

                    <!-- Author & Publication Date Metadata -->
                    <div class="blog-meta">
                      <div class="blog-profile" aria-hidden="true">
                        <img
                          src="{{ $authorImg }}"
                          alt=""
                          role="presentation"
                          class="img-fluid"
                          width="46"
                          height="46"
                          loading="lazy"
                          decoding="async"
                        />
                      </div>
                      <div>
                        <span class="author-name" itemprop="author" itemscope itemtype="https://schema.org/Person">
                          <span itemprop="name">{!! $authorName !!}</span>
                        </span>
                        <div class="meta-details">
                          <time class="publish-date" itemprop="datePublished" datetime="{{ $publishDatetime }}">{!! $publishDate !!}</time>
                          @if(!empty($readingTime))
                            <span class="reading-time" aria-label="Estimated reading time: {{ strip_tags($readingTime) }}">• {!! $readingTime !!}</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                </article>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <!-- Accessible CTA Action -->
    <div class="blogs-btn text-center">
      <a
        href="{{ $content['btn_link'] ?? 'https://www.isearchsolution.com/blog' }}"
        target="_blank"
        rel="noopener noreferrer"
        class="btn btn-primary"
        aria-label="{{ strip_tags($content['btn_aria_label'] ?? 'See All Blogs and Digital Marketing News (opens in a new tab)') }}"
      >
        {!! $content['btn_text'] ?? 'See All Blogs & News' !!}
        <span class="visually-hidden">(opens in a new tab)</span>
      </a>
    </div>
  </div>
</section>
