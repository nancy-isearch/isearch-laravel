<style>

#process .process-clean-grid {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: clamp(40px, 5vw, 70px);
  align-items: start;
}

#process .process-timeline-clean {
  position: relative;
  display: flex;
  flex-direction: column;
}

#process .process-timeline-clean::before {
  content: "";
  position: absolute;
  left: 24px;
  top: 28px;
  bottom: 28px;
  width: 2px;
  background: #e2e8f0;
  z-index: 1;
}

#process .process-step-clean {
  position: relative;
  display: flex;
  gap: 22px;
  z-index: 2;
  padding-bottom: 30px;
}

#process .process-step-clean:last-child {
  padding-bottom: 0;
}

#process .process-step-clean__circle {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: #ffffff;
  border: 2px solid #e2e8f0;
  color: #0b2447;
  font-weight: 600;
  font-size: 1.05rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 10px rgba(11, 36, 71, 0.05);
  transition: all 0.3s ease;
}

#process .process-step-clean:hover .process-step-clean__circle {
  border-color: #074fae;
  background: #074fae;
  color: #ffffff;
  transform: scale(1.08);
  box-shadow: 0 6px 18px rgba(7, 79, 174, 0.25);
}

#process .process-step-clean__content {
  padding-top: 4px;
}

#process .process-step-clean__meta {
  display: inline-block;
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #0284c7;
  margin-bottom: 4px;
}

#process .process-clean-showcase {
  position: sticky;
  top: 110px;
  align-self: start;
}

#process .process-clean-showcase__card {
  background: transparent;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
  position: relative;
  border: none;
}

#process .process-clean-showcase__img-wrap {
  border-radius: 20px;
  overflow: hidden;
  position: relative;
}

#process .process-clean-showcase__img {
  width: 100%;
  height: 480px;
  object-fit: cover;
  display: block;
}

#process .rotating-badge-wrapper {
  position: absolute;
  left: 0;
  top: 50%;
  transform: translate(-50%, -50%);
  z-index: 10;
}

#process .clean-rotating-badge {
  position: relative;
  width: 120px;
  height: 120px;
  background-color: #074fae;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 30px rgba(7, 79, 174, 0.35);
  animation: spin 22s linear infinite;
}

#process .clean-rotating-badge__svg {
  position: absolute;
  width: 100%;
  height: 100%;
  padding: 6px;
  /* ring text SVG is grey by default, force it white on the blue badge */
  filter: brightness(0) invert(1);
}

#process .clean-rotating-badge__center {
  position: absolute;
  width: 58px;
  height: 58px;
  background-color: #ffffff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #074fae;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  animation: spin-reverse 22s linear infinite;
}

@media (max-width: 992px) {
  #process .process-clean-grid {
    grid-template-columns: 1fr;
    gap: 60px;
  }

  #process .process-clean-showcase {
    position: static;
    order: -1;
  }

  #process .process-clean-showcase__img {
    height: 280px;
  }

  #process .rotating-badge-wrapper {
    left: 50%;
    top: auto;
    bottom: -35px;
    transform: translateX(-50%);
  }
}

  @media (max-width: 576px) {
    #process .process-step-clean__circle {
      width: 30px;
      height: 30px;
      font-size: 0.75rem;
    }
    #process .process-timeline-clean::before{
      left: 15px;
    }
    #process .process-step-clean{
      gap: 12px;
      padding-bottom: 20px;
    }
    #process .process-clean-grid{
      gap: 40px;
    }
  }

</style>

@php
    $steps = !empty($content['steps'])
             ? $content['steps']
             : [
                 [
                     'step_meta' => 'Discovery',
                     'step_title' => 'Stage 1: Discover and Discuss',
                     'step_description' => 'After conducting thorough research, we discover your audience, competitors, keywords, and the real questions, and discuss search opportunities with you.',
                 ],
                 [
                     'step_meta' => 'Strategy',
                     'step_title' => 'Stage 2: Planning and Build Strategies',
                     'step_description' => 'Moving ahead with your project, we build an SEO roadmap to cover search intent, content, technical SEO, authority, and AI search visibility.',
                 ],
                 [
                     'step_meta' => 'Optimization',
                     'step_title' => 'Stage 3: Optimize for AI searches',
                     'step_description' => 'To improve your search presence and boost AI brand visibility in the UK, we optimise your website, content, structure, and technical elements.',
                 ],
                 [
                     'step_meta' => 'Execution',
                     'step_title' => 'Stage 4: Execute the Process',
                     'step_description' => 'We create, plan, and execute the complete search engine optimization process to deliver the desired outputs in a given timeline.',
                 ],
                 [
                     'step_meta' => 'Evaluation',
                     'step_title' => 'Step 5: Measure and Improve the Results',
                     'step_description' => 'We track rankings, traffic, conversions, and visibility across Google and AI search, using the insights to continuously improve your performance.',
                 ],
             ];

    $showcaseRaw = $content['showcase_image'] ?? '';
    $showcaseImg = empty($showcaseRaw)
        ? asset('assets/frontend/images/team-discussion.webp')
        : (\Illuminate\Support\Str::startsWith($showcaseRaw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
            ? asset(ltrim($showcaseRaw, '/'))
            : asset('storage/' . ltrim($showcaseRaw, '/')));

    $badgeLogoRaw = $content['badge_logo'] ?? '';
    $badgeLogo = empty($badgeLogoRaw)
        ? asset('assets/frontend/svg/favIcon.svg')
        : (\Illuminate\Support\Str::startsWith($badgeLogoRaw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
            ? asset(ltrim($badgeLogoRaw, '/'))
            : asset('storage/' . ltrim($badgeLogoRaw, '/')));

    $showcaseAlt = strip_tags($content['showcase_alt'] ?? 'Dedicated UK Search & Growth Team Collaborating on Strategic Roadmap');
@endphp

<section class="section-clean section-clean--white" id="process" aria-labelledby="process-title">
    <div class="container-fluid">
        <div class="clean-section-head clean-section-head--center">
            <div class="badge badge-primary">{!! $content['badge'] ?? 'SEO Framework' !!}</div>
            <h2 class="section-title" id="process-title">{!! $content['heading'] ?? 'Our Step-By-Step Process for <span class="ac">Search Engine Optimization</span>' !!}</h2>
            <p class="section-desc">{!! $content['description'] ?? 'Whether it is about ChatGPT SEO or Generative Engine Optimisation, we follow a definite approach and build a roadmap to bring your brand name into SEO searches.' !!}</p>
        </div>

        <div class="process-clean-grid">
            <!-- Left: Timeline Steps -->
            <div class="process-timeline-clean">
                @php $stepNo = 1; @endphp
                @foreach($steps as $step)
                @if(!empty(trim(strip_tags($step['step_title'] ?? ''))))
                <div class="process-step-clean">
                    <div class="process-step-clean__circle" aria-hidden="true">{{ $stepNo++ }}</div>
                    <div class="process-step-clean__content">
                        @if(!empty($step['step_meta']))<span class="process-step-clean__meta">{!! $step['step_meta'] !!}</span>@endif
                        <h3 class="card-title">{!! $step['step_title'] !!}</h3>
                        <p class="card-desc">{!! $step['step_description'] ?? '' !!}</p>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <!-- Right: Sticky Visual Card with Centered Rotating Certification Badge -->
            <div class="process-clean-showcase">
                <div class="process-clean-showcase__card">
                    <!-- Rotating Certification Badge (Centered on Left Border) -->
                    <div class="rotating-badge-wrapper" aria-hidden="true">
                        <div class="clean-rotating-badge">
                            <img src="{{ asset('assets/frontend/svg/rotate-logo-text.svg') }}" alt="" class="clean-rotating-badge__svg" width="120" height="120" loading="lazy" />
                            <div class="clean-rotating-badge__center">
                                <img src="{{ $badgeLogo }}" alt="iSearchSolution Logo" width="32" height="32" loading="lazy" />
                            </div>
                        </div>
                    </div>

                    <!-- Showcase Blueprint Image -->
                    <div class="process-clean-showcase__img-wrap">
                        <img src="{{ $showcaseImg }}" alt="{{ $showcaseAlt }}" class="process-clean-showcase__img" loading="lazy" width="580" height="420" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
