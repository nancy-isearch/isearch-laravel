<style>
#case-studies .clean-case-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
}

#case-studies .clean-case-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(11, 36, 71, 0.04);
  display: flex;
  flex-direction: column;
  transition: transform 0.3s cubic-bezier(0.2, 0.6, 0.3, 1), box-shadow 0.3s cubic-bezier(0.2, 0.6, 0.3, 1), border-color 0.3s ease;
  position: relative;
}

#case-studies .clean-case-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 45px rgba(11, 36, 71, 0.10);
  border-color: #cbd5e1;
}

#case-studies .clean-case-card__top {
  height: 175px;
  background: #f8fafc;
  position: relative;
  overflow: hidden;
  border-bottom: 1px solid #f1f5f9;
}

#case-studies .clean-case-card__img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  transition: transform 0.4s ease;
  display: block;
}

#case-studies .clean-case-card:hover .clean-case-card__img {
  transform: scale(1.05);
}

#case-studies .clean-case-card__body {
  padding: 24px;
  display: flex;
  flex-direction: column;
  flex: 1;
}

#case-studies .clean-case-card__meta-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
  gap: 8px;
}

#case-studies .clean-case-card__industry {
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #0284c7;
}

#case-studies .clean-case-card__metrics-box {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  background: linear-gradient(135deg, rgba(7, 79, 174, 0.03) 0%, rgba(2, 132, 199, 0.07) 100%);
  border: 1px solid rgba(7, 79, 174, 0.12);
  border-radius: 12px;
  padding: 14px 16px;
  margin-top: auto;
  margin-bottom: 16px;
}

#case-studies .clean-case-card__metric-col {
  display: flex;
  flex-direction: column;
}

#case-studies .clean-case-card__metric-val {
  font-size: 1.45rem;
  font-weight: 600;
  color: #074fae;
  line-height: 1.15;
  margin-bottom: 4px;
  letter-spacing: -0.02em;
}

#case-studies .clean-case-card__metric-lbl {
  font-size: 0.74rem;
  font-weight: 600;
  color: #475569;
  line-height: 1.3;
}

#case-studies .clean-case-card__footer {
  margin-top: auto;
  padding-top: 14px;
  border-top: 1px solid #f1f5f9;
}

#case-studies .clean-case-card .clean-link-arrow {
  font-size: 0.86rem;
  font-weight: 600;
  color: #074fae;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.25s ease;
  text-decoration: none;
}

#case-studies .clean-case-card:hover .clean-link-arrow {
  color: #0284c7;
  transform: translateX(4px);
}

#case-studies .clean-case-bottom-bar {
  margin-top: 36px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 16px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  box-shadow: 0 4px 15px rgba(11, 36, 71, 0.03);
}

#case-studies .clean-case-bottom-bar__left {
  display: flex;
  align-items: center;
  gap: 14px;
}

#case-studies .clean-case-bottom-bar__icon {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: rgba(7, 79, 174, 0.08);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

#case-studies .clean-case-bottom-bar__text strong {
  display: block;
  font-size: 0.94rem;
  color: #0b2447;
  margin-bottom: 2px;
}

#case-studies .clean-case-bottom-bar__text span {
  font-size: 0.84rem;
  color: #64748b;
}

@media (max-width: 992px) {
  #case-studies .clean-case-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  #case-studies .clean-case-bottom-bar {
    flex-direction: column;
    text-align: center;
    gap: 16px;
  }

  #case-studies .clean-case-bottom-bar__left {
    flex-direction: column;
    text-align: center;
  }
}

@media (max-width: 576px) {
  #case-studies .clean-case-grid {
    grid-template-columns: 1fr;
  }
}
</style>

@php
    $cases = !empty($content['cases'])
             ? $content['cases']
             : [
                 [
                     'image' => 'assets/frontend/images/strategic-seo-consulting.webp',
                     'industry' => 'Multi-Location Retail Chain',
                     'title' => 'Low Local Search Visibility',
                     'description' => 'Fix inconsistent NAP data across 50+ store listings and Google Business Profiles. Update Google profile content consistently with targeted keywords.',
                     'metric_1_value' => '+289%',
                     'metric_1_label' => 'Local Map Rankings',
                     'metric_2_value' => '+167%',
                     'metric_2_label' => 'Store Visit Requests',
                     'link_text' => 'View Strategy Blueprint',
                     'link_url' => '',
                 ],
                 [
                     'image' => 'assets/frontend/images/card-img/travel-card-img.webp',
                     'industry' => 'Travel & Tour Company',
                     'title' => 'Zero AI Search Visibility',
                     'description' => 'Restructure tour pages with answer-first formatting and FAQ schema. Target travellers’ queries and provide straight answers in 40 to 50 words to get AI Overviews.',
                     'metric_1_value' => '+105%',
                     'metric_1_label' => 'AI Overview Citations',
                     'metric_2_value' => '+80%',
                     'metric_2_label' => 'Travel Package Requests',
                     'link_text' => 'View Strategy Blueprint',
                     'link_url' => '',
                 ],
                 [
                     'image' => 'assets/frontend/images/card-img/real-estate-card-img.webp',
                     'industry' => 'Online Homeware & Furniture Store',
                     'title' => 'Slow Site and Lost Rankings',
                     'description' => 'Audit the website to identify technical issues. Fix product pages responsible for losing mobile rankings by updating load times, optimising images, and product descriptions.',
                     'metric_1_value' => '+178%',
                     'metric_1_label' => 'Mobile Ranking Recovery',
                     'metric_2_value' => '-2.1s',
                     'metric_2_label' => 'Average Page Load Time',
                     'link_text' => 'View Strategy Blueprint',
                     'link_url' => '',
                 ],
             ];

    $barBtnText = $content['bottom_btn_text'] ?? 'Request SEO Audit &rarr;';
@endphp

<section class="section-clean section-clean--surface" id="case-studies" aria-labelledby="case-studies-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-success">{!! $content['badge'] ?? 'Use Cases' !!}</div>
            <h2 class="section-title" id="case-studies-title">{!! $content['heading'] ?? 'How We Can Fix <span class="ac">Hidden Ranking Barriers</span>' !!}</h2>
            <p class="section-desc">{!! $content['description'] ?? 'Different industries have to handle different challenges for getting rankings and visibility on AI-driven platforms. That’s what we are focusing on to boost rankings.' !!}</p>
        </div>

        <div class="clean-case-grid">
            @foreach($cases as $case)
            @if(!empty(trim(strip_tags($case['title'] ?? ''))))
            @php
                $caseImgRaw = $case['image'] ?? '';
                $caseImg = empty($caseImgRaw)
                    ? asset('assets/frontend/images/strategic-seo-consulting.webp')
                    : (\Illuminate\Support\Str::startsWith($caseImgRaw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
                        ? asset(ltrim($caseImgRaw, '/'))
                        : asset('storage/' . ltrim($caseImgRaw, '/')));
                $caseName = strip_tags(($case['industry'] ?? '') ?: $case['title']);
                $hasMetric1 = !empty(trim(strip_tags($case['metric_1_value'] ?? '')));
                $hasMetric2 = !empty(trim(strip_tags($case['metric_2_value'] ?? '')));
            @endphp
            <article class="clean-case-card">
                <div class="clean-case-card__top">
                    <img src="{{ $caseImg }}" alt="{{ $caseName }} Case Study" class="clean-case-card__img" loading="lazy" width="380" height="200" />
                </div>
                <div class="clean-case-card__body">
                    @if(!empty($case['industry']))
                    <div class="clean-case-card__meta-bar">
                        <span class="clean-case-card__industry">{!! $case['industry'] !!}</span>
                    </div>
                    @endif

                    <h3 class="card-title">{!! $case['title'] !!}</h3>
                    <p class="card-desc">{!! $case['description'] ?? '' !!}</p>

                    <!-- High-Impact Metric Blocks -->
                    @if($hasMetric1 || $hasMetric2)
                    <div class="clean-case-card__metrics-box">
                        @if($hasMetric1)
                        <div class="clean-case-card__metric-col">
                            <div class="clean-case-card__metric-val">{!! $case['metric_1_value'] !!}</div>
                            <div class="clean-case-card__metric-lbl">{!! $case['metric_1_label'] ?? '' !!}</div>
                        </div>
                        @endif
                        @if($hasMetric2)
                        <div class="clean-case-card__metric-col">
                            <div class="clean-case-card__metric-val">{!! $case['metric_2_value'] !!}</div>
                            <div class="clean-case-card__metric-lbl">{!! $case['metric_2_label'] ?? '' !!}</div>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if(!empty(trim(strip_tags($case['link_text'] ?? ''))))
                    <div class="clean-case-card__footer">
                        <a href="{{ !empty($case['link_url']) ? $case['link_url'] : 'javascript:void(0)' }}" class="clean-link-arrow" aria-label="{{ strip_tags($case['link_text']) }} for {{ $caseName }}">{!! $case['link_text'] !!} <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><use href="{{ local_asset('assets/frontend/icons.svg') }}#arrow-right-02-stroke-rounded"></use></svg></a>
                    </div>
                    @endif
                </div>
            </article>
            @endif
            @endforeach
        </div>

        <!-- Bottom Case Studies Trust Callout Bar -->
        <div class="clean-case-bottom-bar">
            <div class="clean-case-bottom-bar__left">
                <div class="clean-case-bottom-bar__icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#074fae" stroke-width="2.2" focusable="false"><use href="{{ local_asset('assets/frontend/icons.svg') }}#check-round-stroke-rounded"></use></svg>
                </div>
                <div class="clean-case-bottom-bar__text">
                    <strong>{!! $content['bottom_title'] ?? 'Get found where your customers are searching for' !!}</strong>
                    <span>{!! $content['bottom_text'] ?? 'We optimise your brand across all search engines and AI answer platforms.' !!}</span>
                </div>
            </div>
            @if(!empty(trim(strip_tags($barBtnText))))
            <a href="{{ $content['bottom_btn_link'] ?? '#audit-form' }}" class="btn btn-primary btn-sm" aria-label="{{ strip_tags(html_entity_decode($barBtnText)) }}">{!! $barBtnText !!}</a>
            @endif
        </div>
    </div>
</section>
