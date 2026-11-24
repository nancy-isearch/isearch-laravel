<style>
.site-footer {
  background: #f5f8f3;
  font-size: 15px;
  color: #333333;
  padding-top: 4rem;
  padding-bottom: 0;
  width: 100%;
}

.site-footer .container-fluid {
  width: 100%;
  max-width: 1600px;
  margin-right: auto;
  margin-left: auto;
  padding-right: 24px;
  padding-left: 24px;
}

.site-footer .footer-grid {
  display: grid;
  grid-template-columns: 1.2fr 1fr 1.8fr 1fr;
  gap: 26px;
}

.site-footer .footer-logo {
  max-width: 220px;
  height: auto;
  margin-bottom: 20px;
  display: block;
}

.site-footer .footer-col strong {
  display: block;
  font-size: 1.25rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 30px;
  position: relative;
}

.site-footer .footer-col strong::after {
  content: "";
  width: 40px;
  height: 2px;
  background: #074fae;
  position: absolute;
  left: 0;
  bottom: -8px;
}

.site-footer .footer-col ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.site-footer .footer-col ul li {
  margin-bottom: 10px;
  font-size: 15px;
}

.site-footer .footer-col ul li a {
  color: #333333;
  text-decoration: none;
  transition: all 0.25s ease;
}

.site-footer .footer-col ul li a:hover {
  color: #074fae;
  padding-left: 5px;
}

.site-footer .footer-col .two-ul-list {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 0 10px;
}

.site-footer .contact-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.site-footer .contact-list li {
  margin-bottom: 12px;
  color: #333333;
  font-size: 15px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.site-footer .contact-list .nav-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: #333333;
  text-decoration: none;
  padding: 0;
  transition: color 0.2s ease;
}

.site-footer .contact-list .nav-link:hover {
  color: #074fae;
}

.site-footer .contact-list address {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  font-style: normal;
  line-height: 1.5;
  margin-bottom: 0;
  color: #333333;
}

.site-footer .contact-list svg.icon--cc {
  --cc-icon-size: 18px;
  color: #074fae;
  stroke: #074fae;
}

/* Always one line: each icon is up to 42px and shrinks evenly when the column is narrow */
.site-footer .social-icons {
  display: grid;
  grid-auto-flow: column;
  grid-auto-columns: minmax(0, 42px);
  gap: clamp(6px, 0.8vw, 12px);
  margin-top: 15px;
  align-items: center;
}

.site-footer .social-icons a {
  width: 100%;
  height: auto;
  aspect-ratio: 1 / 1;
  background: #0b2447;
  color: #ffffff;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: all 0.3s ease;
}

.site-footer .social-icons a svg.icon--cc {
  --cc-icon-size: 20px;
  width: 48%;
  max-width: var(--cc-icon-size);
  height: auto;
  aspect-ratio: 1 / 1;
  color: #ffffff;
  stroke: #ffffff;
  fill: none;
}

.site-footer .social-icons a:hover {
  transform: translateY(-5px) scale(1.08);
}

.site-footer .in:hover {
  background: #0a66c2;
}

.site-footer .ig:hover {
  background: #e1306c;
}

.site-footer .fb:hover {
  background: #1877f2;
}

.site-footer .yt:hover {
  background: #ff0000;
}

.site-footer .tw:hover {
  background: #000000;
}

.site-footer .footer-certs-wrap {
  margin-top: 24px;
}

.site-footer .footer-certs-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
  width: 100%;
  align-items: center;
}

.site-footer .footer-cert-card {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 10px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  aspect-ratio: 1.4 / 1;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  overflow: hidden;
}

.site-footer .footer-cert-card:first-child {
  padding: 0;
}

.site-footer .footer-cert-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
  border-color: #cbd5e1;
}

.site-footer .footer-cert-card--clutch {
  background: #0b2447;
  border-color: #0b2447;
}

.site-footer .footer-cert-card--clutch:hover {
  border-color: #074fae;
  box-shadow: 0 4px 12px rgba(7, 79, 174, 0.25);
}

.site-footer .footer-cert-svg {
  width: 100%;
  max-height: 100%;
  display: block;
  user-select: none;
}

.site-footer .footer-bottom {
  background: #cfd4d6;
  padding: 16px 24px;
  margin-top: 3rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  font-size: 14px;
}

.site-footer .footer-bottom p {
  margin: 0;
  color: #333333;
}

@media (max-width: 992px) {
  .site-footer .footer-grid {
    grid-template-columns: 1fr 1fr;
  }

}

@media (max-width: 768px) {
  .site-footer {
    padding-top: 3rem;
  }

  .site-footer .footer-bottom {
    flex-direction: column;
    text-align: center;
    gap: 10px;
  }

}

@media (max-width: 576px) {
  .site-footer .footer-grid {
    grid-template-columns: 1fr;
  }

  .site-footer .footer-col .two-ul-list {
    grid-template-columns: 1fr;
  }

}
    </style>
    {{-- Content comes from Admin > Header & Footer (config/site_layout.php); markup/classes unchanged --}}
    @php
      $iconSprite = local_asset('assets/frontend/icons.svg');
      $socials = collect($siteGeneral['socials'] ?? [])->filter(fn ($s) => !empty($s['url']) && isset($socialPlatforms[$s['platform'] ?? '']));
    @endphp
    <!-- Footer -->
    <footer id="ss-footer" class="site-footer">
      <div class="container-fluid">
        <div class="footer-grid">
          <!-- Column 1: Company & Contact -->
          <div class="footer-col company">
            <div class="mb-3">
              <a href="/" aria-label="Go to Homepage">
                <img src="{{ \App\Services\SiteLayout::imageUrl($siteGeneral['logo'] ?? '') }}" alt="{{ $siteGeneral['logo_alt'] ?? '' }}" class="footer-logo" width="220" height="40" loading="lazy" decoding="async" />
              </a>
            </div>
            <ul class="contact-list">
              @if(!empty($siteFooter['phone']))
              <li>
                <a href="{{ $siteFooter['phone_link'] ?: '#' }}" class="nav-link">
                  <svg class="icon--cc"><use href="{{ $iconSprite }}#call-02-stroke-rounded"></use></svg>
                  <span>{{ $siteFooter['phone'] }}</span>
                </a>
              </li>
              @endif
              @if(!empty($siteFooter['phone_2']))
              <li>
                <a href="{{ $siteFooter['phone_2_link'] ?: '#' }}" class="nav-link">
                  <svg class="icon--cc"><use href="{{ $iconSprite }}#call-02-stroke-rounded"></use></svg>
                  <span>{{ $siteFooter['phone_2'] }}</span>
                </a>
              </li>
              @endif
              @if(!empty($siteFooter['email']))
              <li>
                <a href="mailto:{{ $siteFooter['email'] }}" class="nav-link">
                  <svg class="icon--cc"><use href="{{ $iconSprite }}#mail-01-stroke-rounded"></use></svg>
                  <span>{{ $siteFooter['email'] }}</span>
                </a>
              </li>
              @endif
              @if(!empty($siteFooter['company_name']))
              <li>
                <span class="nav-link">
                  <svg class="icon--cc"><use href="{{ $iconSprite }}#office-stroke-rounded"></use></svg>
                  <span>{{ $siteFooter['company_name'] }}</span>
                </span>
              </li>
              @endif
              @if(!empty($siteFooter['address']))
              <li>
                <address>
                  <svg class="icon--cc"><use href="{{ $iconSprite }}#location-01-stroke-rounded"></use></svg>
                  <span>{!! nl2br(e($siteFooter['address'])) !!}</span>
                </address>
              </li>
              @endif
            </ul>
          </div>

          <!-- Column 2: Quick Links -->
          <div class="footer-col">
            <strong>{{ $siteFooter['quick_links_title'] ?? '' }}</strong>
            <ul>
              @foreach($siteFooter['quick_links'] ?? [] as $footerLink)
              <li><a href="{{ $footerLink['url'] ?: '#' }}">{{ $footerLink['label'] ?? '' }}</a></li>
              @endforeach
            </ul>
          </div>

          <!-- Column 3: Solutions -->
          <div class="footer-col">
            <strong>{{ $siteFooter['solutions_title'] ?? '' }}</strong>
            <ul class="two-ul-list">
              @foreach($siteFooter['solutions'] ?? [] as $footerLink)
              <li><a href="{{ $footerLink['url'] ?: '#' }}">{{ $footerLink['label'] ?? '' }}</a></li>
              @endforeach
            </ul>
          </div>

          <!-- Column 4: Social Media -->
          <div class="footer-col social">
            <strong>{{ $siteFooter['social_title'] ?? '' }}</strong>
            <div class="social-icons">
              @foreach($socials as $social)
                @php $platform = $socialPlatforms[$social['platform']]; @endphp
              <a href="{{ $social['url'] }}" target="_blank" class="{{ $platform['class'] }}" aria-label="Follow us on {{ $platform['label'] }}">
                <svg class="icon--cc"><use href="{{ $iconSprite }}#{{ $platform['icon'] }}"></use></svg>
              </a>
              @endforeach
            </div>

            <!-- Certifications & Accreditations -->
            <div class="footer-certs-wrap">
              <div class="footer-certs-row">
                <div class="footer-cert-card" title="Google Partner Certified Agency">
                  <svg class="footer-cert-svg" viewBox="0 0 100 56" aria-label="Google Partner certified agency" role="img"><use href="{{ $iconSprite }}#cert-google-partner"></use></svg>
                </div>
                <div class="footer-cert-card footer-cert-card--clutch" title="Clutch 4.8 Rating">
                  <svg class="footer-cert-svg" viewBox="0 0 90 44" aria-label="Clutch Reviews 4.8 rated" role="img"><use href="{{ $iconSprite }}#cert-clutch"></use></svg>
                </div>
                <div class="footer-cert-card" title="ISO 9001:2015 Quality Certified">
                  <svg class="footer-cert-svg" viewBox="0 0 472.41 472.41" aria-label="ISO 9001:2015 Certified" role="img"><use href="{{ $iconSprite }}#cert-iso"></use></svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Bottom Copyright -->
      <div class="footer-bottom">
        <p>{{ str_replace('{year}', date('Y'), $siteFooter['copyright'] ?? '') }}</p>
      </div>
    </footer>
  

