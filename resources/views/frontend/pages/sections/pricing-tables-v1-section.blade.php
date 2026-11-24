<style>
#packages {
  position: relative;
  overflow: hidden;
  background: radial-gradient(circle at 20% 20%, rgba(7, 79, 174, 0.09) 0%, transparent 50%),
    radial-gradient(circle at 85% 80%, rgba(2, 132, 199, 0.09) 0%, transparent 50%),
    linear-gradient(180deg, #edf5fd 0%, #e1effc 50%, #e9f3fe 100%);
  border-top: 1px solid #d4e5f9;
  border-bottom: 1px solid #d4e5f9;
}

#packages::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: radial-gradient(circle, rgba(7, 79, 174, 0.11) 1.2px, transparent 1.2px);
  background-size: 28px 28px;
  pointer-events: none;
  z-index: 0;
}

#packages .prem-pricing-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
  align-items: stretch;
  margin-bottom: 48px;
  position: relative;
  z-index: 2;
}

#packages .prem-pricing-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 24px;
  padding: 38px 32px 32px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  position: relative;
  box-shadow: 0 10px 30px rgba(11, 36, 71, 0.04);
  transition: transform 0.3s cubic-bezier(0.2, 0.6, 0.3, 1), box-shadow 0.3s cubic-bezier(0.2, 0.6, 0.3, 1), border-color 0.3s ease;
}

#packages .prem-pricing-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 22px 50px rgba(11, 36, 71, 0.10);
  border-color: #cbd5e1;
}

#packages .prem-pricing-card--featured {
  background: #ffffff;
  border: 2px solid #074fae;
  box-shadow: 0 20px 50px rgba(7, 79, 174, 0.14);
  position: relative;
  transform: scale(1.02);
  z-index: 5;
}

#packages .prem-pricing-card--featured:hover {
  transform: scale(1.02) translateY(-8px);
  box-shadow: 0 28px 60px rgba(7, 79, 174, 0.20);
}

#packages .prem-popular-ribbon {
  position: absolute;
  top: -15px;
  left: 50%;
  transform: translateX(-50%);
  background: linear-gradient(135deg, #074fae 0%, #0284c7 100%);
  color: #ffffff;
  padding: 5px 20px;
  border-radius: 999px;
  font-size: 0.76rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  box-shadow: 0 6px 18px rgba(7, 79, 174, 0.32);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
}

#packages .prem-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

#packages .prem-stage-badge {
  font-size: 0.74rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: #074fae;
  background: #eff6ff;
  padding: 4px 12px;
  border-radius: 999px;
  border: 1px solid #dbeafe;
}

#packages .prem-pricing-card--featured .prem-stage-badge {
  color: #059669;
  background: #ecfdf5;
  border-color: #a7f3d0;
}

#packages .prem-plan-title {
  font-size: 1.45rem;
  font-weight: 600;
  color: #0b2447;
  margin-bottom: 8px;
  letter-spacing: -0.01em;
}

#packages .prem-plan-desc {
  font-size: 0.88rem;
  color: #64748b;
  line-height: 1.55;
  margin-bottom: 22px;
  min-height: 42px;
}

#packages .prem-price-wrap {
  display: flex;
  align-items: baseline;
  gap: 4px;
  padding-bottom: 22px;
  margin-bottom: 22px;
  border-bottom: 1px solid #f1f5f9;
}

#packages .prem-currency {
  font-size: 1.8rem;
  font-weight: 600;
  color: #0b2447;
}

#packages .prem-amount {
  font-size: 3.2rem;
  font-weight: 600;
  color: #0b2447;
  line-height: 1;
  letter-spacing: -0.03em;
}

#packages .prem-period {
  font-size: 0.88rem;
  color: #94a3b8;
  font-weight: 400;
}

#packages .prem-value-callout {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #f8fafc;
  border: 1px dashed #cbd5e1;
  padding: 8px 14px;
  border-radius: 10px;
  font-size: 0.8rem;
  font-weight: 600;
  color: #334155;
  margin-bottom: 24px;
}

#packages .prem-pricing-card--featured .prem-value-callout {
  background: #f0fdf4;
  border-color: #86efac;
  color: #166534;
}

#packages .prem-features-list {
  list-style: none;
  padding: 0;
  margin: 0 0 32px 0;
  display: flex;
  flex-direction: column;
  gap: 13px;
}

#packages .prem-feat-item {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 0.89rem;
  color: #475569;
  line-height: 1.4;
}

#packages .prem-feat-icon {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #eff6ff;
  color: #0284c7;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

#packages .prem-pricing-card--featured .prem-feat-icon {
  background: #ecfdf5;
  color: #10b981;
}

#packages .prem-feat-item strong {
  color: #0f172a;
  font-weight: 600;
}

#packages .prem-combo-wrap {
  margin-bottom: 40px;
}

#packages .prem-combo-card {
  background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
  border: 1.5px solid #bfdbfe;
  border-radius: 24px;
  padding: 38px 44px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 14px 40px rgba(7, 79, 174, 0.06);
}

#packages .prem-combo-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  color: #074fae;
  padding: 5px 14px;
  border-radius: 999px;
  font-size: 0.76rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  margin-bottom: 16px;
}

#packages .prem-combo-grid {
  display: grid;
  grid-template-columns: 1.3fr 1fr;
  gap: 40px;
  align-items: center;
}

#packages .prem-combo-left h3 {
  font-size: 1.65rem;
  font-weight: 600;
  color: #0b2447;
  margin-bottom: 10px;
}

#packages .prem-combo-left p {
  font-size: 0.92rem;
  color: #64748b;
  line-height: 1.6;
  margin-bottom: 22px;
}

#packages .prem-combo-features {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  padding: 0;
  margin: 0;
  list-style: none;
}

#packages .prem-combo-features li {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.88rem;
  color: #334155;
}

#packages .prem-combo-features li svg {
  color: #074fae;
  flex-shrink: 0;
}

#packages .prem-combo-right {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 8px 24px rgba(11, 36, 71, 0.04);
}

#packages .prem-combo-right .price {
  margin-bottom: 18px;
}

#packages .prem-addons-box {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 30px 34px;
  box-shadow: 0 8px 25px rgba(11, 36, 71, 0.03);
  margin-bottom: 30px;
}

#packages .prem-addons-box h4 {
  font-size: 1.12rem;
  font-weight: 600;
  color: #0b2447;
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 1px solid #f1f5f9;
}

#packages .prem-addons-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

#packages .prem-addon-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 16px 20px;
  transition: all 0.25s ease;
}

#packages .prem-addon-card:hover {
  background: #ffffff;
  border-color: #074fae;
  box-shadow: 0 6px 20px rgba(7, 79, 174, 0.08);
  transform: translateY(-2px);
}

#packages .prem-addon-info h5 {
  font-size: 0.92rem;
  font-weight: 600;
  color: #0b2447;
  margin-bottom: 2px;
}

#packages .prem-addon-info p {
  font-size: 0.78rem;
  color: #64748b;
  margin: 0;
}

#packages .prem-addon-price {
  font-size: 1.05rem;
  font-weight: 600;
  color: #074fae;
  white-space: nowrap;
}

#packages .prem-pricing-trust {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 28px;
  padding-top: 10px;
}

#packages .prem-trust-item {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  color: #64748b;
}

#packages .prem-trust-item svg {
  color: #10b981;
}

@media (max-width: 992px) {
  #packages .prem-pricing-grid {
    grid-template-columns: 1fr;
    max-width: 520px;
    margin-inline: auto;
    margin-bottom: 40px;
  }

  #packages .prem-pricing-card--featured {
    transform: none;
  }

  #packages .prem-pricing-card--featured:hover {
    transform: translateY(-8px);
  }

  #packages .prem-combo-grid {
    grid-template-columns: 1fr;
    gap: 28px;
  }
}

@media (max-width: 768px) {
  #packages .prem-combo-card {
    padding: 28px 20px;
  }

  #packages .prem-addons-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 576px) {
  #packages .prem-combo-features {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 480px) {

  #packages .prem-pricing-card {
    padding-inline: 20px;
  }

  #packages .prem-addons-box {
    padding: 20px;
  }
}

#packages .prem-value-callout svg {
  color: #0284c7;
  flex-shrink: 0;
}

#packages .prem-pricing-card--featured .prem-value-callout svg {
  color: #059669;
}
</style>

@php
    $plans = !empty($content['plans'])
             ? $content['plans']
             : [
                 [
                     'stage_badge' => 'Local & Emerging',
                     'title' => 'Starter SEO',
                     'description' => 'Best for startups, regional UK trades, and local businesses seeking top 3 Google Maps and initial search visibility.',
                     'currency' => '£',
                     'price' => '350',
                     'period' => '/ month',
                     'callout' => '14-Day Fast Onboarding Kickoff',
                     'features' => "<strong>10 Target Keywords</strong> Managed\nTechnical & Local SEO Audit\n<strong>2 High-Quality Blogs</strong> / month\nUK Local Directory Citation Links\nMonthly Transparent SEO Reports\nDedicated Email & Chat Support",
                     'btn_text' => 'Choose Starter Plan',
                     'btn_link' => '#audit-form',
                     'ribbon_text' => '',
                 ],
                 [
                     'stage_badge' => 'Scaling UK Brands',
                     'title' => 'Growth SEO',
                     'description' => 'Best for established UK companies and expanding brands ready to capture regional market share and outrank competitors.',
                     'currency' => '£',
                     'price' => '550',
                     'period' => '/ month',
                     'callout' => 'AI Intent + GEO Optimization Included',
                     'features' => "<strong>20 Commercial Keywords</strong> Managed\nAdvanced Technical SEO & Rich Schema\n<strong>4 Conversion Articles</strong> / month\nAuthority Link Building Backlinks\n24/7 Live Sync Client ROI Dashboard\nBi-Weekly Strategic Growth Review Calls",
                     'btn_text' => 'Choose Growth Plan',
                     'btn_link' => '#audit-form',
                     'ribbon_text' => 'Most Popular • Best ROI',
                 ],
                 [
                     'stage_badge' => 'Market Domination',
                     'title' => 'Enterprise Growth',
                     'description' => 'Best for firms targeting nationwide scale, high-value contracts, and full-funnel search dominance across competitive verticals.',
                     'currency' => '£',
                     'price' => '950',
                     'period' => '/ month',
                     'callout' => 'Dedicated Senior Search Strategist',
                     'features' => "<strong>Unlimited Target Keywords</strong> Managed\nFull Google Ads & Paid Search Management\n<strong>8 In-Depth Blogs</strong> / month\nTier-1 UK Press & Editorial Outreach\nCustom Multi-Channel ROI Analytics\nWeekly Strategic Sprint Sittings",
                     'btn_text' => 'Choose Enterprise Plan',
                     'btn_link' => '#audit-form',
                     'ribbon_text' => '',
                 ],
             ];

    $addons = !empty($content['addons'])
              ? $content['addons']
              : [
                  ['title' => 'Google Ads Management Only', 'description' => 'Laser-targeted PPC campaigns', 'price' => '£200 /mo'],
                  ['title' => 'Social Media Optimization', 'description' => 'Facebook, Instagram & LinkedIn', 'price' => '£200 /mo'],
                  ['title' => 'Additional Landing Pages', 'description' => 'Copywriting, SEO & UI design', 'price' => '£50 /page'],
              ];

    $trustItems = !empty($content['trust_items'])
                  ? $content['trust_items']
                  : [
                      ['text' => 'No Locked-In Long Contracts', 'icon' => 'shield-01-stroke-rounded'],
                      ['text' => '2-Hour Dedicated SLA Response', 'icon' => 'clock-01-stroke-rounded'],
                      ['text' => '100% Data & Asset Ownership', 'icon' => 'square-lock-01-stroke-rounded'],
                      ['text' => 'Dedicated UK Strategists', 'icon' => 'user-group-stroke-rounded'],
                  ];

    $comboFeatures = $content['combo_features'] ?? "10 Keyword Organic SEO Campaign\nGoogle Ads Management (Save £200/mo)\nFull Technical & Local Citation Audit\n4–5 Target Content Articles / mo\nSocial Media (SMO) Integration\nHigh-Converting Landing Page Setup";

    // Textareas hold one item per line
    $lines = fn ($text) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)), fn ($l) => $l !== ''));

    $iconsSvg = local_asset('assets/frontend/icons.svg');
    $comboBtnText = $content['combo_btn_text'] ?? 'Secure Combo Package';
    $comboCurrency = $content['combo_currency'] ?? '£';
    $comboPrice = $content['combo_price'] ?? '600';
    $comboPeriod = $content['combo_period'] ?? '/ month';
@endphp

<section class="section-clean" id="packages" aria-labelledby="pricing-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $content['badge'] ?? 'Transparent Pricing' !!}</div>
            <h2 class="section-title" id="pricing-title">{!! $content['heading'] ?? 'Affordable AI-First Digital Growth Partner for <span class="ac">UK Businesses</span>' !!}</h2>
            <p class="section-desc">{!! $content['description'] ?? 'No locked-in contracts. Transparent deliverables. Custom-tailored search frameworks designed for sustainable commercial ROI.' !!}</p>
        </div>

        <!-- Main SEO Packages Grid -->
        <div class="prem-pricing-grid">
            @foreach($plans as $plan)
            @if(!empty(trim(strip_tags($plan['title'] ?? ''))))
            @php
                $isFeatured = !empty(trim(strip_tags($plan['ribbon_text'] ?? '')));
                $planPrice = trim(strip_tags(($plan['currency'] ?? '') . ($plan['price'] ?? '') . ' ' . ($plan['period'] ?? '')));
                $planBtnText = $plan['btn_text'] ?? '';
            @endphp
            <article class="prem-pricing-card {{ $isFeatured ? 'prem-pricing-card--featured' : '' }}">
                @if($isFeatured)
                <div class="prem-popular-ribbon">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><use href="{{ $iconsSvg }}#star-stroke-rounded"></use></svg>
                    <span>{!! $plan['ribbon_text'] !!}</span>
                </div>
                @endif

                <div>
                    @if(!empty($plan['stage_badge']))
                    <div class="prem-card-top">
                        <span class="prem-stage-badge">{!! $plan['stage_badge'] !!}</span>
                    </div>
                    @endif
                    <h3 class="prem-plan-title">{!! $plan['title'] !!}</h3>
                    <p class="prem-plan-desc">{!! $plan['description'] ?? '' !!}</p>

                    <div class="prem-price-wrap">
                        <span class="prem-currency">{!! $plan['currency'] ?? '£' !!}</span>
                        <span class="prem-amount">{!! $plan['price'] ?? '' !!}</span>
                        <span class="prem-period">{!! $plan['period'] ?? '' !!}</span>
                    </div>

                    @if(!empty(trim(strip_tags($plan['callout'] ?? ''))))
                    <div class="prem-value-callout">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                        <span>{!! $plan['callout'] !!}</span>
                    </div>
                    @endif

                    <ul class="prem-features-list">
                        @foreach($lines($plan['features'] ?? '') as $feature)
                        <li class="prem-feat-item">
                            <span class="prem-feat-icon" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
                            <span>{!! $feature !!}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                @if(!empty(trim(strip_tags($planBtnText))))
                <div>
                    <a href="{{ $plan['btn_link'] ?? '#audit-form' }}" class="btn {{ $isFeatured ? 'btn-primary' : 'btn-outline' }} w-100" aria-label="{{ strip_tags($planBtnText) }} ({{ $planPrice }})">
                        <span>{!! $planBtnText !!}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><use href="{{ $iconsSvg }}#arrow-right-02-stroke-rounded"></use></svg>
                    </a>
                </div>
                @endif
            </article>
            @endif
            @endforeach
        </div>

        <!-- Special Combo Package Deal -->
        @if(!empty(trim(strip_tags($content['combo_title'] ?? 'Special Combo SEO & PPC Package'))))
        <div class="prem-combo-wrap">
            <article class="prem-combo-card">
                <div class="prem-combo-grid">
                    <div class="prem-combo-left">
                        <span class="prem-combo-badge">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><use href="{{ $iconsSvg }}#star-stroke-rounded"></use></svg>
                            {!! $content['combo_badge'] ?? 'Multi-Channel Growth Accelerator' !!}
                        </span>
                        <h3 class="card-title">{!! $content['combo_title'] ?? 'Special Combo SEO &amp; PPC Package' !!}</h3>
                        <p class="card-desc">{!! $content['combo_description'] ?? 'Unify organic rankings with instant Google Ads paid acquisition. We execute your search campaigns simultaneously to maximize click share, dominate SERPs, and double conversion volume.' !!}</p>

                        <ul class="prem-combo-features">
                            @foreach($lines($comboFeatures) as $feature)
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                                <span>{!! $feature !!}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="prem-combo-right">
                        <div class="price">
                            <span class="prem-currency">{!! $comboCurrency !!}</span>
                            <span class="prem-amount">{!! $comboPrice !!}</span>
                            <span class="prem-period">{!! $comboPeriod !!}</span>
                        </div>
                        @if(!empty(trim(strip_tags($comboBtnText))))
                        <a href="{{ $content['combo_btn_link'] ?? '#audit-form' }}" class="btn btn-primary w-100" aria-label="{{ strip_tags($comboBtnText) }} ({{ strip_tags($comboCurrency . $comboPrice . ' ' . $comboPeriod) }})">
                            <span>{!! $comboBtnText !!}</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><use href="{{ $iconsSvg }}#arrow-right-02-stroke-rounded"></use></svg>
                        </a>
                        @endif
                    </div>
                </div>
            </article>
        </div>
        @endif

        <!-- Individual / Bolt-on Addons -->
        @if(count($addons) > 0)
        <div class="prem-addons-box">
            <h4>{!! $content['addons_title'] ?? 'Individual &amp; Bolt-on Services' !!}</h4>
            <div class="prem-addons-grid">
                @foreach($addons as $addon)
                @if(!empty(trim(strip_tags($addon['title'] ?? ''))))
                <div class="prem-addon-card">
                    <div class="prem-addon-info">
                        <h5>{!! $addon['title'] !!}</h5>
                        <p>{!! $addon['description'] ?? '' !!}</p>
                    </div>
                    <div class="prem-addon-price">{!! $addon['price'] ?? '' !!}</div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- Reassurance Trust Strip -->
        <div class="prem-pricing-trust" role="list" aria-label="Our Service Guarantees">
            @foreach($trustItems as $item)
            @if(!empty(trim(strip_tags($item['text'] ?? ''))))
            <div class="prem-trust-item" role="listitem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><use href="{{ $iconsSvg }}#{{ \Illuminate\Support\Str::afterLast($item['icon'] ?? 'shield-01-stroke-rounded', '#') }}"></use></svg>
                <span>{!! $item['text'] !!}</span>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</section>
