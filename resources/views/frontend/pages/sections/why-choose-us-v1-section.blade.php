<style>
#why-us {
  background: #0b2447;
  color: #ffffff;
  position: relative;
  overflow: hidden;
}

#why-us::before {
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 10% 20%, rgba(2, 132, 199, 0.16) 0%, transparent 50%),
              radial-gradient(circle at 90% 80%, rgba(7, 79, 174, 0.25) 0%, transparent 60%);
  pointer-events: none;
}

#why-us .why-clean__inner {
  display: grid;
  grid-template-columns: 0.85fr 1.15fr;
  gap: clamp(40px, 5vw, 75px);
  align-items: center;
  position: relative;
  z-index: 2;
}

#why-us .why-clean__intro {
  position: relative;
}

#why-us .why-clean__grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

#why-us .why-clean-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  border-radius: 14px;
  padding: 28px 24px;
  transition: all 0.3s ease;
}

#why-us .why-clean-card:hover {
  background: rgba(255, 255, 255, 0.09);
  border-color: rgba(255, 255, 255, 0.25);
  transform: translateY(-4px);
}

#why-us .why-clean-card__icon {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: rgba(2, 132, 199, 0.18);
  color: #38bdf8;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 16px;
  transition: all 0.3s ease;
}

#why-us .why-clean-card:hover .why-clean-card__icon {
  background: #0284c7;
  color: #ffffff;
}

@media (max-width: 992px) {
  #why-us .why-clean__inner {
    grid-template-columns: 1fr;
    gap: 40px;
  }

  #why-us .why-clean__intro {
    position: static;
  }
}

@media (max-width: 576px) {
  #why-us .why-clean__grid {
    grid-template-columns: 1fr;
  }
}
</style>

@php
    $cards = !empty($content['cards'])
             ? $content['cards']
             : [
                 [
                     'title' => 'SEO + AI Expertise',
                     'description' => 'By combining SEO with AI search intelligence, we optimize your visibility for..',
                     'icon' => 'artificial-intelligence-04-stroke-rounded',
                 ],
                 [
                     'title' => '15+ Years of Industry Exposure',
                     'description' => 'Over the years, we have learned how search landscapes evolve with changing..',
                     'icon' => 'star-stroke-rounded',
                 ],
                 [
                     'title' => '300+ UK Projects Delivered',
                     'description' => 'We’ve delivered 200+ projects for UK clients across different industries, goals..',
                     'icon' => 'check-round-stroke-rounded',
                 ],
                 [
                     'title' => '360° Customer Support',
                     'description' => 'From keyword research to content optimisation, our team offers..',
                     'icon' => 'customer-service-01-stroke-rounded',
                 ],
             ];
    $btnText = $content['btn_text'] ?? 'Book Strategy Call';
@endphp

<section class="section-clean" id="why-us" aria-labelledby="why-us-title">
    <div class="container-fluid">
        <div class="why-clean__inner">
            <div class="why-clean__intro">
                <div class="badge badge-white">{!! $content['badge'] ?? 'Why choose iSearchSolution?' !!}</div>
                <h2 class="section-title section-title-white" id="why-us-title">{!! $content['heading'] ?? 'We Build for Real Buyers, Not for Bots' !!}</h2>
                <p class="section-desc section-desc-white">{!! $content['description'] ?? 'Forget stuffing content with keywords. We focus on what your buyers ask, why they ask it, and how to frame your brand in the answers they find across Google and AI search.' !!}</p>
                @if(!empty(trim(strip_tags($btnText))))
                <a href="{{ $content['btn_link'] ?? '#audit-form' }}" class="btn btn-white" aria-label="{{ strip_tags($btnText) }}">
                    <span>{!! $btnText !!}</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><use href="{{ local_asset('assets/frontend/icons.svg') }}#arrow-right-02-stroke-rounded"></use></svg>
                </a>
                @endif
            </div>

            <div class="why-clean__grid">
                @foreach($cards as $card)
                @if(!empty(trim(strip_tags($card['title'] ?? ''))))
                <div class="why-clean-card">
                    <div class="why-clean-card__icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" focusable="false"><use href="{{ local_asset('assets/frontend/icons.svg') }}#{{ \Illuminate\Support\Str::afterLast($card['icon'] ?? 'artificial-intelligence-04-stroke-rounded', '#') }}"></use></svg>
                    </div>
                    <h3 class="card-title card-title-white">{!! $card['title'] !!}</h3>
                    <p class="card-desc card-desc-white">{!! $card['description'] ?? '' !!}</p>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
