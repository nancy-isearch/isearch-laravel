<style>
#reporting {
  position: relative;
  overflow: hidden;
  background: radial-gradient(ellipse at 85% 25%, rgba(16, 185, 129, 0.12) 0%, transparent 50%),
    radial-gradient(ellipse at 15% 75%, rgba(5, 150, 105, 0.08) 0%, transparent 50%),
    linear-gradient(180deg, #ecf8f1 0%, #dff3e7 50%, #e9f7ef 100%);
  border-top: 1px solid #caecda;
  border-bottom: 1px solid #caecda;
}


#reporting::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: linear-gradient(to right, rgba(16, 185, 129, 0.06) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(16, 185, 129, 0.06) 1px, transparent 1px);
  background-size: 32px 32px;
  pointer-events: none;
  z-index: 0;
}

#reporting .form-section-grid {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 48px;
  align-items: center;
}

#reporting .audit-bullet-list {
  list-style: none;
  padding: 0;
  margin: 0 0 24px 0;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

#reporting .audit-bullet-list li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  font-size: 0.95rem;
  color: #475569;
  line-height: 1.5;
}

#reporting .audit-bullet-list li svg {
  flex-shrink: 0;
  margin-top: 2px;
}

#reporting .audit-bullet-list--no-margin {
  margin-bottom: 0;
}

#reporting .glass-card {
  border-radius: 16px;
  box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
  transition: box-shadow 0.3s ease;
}

#reporting .glass-card:hover {
  box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.15);
}

#reporting .reporting-live-card {
  padding: 36px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  border: 1px solid rgba(5, 150, 105, 0.2);
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(11, 36, 71, 0.06);
}

#reporting .reporting-live-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 22px;
}

#reporting .reporting-live-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #0b2447;
  margin: 0;
}

#reporting .reporting-stats-row {
  display: flex;
  justify-content: space-around;
  text-align: center;
  margin-bottom: 24px;
  background: #f8fafc;
  padding: 18px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
}

#reporting .reporting-stat-col {
  flex: 1;
}

#reporting .reporting-stat-col--bordered {
  border-left: 1px solid #e2e8f0;
}

#reporting .reporting-stat-label {
  font-size: 12px;
  text-transform: uppercase;
  color: #64748b;
  font-weight: 600;
  margin-bottom: 6px;
}

#reporting .reporting-stat-val {
  font-size: 1.75rem;
  font-weight: 600;
  color: #0b2447;
  margin: 0;
}

#reporting .reporting-stat-trend {
  font-size: 0.95rem;
  color: #059669;
}

#reporting .reporting-quote-box {
  font-size: 0.9rem;
  color: #64748b;
  line-height: 1.55;
}

#reporting .reporting-quote-text {
  margin-bottom: 12px;
}

@media (max-width: 992px) {
  #reporting .form-section-grid {
    grid-template-columns: 1fr;
    gap: 36px;
  }
}

@media (max-width: 576px) {

  #reporting .reporting-live-card {
    padding: 24px 18px;
  }

  #reporting .reporting-stats-row {
    flex-direction: column;
    gap: 16px;
  }

  #reporting .reporting-stat-col--bordered {
    border-left: none;
    border-top: 1px solid #e2e8f0;
    padding-left: 0;
    padding-top: 16px;
  }
}

@media (max-width: 480px) {
  #reporting .glass-card {
    padding: 20px;
  }

}
</style>

@php
    $bullets = !empty($content['bullets'])
               ? $content['bullets']
               : [
                   ['bullet_title' => 'You are using generic content:', 'bullet_text' => 'Target UK buyers and local pain points.'],
                   ['bullet_title' => 'No optimization for AI/AEO visibility:', 'bullet_text' => 'Structure your content so AI tools pull answers.'],
                   ['bullet_title' => 'Not paying attention to technical issues:', 'bullet_text' => 'Load time, broken schema, or thin pages matters a lot for rankings.'],
               ];

    $stats = !empty($content['stats'])
             ? $content['stats']
             : [
                 ['label' => 'Informational queries', 'value' => '36%', 'trend' => '↑'],
                 ['label' => 'More clicks per impression', 'value' => '120%', 'trend' => '↑'],
             ];
@endphp

<section class="section-clean" id="reporting" aria-labelledby="reporting-title">
    <div class="container-fluid">
        <div class="form-section-grid">
            <div class="form-info">
                <div class="badge badge-success">{!! $content['badge'] ?? 'Hidden Ranking Barriers' !!}</div>
                <h2 class="section-title" id="reporting-title">{!! $content['heading'] ?? 'What’s Holding Your Rankings Back in the UK?' !!}</h2>
                <p class="section-desc">
                    {!! $content['description'] ?? 'You are doing everything right, but your rankings are still not improving, and you\'re getting no visibility on AI. You cannot find anything on the surface; you need to dive deep or connect with a professional AEO agency in the UK.' !!}
                </p>
                <ul class="audit-bullet-list audit-bullet-list--no-margin">
                    @foreach($bullets as $bullet)
                    @if(!empty(trim(strip_tags(($bullet['bullet_title'] ?? '') . ($bullet['bullet_text'] ?? '')))))
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                        <span>
                            @if(!empty($bullet['bullet_title']))<strong>{!! $bullet['bullet_title'] !!}</strong>@endif
                            {!! $bullet['bullet_text'] ?? '' !!}
                        </span>
                    </li>
                    @endif
                    @endforeach
                </ul>
            </div>

            <!-- Visually engaging AI Overview card -->
            <div class="glass-card reporting-live-card">
                <div class="reporting-live-header">
                    <h4 class="reporting-live-title">{!! $content['card_title'] ?? 'AI Overview' !!}</h4>
                    <span class="badge badge-success badge-sm">{!! $content['card_badge'] ?? 'AI Search Trend' !!}</span>
                </div>

                <div class="reporting-stats-row">
                    @foreach($stats as $stat)
                    @if(!empty(trim(strip_tags($stat['value'] ?? ''))))
                    <div class="reporting-stat-col {{ $loop->first ? '' : 'reporting-stat-col--bordered' }}">
                        <p class="reporting-stat-label">{!! $stat['label'] ?? '' !!}</p>
                        <h5 class="reporting-stat-val">{!! $stat['value'] !!} @if(!empty($stat['trend']))<span class="reporting-stat-trend">{!! $stat['trend'] !!}</span>@endif</h5>
                    </div>
                    @endif
                    @endforeach
                </div>

                <div class="reporting-quote-box">
                    <p class="reporting-quote-text" style="margin-bottom:0; font-size:0.92rem; line-height:1.6; color:#475569;">
                        {!! $content['card_text'] ?? 'The impact of AI is greater at the top of the funnel (TOFU) than other stages. You can find AI overview in 36% of informational queries, compared with 8% of commercial and 5% of transactional queries. Also, AI overview earns 120% more impressions than uncited pages in the same results.' !!}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
