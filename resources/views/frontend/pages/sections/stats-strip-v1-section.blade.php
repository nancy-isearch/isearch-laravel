<style>
.clean-stats-strip {
  background: #0b2447;
  color: #ffffff;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  position: relative;
  overflow: hidden;
}

.clean-stats-strip::before {
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 15% 50%, rgba(2, 132, 199, 0.2) 0%, transparent 50%),
              radial-gradient(circle at 85% 50%, rgba(7, 79, 174, 0.28) 0%, transparent 55%);
  pointer-events: none;
}

.clean-stats-strip .clean-stats-grid {
  display: grid;
  grid-template-columns: repeat(var(--stats-cols, 4), 1fr);
  gap: 20px;
  text-align: center;
  position: relative;
  z-index: 2;
}

.clean-stats-strip .clean-stat-item {
  position: relative;
  padding: 10px 20px;
}

.clean-stats-strip .clean-stat-item:not(:last-child)::after {
  content: "";
  position: absolute;
  right: 0;
  top: 15%;
  bottom: 15%;
  width: 1px;
  background: rgba(255, 255, 255, 0.16);
}

.clean-stats-strip .clean-stat-number {
  font-size: clamp(2.2rem, 3.4vw, 3.1rem);
  font-weight: 600;
  color: #ffffff;
  line-height: 1.1;
  margin-bottom: 8px;
  letter-spacing: -0.02em;
}

.clean-stats-strip .clean-stat-label {
  font-size: 0.86rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.78);
  text-transform: uppercase;
  letter-spacing: 0.06em;
  margin: 0;
}

@media (max-width: 992px) {
  .clean-stats-strip .clean-stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .clean-stats-strip .clean-stat-item:nth-child(2)::after {
    display: none;
  }
}

@media (max-width: 576px) {
  .clean-stats-strip .clean-stats-grid {
    grid-template-columns: 1fr;
  }

  .clean-stats-strip .clean-stat-item::after {
    display: none !important;
  }
}

</style>

@php
    $stats = !empty($content['stats'])
             ? $content['stats']
             : [
                 ['value' => '800+', 'label' => 'Trusted by Global Brands'],
                 ['value' => '80%', 'label' => 'Revenue Growth'],
                 ['value' => '15+', 'label' => 'Years of Expertise'],
                 ['value' => '25K+', 'label' => 'Keyword Ranked'],
             ];
    $stats = array_values(array_filter($stats, fn ($s) => !empty(trim(strip_tags($s['value'] ?? '')))));
@endphp

<section class="section-py-sm clean-stats-strip" aria-label="{{ strip_tags($content['aria_label'] ?? 'Key Performance Statistics and Growth Results') }}">
    <div class="container-fluid">
        <div class="clean-stats-grid" style="--stats-cols: {{ max(1, min(count($stats), 4)) }};">
            @foreach($stats as $stat)
            <div class="clean-stat-item">
                <div class="clean-stat-number">{!! $stat['value'] !!}</div>
                <p class="clean-stat-label">{!! $stat['label'] ?? '' !!}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
