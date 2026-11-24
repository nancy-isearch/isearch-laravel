<style>
.trust-strip {
  border-top: none;
  border-bottom: 1px solid var(--border-light);
  background: #ffffff;
}

.trust-strip .trust-flex {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 60px;
}

.trust-strip .trustpilot-box {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 20px;
}

.trust-strip .stars {
  color: #fbbf24;
  display: flex;
  gap: 3px;
}

.trust-strip .trust-logos-slider {
  overflow: hidden;
  position: relative;
  flex: 1;
  -webkit-mask-image: linear-gradient(to right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 15%, rgba(0, 0, 0, 1) 85%, rgba(0, 0, 0, 0) 100%);
  mask-image: linear-gradient(to right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 15%, rgba(0, 0, 0, 1) 85%, rgba(0, 0, 0, 0) 100%);
}

.trust-strip .g-partner-sec {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  font-weight: 600;
  color: var(--text-main);
  font-size: 1.1rem;
}

.trust-strip .trustpilot-rating {
  display: flex;
  align-items: start;
  flex-direction: column;
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text-muted);
}

.trust-strip .trustpilot-reviews-count {
  color: var(--text-muted);
  font-size: 0.9rem;
}

.trust-strip .trust-logos {
  display: flex;
  align-items: center;
  gap: 60px;
  opacity: 0.75;
  width: max-content;
  animation: logo-scroll 25s linear infinite;
}

.trust-strip .trust-logo-item {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  height: 48px;
  flex-shrink: 0;
}

.trust-strip .trust-brand-logo {
  height: 40px;
  max-height: 40px;
  width: auto;
  max-width: 140px;
  object-fit: contain;
  display: block;
  user-select: none;
  transition: transform 0.25s ease;
}

.trust-strip .trust-brand-logo:hover {
  transform: scale(1.06);
}

@media (max-width: 991px) {
  .trust-strip .trust-flex {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 20px;
  }

  .trust-strip .trustpilot-box {
    align-items: center;
    text-align: center;
    width: 100%;
  }

  .trust-strip .g-partner-sec {
    justify-content: center;
  }

  .trust-strip .trustpilot-rating {
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px 10px;
  }

  .trust-strip .stars {
    justify-content: center;
  }

  .trust-strip .trust-logos-slider {
    width: 100%;
  }
}

@media (max-width: 768px) {
  .trust-strip .trustpilot-box {
    flex-direction: column;
    gap: 8px;
  }

  .trust-strip .trust-logos-slider {
    margin-top: 15px;
  }
}
</style>

@php
    $logos = !empty($content['logos'])
             ? $content['logos']
             : [
                 ['image' => 'assets/frontend/images/partners-logos/groweon.webp', 'alt' => 'Groweon'],
                 ['image' => 'assets/frontend/images/partners-logos/hellotravel.webp', 'alt' => 'Hello Travel'],
                 ['image' => 'assets/frontend/images/partners-logos/giftalove.webp', 'alt' => 'Giftalove'],
                 ['image' => 'assets/frontend/images/partners-logos/tui-Logo.webp', 'alt' => 'TUI'],
                 ['image' => 'assets/frontend/images/partners-logos/waytoindia.webp', 'alt' => 'Way To India'],
                 ['image' => 'assets/frontend/images/partners-logos/top-travel.webp', 'alt' => 'Top Travel'],
             ];

    // Drop rows without an image and resolve each image path (assets/, http(s) or admin upload in storage/)
    $logos = collect($logos)
        ->filter(fn ($logo) => !empty($logo['image']))
        ->map(function ($logo) {
            $raw = $logo['image'];
            $logo['src'] = \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
                ? asset(ltrim($raw, '/'))
                : asset('storage/' . ltrim($raw, '/'));
            return $logo;
        })
        ->values();

    // logo-scroll animates translateX(-50%), so the track must be two identical halves.
    // Each half needs enough logos to overflow the slider, so repeat short lists.
    $repeat = $logos->count() > 0 ? max(1, (int) ceil(6 / $logos->count())) : 0;
    $half = collect(range(1, $repeat))->flatMap(fn () => $logos)->values();
@endphp

<section class="section-py-xs trust-strip" aria-label="{{ strip_tags($content['aria_label'] ?? 'Trusted by UK Businesses and Partners') }}">
    <div class="container-fluid trust-flex">
        <div class="trustpilot-box">
            <div class="g-partner-sec">
                <svg width="32" height="32" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                    <path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238C29.211 35.091 26.715 36 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303c-.792 2.237-2.231 4.166-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                </svg>
                <span>{!! $content['partner_text'] ?? 'Google Partner' !!}</span>
            </div>
            <div class="trustpilot-rating">
                <div class="stars" role="img" aria-label="5 out of 5 stars customer rating">
                    @for($i = 0; $i < 5; $i++)
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M10 1.5l2.6 5.6 6.1.7-4.5 4.2 1.2 6L10 15l-5.4 3 1.2-6L1.3 7.8l6.1-.7z"/></svg>
                    @endfor
                </div>
                <span class="trustpilot-reviews-count">{!! $content['reviews_text'] ?? '( 120+ Verified Reviews )' !!}</span>
            </div>
        </div>

        @if($half->isNotEmpty())
        <div class="trust-logos-slider">
            <div class="trust-logos">
                <!-- Set 1 -->
                @foreach($half as $logo)
                <div class="trust-logo-item">
                    <img src="{{ $logo['src'] }}" alt="{{ strip_tags($logo['alt'] ?? '') }}" class="trust-brand-logo" loading="lazy" width="140" height="40" />
                </div>
                @endforeach

                <!-- Set 2 (Duplicate for seamless looping scroll - aria-hidden for screen readers) -->
                @foreach($half as $logo)
                <div class="trust-logo-item" aria-hidden="true">
                    <img src="{{ $logo['src'] }}" alt="" class="trust-brand-logo" loading="lazy" width="140" height="40" />
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
