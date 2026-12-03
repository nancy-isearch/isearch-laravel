<style>
.hero-uk-layout {
  position: relative;
  z-index: 20;
  min-height: auto;
  padding: 60px 0;
  overflow-x: clip;
  overflow-y: visible;
  display: flex;
  align-items: center;
  background-position: center 20%;
  background-size: cover;
  background-repeat: no-repeat;
  color: var(--text-main);
  border-bottom: none;
}

.hero-uk-layout .hero-bg-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
      180deg,
      rgba(255, 255, 255, 0.1) 0%,
      rgba(255, 255, 255, 0.22) 22%,
      rgba(255, 255, 255, 0.65) 60%,
      rgba(255, 255, 255, 0.35) 82%,
      rgba(255, 255, 255, 0.92) 95%,
      #ffffff 100%
    ),
    radial-gradient(
      ellipse 65% 80% at 20% 45%,
      rgba(255, 255, 255, 0.94) 0%,
      rgba(255, 255, 255, 0.85) 35%,
      rgba(255, 255, 255, 0.50) 65%,
      rgba(255, 255, 255, 0) 100%
    ),
    linear-gradient(
      90deg,
      rgba(255, 255, 255, 0.94) 0%,
      rgba(255, 255, 255, 0.90) 24%,
      rgba(255, 255, 255, 0.82) 36%,
      rgba(255, 255, 255, 0.52) 48%,
      rgba(255, 255, 255, 0.15) 58%,
      rgba(255, 255, 255, 0.00) 66%,
      rgba(255, 255, 255, 0.10) 78%,
      rgba(255, 255, 255, 0.55) 100%
    );
  z-index: 1;
  pointer-events: none;
}

.hero-uk-layout .hero-network-svg {
  position: absolute;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  opacity: 0.25;
}

.hero-uk-layout .hero-container-layout {
  display: grid;
  grid-template-columns: minmax(360px, 600px) minmax(120px, 1fr) minmax(340px, 420px);
  gap: 20px;
  align-items: center;
  position: relative;
  z-index: 2;
}

.hero-uk-layout .hero-info {
  max-width: 600px;
  z-index: 3;
}

.hero-uk-layout .hero-desc {
  text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
}

.hero-uk-layout .hero-feature-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px 12px;
  max-width: 440px;
  margin-bottom: 24px;
}

.hero-uk-layout .hero-feature-card {
  background: rgba(255, 255, 255, 0.92);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(7, 79, 174, 0.15);
  border-radius: 50px;
  padding: 7px 14px 7px 8px;
  display: flex;
  flex-direction: row;
  align-items: center;
  text-align: left;
  gap: 10px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
  transition: var(--transition-smooth);
}

.hero-uk-layout .hero-feature-card:hover {
  transform: translateY(-2px);
  border-color: rgba(7, 79, 174, 0.35);
  background: #ffffff;
  box-shadow: 0 6px 16px rgba(7, 79, 174, 0.1);
}

.hero-uk-layout .feature-icon-wrap {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: rgba(7, 79, 174, 0.08);
  color: var(--color-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: var(--transition-smooth);
}

.hero-uk-layout .hero-feature-card:hover .feature-icon-wrap {
  background: var(--color-primary);
  color: #ffffff;
}

.hero-uk-layout .feature-label {
  font-size: 0.82rem;
  font-weight: 600;
  color: #0f172a;
  line-height: 1.2;
  white-space: nowrap;
}

.hero-uk-layout .hero-center-spacer {
  min-height: 150px;
  pointer-events: none;
}

.hero-uk-layout .hero-form-container {
  width: 100%;
  max-width: 420px;
  justify-self: end;
  z-index: 3;
}

.hero-uk-layout .hero-form-card {
  background: rgba(255, 255, 255, 0.94);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(255, 255, 255, 0.9);
  border-radius: 24px;
  padding: 28px 24px;
  box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.12),
    0 0 0 1px rgba(15, 23, 42, 0.05);
  transition: var(--transition-smooth);
}

.hero-uk-layout .hero-form-card:hover {
  box-shadow: 0 25px 55px -10px rgba(15, 23, 42, 0.16),
    0 0 0 1px rgba(7, 79, 174, 0.15);
}

.hero-uk-layout .hero-form-title {
  font-size: 1.45rem;
  font-weight: 600;
  margin-bottom: 16px;
  color: #0f172a;
  letter-spacing: -0.02em;
  font-style: normal;
}

.hero-uk-layout .hero-form-subtitle {
  font-size: 0.85rem;
  color: #64748b;
  margin-bottom: 18px;
  line-height: 1.4;
}

.hero-uk-layout .hero-lead-form .form-group {
  margin-bottom: 10px;
}

.hero-uk-layout .form-row-2col {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
  margin-bottom: 10px;
}

.hero-uk-layout .form-row-2col .form-group {
  margin-bottom: 0;
}

.hero-uk-layout .hero-lead-form .form-input,
.hero-uk-layout .hero-lead-form .form-select {
  width: 100%;
  border: 1px solid #cbd5e1;
  border-radius: 10px;
  padding: 10px 14px;
  font-size: 0.88rem;
  background: #ffffff;
  color: #0f172a;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.hero-uk-layout .hero-lead-form .form-select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23475569'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
  background-size: 16px;
  padding-right: 40px;
  cursor: pointer;
}

.hero-uk-layout .hero-lead-form .form-select:invalid,
.hero-uk-layout .hero-lead-form .form-select option[value=""] {
  color: #94a3b8;
}

.hero-uk-layout .hero-lead-form .form-select option {
  color: #0f172a;
  background: #ffffff;
}

.hero-uk-layout .hero-lead-form .form-input:focus,
.hero-uk-layout .hero-lead-form .form-select:focus,
.hero-uk-layout .hero-lead-form .form-textarea:focus {
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(7, 79, 174, 0.12);
}

.hero-uk-layout .hero-lead-form .form-input.is-invalid,
.hero-uk-layout .hero-lead-form .form-select.is-invalid,
.hero-uk-layout .hero-lead-form .form-textarea.is-invalid,
.hero-uk-layout .hsc-multiselect__btn.is-invalid {
  border-color: #dc2626 !important;
  box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12) !important;
}

.hero-uk-layout .hsc-multiselect {
  position: relative;
  width: 100%;
}

.hero-uk-layout .hsc-multiselect__btn {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  text-align: left;
  width: 100%;
  min-height: 44px;
  padding: 6px 12px !important;
  background-image: none !important;
  cursor: pointer;
}

.hero-uk-layout .hsc-multiselect.is-open .hsc-multiselect__btn {
  border-color: #60a5fa;
  box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.22);
}

.hero-uk-layout .hsc-multiselect__chips {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 5px;
  flex: 1;
  min-width: 0;
}

.hero-uk-layout .hsc-multiselect__text.is-placeholder {
  color: #94a3b8;
  font-size: 0.88rem;
}

.hero-uk-layout .hsc-chip {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 8px;
  border-radius: 999px;
  background: #eef4ff;
  border: 1px solid #bfdbfe;
  color: #1e3a8a;
  font-size: 11.5px;
  font-weight: 500;
  line-height: 1.35;
  max-width: 165px;
}

.hero-uk-layout .hsc-chip__label {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.hero-uk-layout .hsc-chip__remove {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: none;
  background: transparent;
  color: #475569;
  font-size: 13px;
  line-height: 1;
  padding: 0 1px;
  cursor: pointer;
}

.hero-uk-layout .hsc-chip__remove:hover {
  color: #dc2626;
}

.hero-uk-layout .hsc-chip--more {
  background: #074fae;
  border-color: #074fae;
  color: #ffffff;
  font-weight: 700;
}

.hero-uk-layout .hsc-multiselect__controls {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
  color: #64748b;
}

.hero-uk-layout .hsc-multiselect__clear {
  display: none;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  border: none;
  border-radius: 50%;
  background: transparent;
  color: #64748b;
  cursor: pointer;
  padding: 0;
}

.hero-uk-layout .hsc-multiselect__clear.is-visible {
  display: inline-flex;
}

.hero-uk-layout .hsc-multiselect__clear:hover {
  background: #fee2e2;
  color: #dc2626;
}

.hero-uk-layout .hsc-multiselect__chevron {
  transition: transform 0.18s ease;
}

.hero-uk-layout .hsc-multiselect.is-open .hsc-multiselect__chevron {
  transform: rotate(180deg);
}

.hero-uk-layout .hsc-multiselect__menu {
  position: absolute;
  top: calc(100% + 5px);
  left: 0;
  right: 0;
  z-index: 999;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 12px;
  box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
  overflow: hidden;
  display: none;
}

.hero-uk-layout .hsc-multiselect.is-open .hsc-multiselect__menu {
  display: block;
}

.hero-uk-layout .hsc-multiselect__search-wrap {
  padding: 8px 10px;
  border-bottom: 1px solid #e2e8f0;
  background: #ffffff;
  position: relative;
}

.hero-uk-layout .hsc-multiselect__search-icon {
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  pointer-events: none;
}

.hero-uk-layout .hsc-multiselect__search {
  width: 100%;
  height: 36px;
  padding: 0 10px 0 30px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 13px;
  color: #0f172a;
  outline: none;
}

.hero-uk-layout .hsc-multiselect__search:focus {
  border-color: #60a5fa;
  box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.18);
}

.hero-uk-layout .hsc-multiselect__list {
  max-height: 216px;
  overflow-y: auto;
  padding: 4px 0 8px;
}

.hero-uk-layout .hsc-multiselect__opt {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 14px;
  font-size: 0.87rem;
  color: #1e293b;
  cursor: pointer;
  margin: 0;
  user-select: none;
  transition: background-color 0.14s ease, color 0.14s ease;
}

.hero-uk-layout .hsc-multiselect__opt:hover {
  background: #f1f5fd;
}

.hero-uk-layout .hsc-multiselect__opt.is-selected {
  background: #eef4ff;
  color: #1e40af;
  font-weight: 500;
}

.hero-uk-layout .hsc-multiselect__opt input[type="checkbox"] {
  width: 16px;
  height: 16px;
  accent-color: #074fae;
  flex-shrink: 0;
  cursor: pointer;
}

.hero-uk-layout .hero-lead-form .field-error {
  font-size: 0.72rem;
  color: #dc2626;
  line-height: 1.2;
  margin-top: 3px;
  display: block;
  font-weight: 500;
}

.hero-uk-layout .hero-lead-form .recaptcha-form-group {
  margin-top: 10px;
  margin-bottom: 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.hero-uk-layout .hero-lead-form .form-textarea {
  resize: vertical;
  min-height: 76px;
}

/* ==========================================================================
   Responsive Breakpoints
   ========================================================================== */

@media (max-width: 1200px) {
  .hero-uk-layout .hero-bg-overlay {
    background: linear-gradient(
        180deg,
        rgba(255, 255, 255, 0.1) 0%,
        rgba(255, 255, 255, 0.25) 25%,
        rgba(255, 255, 255, 0.35) 80%,
        rgba(255, 255, 255, 0.92) 95%,
        #ffffff 100%
      ),
      linear-gradient(
        90deg,
        rgba(255, 255, 255, 0.95) 0%,
        rgba(255, 255, 255, 0.90) 40%,
        rgba(255, 255, 255, 0.65) 60%,
        rgba(255, 255, 255, 0.35) 75%,
        rgba(255, 255, 255, 0.65) 100%
      );
  }

  .hero-uk-layout .hero-container-layout {
    grid-template-columns: 1fr 1fr;
    gap: 30px;
  }

  .hero-uk-layout .hero-center-spacer {
    display: none;
  }

  .hero-uk-layout .hero-form-container {
    justify-self: center;
  }
}

@media (max-width: 992px) {
  .hero-uk-layout {
    padding: 50px 0;
    min-height: auto;
    background-position: center center;
  }

  .hero-uk-layout .container-fluid,
  .hero-uk-layout .hero-container-layout {
    padding-left: 20px !important;
    padding-right: 20px !important;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto !important;
  }

  .hero-uk-layout .hero-bg-overlay {
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.94) 0%, rgba(255, 255, 255, 0.98) 85%, #ffffff 100%);
  }

  .hero-uk-layout .hero-container-layout {
    grid-template-columns: 1fr;
    text-align: left;
    gap: 36px;
  }

  .hero-uk-layout .hero-info {
    max-width: 100%;
    margin: 0;
  }

  .hero-uk-layout .hero-feature-grid {
    grid-template-columns: repeat(2, 1fr);
    max-width: 500px;
    margin-left: 0;
    margin-right: 0;
  }

  .hero-uk-layout .hero-form-container {
    max-width: 520px;
    margin: 0 auto;
    justify-self: stretch;
  }
}

@media (max-width: 768px) {
  .hero-uk-layout {
    padding: 40px 0;
  }

  .hero-uk-layout .container-fluid,
  .hero-uk-layout .hero-container-layout {
    padding-left: 16px !important;
    padding-right: 16px !important;
  }

  .hero-uk-layout .hero-title {
    font-size: clamp(2rem, 5vw, 2.4rem);
    line-height: 1.18;
  }

  .hero-uk-layout .hero-desc {
    font-size: 0.98rem;
    line-height: 1.55;
    margin-bottom: 20px;
  }

  .hero-uk-layout .hero-feature-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    max-width: 100%;
  }

  .hero-uk-layout .hero-feature-card {
    padding: 8px 12px 8px 8px;
  }

  .hero-uk-layout .feature-label {
    white-space: normal;
    font-size: 0.8rem;
    line-height: 1.25;
  }

  .hero-uk-layout .hero-lead-form .form-input,
  .hero-uk-layout .hero-lead-form .form-select,
  .hero-uk-layout .hero-lead-form .form-textarea {
    font-size: 16px;
  }
}

@media (max-width: 576px) {
  .hero-uk-layout {
    padding: 32px 0 36px;
  }

  .hero-uk-layout .hero-container-layout {
    gap: 28px;
  }

  .hero-uk-layout .hero-title {
    font-size: clamp(1.7rem, 6.2vw, 2.1rem);
    line-height: 1.2;
    margin-bottom: 14px;
  }

  .hero-uk-layout .hero-desc {
    font-size: 0.92rem;
    line-height: 1.5;
    margin-bottom: 18px;
  }

  .hero-uk-layout .hero-feature-grid {
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 20px;
  }

  .hero-uk-layout .hero-feature-card {
    border-radius: 14px;
    padding: 8px 10px;
    gap: 8px;
  }

  .hero-uk-layout .feature-icon-wrap {
    width: 26px;
    height: 26px;
    min-width: 26px;
  }

  .hero-uk-layout .feature-icon-wrap svg {
    width: 14px;
    height: 14px;
  }

  .hero-uk-layout .feature-label {
    font-size: 0.76rem;
    white-space: normal;
    line-height: 1.2;
    word-break: break-word;
  }

  .hero-uk-layout .hero-form-container {
    max-width: 100%;
    width: 100%;
  }

  .hero-uk-layout .hero-form-card {
    border-radius: 20px;
    padding: 24px 18px;
    box-shadow: 0 14px 35px -8px rgba(15, 23, 42, 0.12),
      0 0 0 1px rgba(15, 23, 42, 0.06);
  }

  .hero-uk-layout .hero-form-title {
    font-size: 1.3rem;
    margin-bottom: 14px;
    text-align: center;
  }

  .hero-uk-layout .form-row-2col {
    grid-template-columns: 1fr;
    gap: 10px;
  }

  .hero-uk-layout .hero-lead-form .form-group {
    margin-bottom: 10px;
  }

  .hero-uk-layout .hero-lead-form .form-input,
  .hero-uk-layout .hero-lead-form .form-select {
    padding: 11px 13px;
    border-radius: 9px;
  }

  .hero-uk-layout .hero-lead-form .form-textarea {
    min-height: 70px;
    padding: 11px 13px;
    border-radius: 9px;
  }

  .hero-uk-layout #hsc-submitBtn {
    padding: 12px 20px;
    font-size: 0.95rem;
    min-height: 48px;
  }
}

@media (max-width: 380px) {
  .hero-uk-layout {
    padding: 26px 0 30px;
  }

  .hero-uk-layout .hero-title {
    font-size: 1.55rem;
  }

  .hero-uk-layout .hero-feature-grid {
    grid-template-columns: 1fr;
    gap: 6px;
  }

  .hero-uk-layout .hero-feature-card {
    border-radius: 50px;
    padding: 7px 12px 7px 8px;
  }

  .hero-uk-layout .feature-label {
    white-space: nowrap;
    font-size: 0.8rem;
  }

  .hero-uk-layout .hero-form-card {
    padding: 20px 14px;
    border-radius: 16px;
  }

  .hero-uk-layout .hero-form-title {
    font-size: 1.2rem;
  }

  .hero-uk-layout .hero-lead-form .g-recaptcha {
    transform: scale(0.82);
    transform-origin: center top;
  }
}
</style>

@php
    $bgImage = isset($content['bg_image']) && !empty($content['bg_image'])
                ? asset('storage/' . $content['bg_image'])
                : asset('assets/frontend/images/hero-uk-main.webp');
    
    $features = isset($content['features']) && count($content['features']) > 0 
                ? $content['features'] 
                : [
                    ['label' => 'Free AI SEO Audit', 'icon' => 'file-text-stroke-rounded'],
                    ['label' => 'Local SEO Proficiency', 'icon' => 'map-pin-stroke-rounded'],
                    ['label' => 'UK SEO Experts', 'icon' => 'layers-stroke-rounded'],
                    ['label' => 'AI Assistance 24x7', 'icon' => 'headset-stroke-rounded']
                ];
@endphp

<section class="hero-uk-layout" id="home" aria-labelledby="hero-title" style="background-image: url('{{ $bgImage }}');">
    <!-- Background light gradient overlay for maximum readability while keeping center image crystal clear -->
    <div class="hero-bg-overlay" aria-hidden="true"></div>
    <div class="hero-network-svg" aria-hidden="true">
        <svg width="100%" height="100%" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <use href="{{ local_asset('assets/frontend/media/icons/icons.svg#hero-bg-lines') }}"></use>
        </svg>
    </div>

    <div class="container-fluid hero-container-layout">
        <!-- Left Column: Content -->
        <div class="hero-info">
            @if(isset($content['badge']) && !empty($content['badge']))
            <div class="badge badge-hero" style="display: inline-block; padding: 6px 14px; font-size: 0.85rem; font-weight: 600; background: rgba(7,79,174,0.1); color: #074fae; border-radius: 50px; margin-bottom: 16px;">
                {!! $content['badge'] !!}
            </div>
            @else 
            <div class="badge badge-hero" style="display: inline-block; padding: 6px 14px; font-size: 0.85rem; font-weight: 600; background: rgba(7,79,174,0.1); color: #074fae; border-radius: 50px; margin-bottom: 16px;">
                Next-Gen Search Intelligence
            </div>
            @endif

            <h1 class="hero-title" id="hero-title">{!! $content['heading'] ?? 'Stop Chasing Rankings - <span style="color:#074fae">Be the Answer on AI Recommends</span>' !!}</h1>
            
            <p class="hero-desc">{!! $content['description'] ?? 'Go beyond chasing blue links and acquire the spot where 29 million people are searching for answers to their queries, with iSearchSolution - An experienced AI-driven SEO Company in the UK.' !!}</p>

            <!-- Feature Cards -->
            <div class="hero-feature-grid" role="list" aria-label="Key Agency Strengths">
                @foreach($features as $feature)
                <div class="hero-feature-card" role="listitem">
                    <div class="feature-icon-wrap" aria-hidden="true">
                        {!! render_icon($feature['icon'] ?? 'check-circle-2', 'w-4 h-4') !!}
                    </div>
                    <span class="feature-label">{!! $feature['label'] ?? '' !!}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Center Column: Visual Breathing Space -->
        <div class="hero-center-spacer" aria-hidden="true"></div>

        <!-- Right Column: Lead Form Card -->
        <div class="hero-form-container">
            <div class="hero-form-card">
                <h2 class="hero-form-title">Request A Free Proposal</h2>
                
                @php
                    // Form texts from the page builder; empty = the original copy
                    $formText = fn ($key, $default) => filled($content[$key] ?? null) ? strip_tags($content[$key]) : $default;
                    // Service dropdown: one option per line in the page builder
                    $serviceOptions = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $formText('service_options',
                        "Search Engine Optimization (SEO)\nSocial Media\nPaid Ads / Performance Marketing\nOnline Reputation Management (ORM)\nWeb Design\nWeb Application\nMobile App Development\nWeb Analytics\nDevOps Services\nSoftware Solutions\nWebsite Development\nOther Service"
                    )))));
                @endphp
                {{-- Submitted by enquiry-form.js to /enquiry; listed in Admin > Enquiries under the form label --}}
                <form
                    id="hscEnquiryForm"
                    action="{{ url('/enquiry') }}"
                    method="post"
                    name="issContactForm"
                    autocomplete="off"
                    class="hero-lead-form"
                    aria-label="Enquiry &amp; SEO Audit Request Form"
                    data-enquiry-form="{{ $formText('form_label', 'Hero Stop Chasing Section') }}"
                    data-success-message="{{ $formText('success_message', 'Thank you! We\'ve received your enquiry and will get back to you shortly.') }}"
                    data-redirect="{{ config('enquiry.thank_you_url') }}"
                >
                    @csrf
                    <div class="form-row-2col">
                        <div class="form-group">
                            <label for="hsc-name" class="visually-hidden">Full Name</label>
                            <input type="text" id="hsc-name" name="name" class="form-input" placeholder="{{ $formText('name_placeholder', 'Full name*') }}" autocomplete="name" aria-required="true" required />
                        </div>
                        <div class="form-group">
                            <label for="hsc-mobile" class="visually-hidden">Phone Number</label>
                            <input type="tel" id="hsc-mobile" name="mobile" class="form-input" placeholder="{{ $formText('mobile_placeholder', 'Phone number*') }}" autocomplete="tel" aria-required="true" required />
                        </div>
                    </div>

                    <div class="form-row-2col">
                        <div class="form-group">
                            <label for="hsc-email" class="visually-hidden">Business Email</label>
                            <input type="email" id="hsc-email" name="email" class="form-input" placeholder="{{ $formText('email_placeholder', 'Your email*') }}" autocomplete="email" aria-required="true" required />
                        </div>
                        <div class="form-group">
                            <label for="hsc-url" class="visually-hidden">Website URL</label>
                            <input type="text" inputmode="url" id="hsc-url" name="url" class="form-input" placeholder="{{ $formText('url_placeholder', 'Website URL') }}" autocomplete="url" />
                        </div>
                    </div>

                    @if($serviceOptions)
                    @php $servicePlaceholder = $formText('service_placeholder', 'Choose Services*'); @endphp
                    <div class="form-group">
                        <label for="hsc-service-btn" class="visually-hidden">Choose Services</label>
                        <div class="hsc-multiselect" id="hsc-service-wrap" data-placeholder="{{ $servicePlaceholder }}">
                            <input type="hidden" name="service" id="hsc-service-value" value="" />
                            <div id="hsc-service-btn"
                                 role="button"
                                 tabindex="0"
                                 class="form-input form-select hsc-multiselect__btn"
                                 aria-haspopup="listbox"
                                 aria-expanded="false">
                                <div class="hsc-multiselect__chips" id="hsc-service-chips">
                                    <span class="hsc-multiselect__text is-placeholder">{{ $servicePlaceholder }}</span>
                                </div>
                                <span class="hsc-multiselect__controls">
                                    <button type="button" class="hsc-multiselect__clear" id="hsc-service-clear" aria-label="Clear selected services" title="Clear all">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                    </button>
                                    <svg class="hsc-multiselect__chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                </span>
                            </div>
                            <div class="hsc-multiselect__menu" role="listbox" aria-multiselectable="true">
                                <div class="hsc-multiselect__search-wrap">
                                    <svg class="hsc-multiselect__search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                    <input type="text" class="hsc-multiselect__search" id="hsc-service-search" placeholder="Search services..." autocomplete="off" />
                                </div>
                                <div class="hsc-multiselect__list">
                                    @foreach($serviceOptions as $option)
                                        <label class="hsc-multiselect__opt" data-label="{{ strtolower($option) }}">
                                            <input type="checkbox" value="{{ $option }}" class="hsc-service-cb" />
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="hsc-requirement" class="visually-hidden">Project Goals or Message</label>
                        <textarea id="hsc-requirement" name="requirement" class="form-input form-textarea" placeholder="{{ $formText('message_placeholder', 'Type your message / growth goals*') }}" rows="3" aria-required="true" required></textarea>
                    </div>

                    <button type="submit" id="hsc-submitBtn" name="submit" class="btn btn-primary w-100" style="background:#074fae; color:#fff; border-radius:10px; border:none;" aria-label="Submit Enquiry for Free Strategy Audit">
                        <span style="display:flex; align-items:center; justify-content:center; gap:8px;">{{ $formText('submit_btn_text', 'Enquire Now') }}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <use href="{{ local_asset('assets/frontend/icons.svg') }}#arrow-right-01-stroke-rounded"></use>
                        </svg>
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var wrap = document.getElementById('hsc-service-wrap');
    if (!wrap) return;
    var btn = document.getElementById('hsc-service-btn');
    var hidden = document.getElementById('hsc-service-value');
    var chipsBox = document.getElementById('hsc-service-chips');
    var clearBtn = document.getElementById('hsc-service-clear');
    var searchInput = document.getElementById('hsc-service-search');
    var placeholder = wrap.getAttribute('data-placeholder') || 'Choose Services*';
    var form = wrap.closest('form');
    var opts = wrap.querySelectorAll('.hsc-multiselect__opt');
    var boxes = wrap.querySelectorAll('.hsc-service-cb');

    function sync() {
        var selected = [];
        boxes.forEach(function (cb) {
            var opt = cb.closest('.hsc-multiselect__opt');
            if (opt) opt.classList.toggle('is-selected', cb.checked);
            if (cb.checked) selected.push(cb);
        });

        hidden.value = selected.map(function (cb) { return cb.value; }).join(', ');
        clearBtn.classList.toggle('is-visible', selected.length > 0);
        chipsBox.innerHTML = '';

        if (selected.length === 0) {
            var ph = document.createElement('span');
            ph.className = 'hsc-multiselect__text is-placeholder';
            ph.textContent = placeholder;
            chipsBox.appendChild(ph);
            return;
        }

        btn.classList.remove('is-invalid');
        var maxVisible = 2;
        selected.slice(0, maxVisible).forEach(function (cb) {
            var chip = document.createElement('span');
            chip.className = 'hsc-chip';

            var lbl = document.createElement('span');
            lbl.className = 'hsc-chip__label';
            lbl.textContent = cb.value;

            var rm = document.createElement('button');
            rm.type = 'button';
            rm.className = 'hsc-chip__remove';
            rm.setAttribute('aria-label', 'Remove ' + cb.value);
            rm.innerHTML = '&times;';
            rm.addEventListener('click', function (e) {
                e.stopPropagation();
                cb.checked = false;
                sync();
            });

            chip.appendChild(lbl);
            chip.appendChild(rm);
            chipsBox.appendChild(chip);
        });

        if (selected.length > maxVisible) {
            var more = document.createElement('span');
            more.className = 'hsc-chip hsc-chip--more';
            more.textContent = '+' + (selected.length - maxVisible) + ' more';
            chipsBox.appendChild(more);
        }
    }

    function setOpen(open) {
        wrap.classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && searchInput) {
            setTimeout(function () { searchInput.focus(); }, 20);
        }
    }

    btn.addEventListener('click', function (e) {
        if (e.target.closest('.hsc-chip__remove') || e.target.closest('.hsc-multiselect__clear')) return;
        e.stopPropagation();
        setOpen(!wrap.classList.contains('is-open'));
    });

    btn.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            setOpen(!wrap.classList.contains('is-open'));
        }
    });

    clearBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        boxes.forEach(function (cb) { cb.checked = false; });
        sync();
    });

    if (searchInput) {
        searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
        searchInput.addEventListener('input', function () {
            var q = (searchInput.value || '').toLowerCase().trim();
            opts.forEach(function (opt) {
                var text = opt.getAttribute('data-label') || '';
                opt.style.display = text.indexOf(q) !== -1 ? 'flex' : 'none';
            });
        });
    }

    boxes.forEach(function (cb) { cb.addEventListener('change', sync); });

    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && wrap.classList.contains('is-open')) setOpen(false);
    });

    if (form) {
        form.addEventListener('submit', function (e) {
            if (!hidden.value.trim()) {
                e.preventDefault();
                e.stopImmediatePropagation();
                btn.classList.add('is-invalid');
                setOpen(true);
            }
        }, true);

        form.addEventListener('enquiry:success', function () {
            boxes.forEach(function (cb) { cb.checked = false; });
            if (searchInput) {
                searchInput.value = '';
                opts.forEach(function (opt) { opt.style.display = 'flex'; });
            }
            sync();
        });
    }
});
</script>
