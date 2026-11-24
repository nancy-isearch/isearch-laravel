{{-- Job detail (v1): blue banner with job title + meta, detail cards (overview, responsibilities, requirements, skills, why join), apply form with resume upload, sticky job summary and HR contact box. Converted from isearch-components others/job-detail-v1.html; content comes from the page builder ($content), falling back to config/careers_page.php. The form posts to /enquiry (enquiry-form.js) and lands in Admin > Enquiries as a "Job Application" with the resume attached. --}}
<style>
      .isjd-section {
        background: var(--bg-secondary, #f8fafc);
        color: var(--text-dark, #0f172a);
      }

      /* Banner Header */
      .isjd-section .isjd-banner {
        background: linear-gradient(135deg, var(--color-primary, #074fae) 0%, #053c85 100%);
        color: #ffffff;
        padding: 56px 0 110px;
        position: relative;
        overflow: hidden;
      }

      .isjd-section .isjd-banner::after {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
        right: -80px;
        top: -100px;
        pointer-events: none;
      }

      .isjd-section .isjd-job-title {
        font-family: var(--font-headings);
        font-size: clamp(1.85rem, 3.5vw, 2.5rem);
        font-weight: 600;
        letter-spacing: -0.03em;
        margin-bottom: 18px;
        color: #ffffff;
        line-height: 1.2;
      }

      .isjd-section .isjd-meta-list {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 28px;
        padding: 0;
        margin: 0 0 26px;
        list-style: none;
      }

      .isjd-section .isjd-meta-list li {
        font-size: 0.9375rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.92);
        font-weight: 400;
      }

      .isjd-section .isjd-meta-list .icon-svg {
        color: var(--color-accent-light, #bae6fd);
        flex-shrink: 0;
      }

      .isjd-section .isjd-btn-white {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: var(--color-primary, #074fae);
        font-weight: 600;
        border-radius: var(--radius-full, 9999px);
        padding: 10px 24px;
        border: none;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
        transition: transform 0.25s ease, background-color 0.25s ease, color 0.25s ease;
        text-decoration: none;
        touch-action: manipulation;
      }

      .isjd-section .isjd-btn-white:hover {
        background: #f0f7ff;
        color: #053c85;
        transform: translateY(-2px);
      }

      /* Main Content Grid */
      .isjd-section .isjd-main {
        margin-top: -65px;
        position: relative;
        z-index: 2;
        padding-bottom: 70px;
      }

      .isjd-section .isjd-card {
        background: #ffffff;
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: var(--radius-lg, 14px);
        padding: 32px;
        box-shadow: 0 4px 20px rgba(7, 79, 174, 0.05);
        transition: border-color 0.25s ease;
      }

      .isjd-section .isjd-card:not(:last-of-type) {
        margin-bottom: 24px;
      }

      .isjd-section .isjd-card-title {
        font-family: var(--font-headings);
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--color-primary, #074fae);
        margin-bottom: 18px;
        padding-left: 14px;
        border-left: 4px solid var(--color-primary, #074fae);
        line-height: 1.25;
        letter-spacing: -0.01em;
      }

      .isjd-section .isjd-text {
        color: var(--text-body, #334155);
        font-size: 0.95rem;
        line-height: 1.65;
        margin-bottom: 0;
      }

      /* Checklist */
      .isjd-section .isjd-check-list {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .isjd-section .isjd-check-list li {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin-bottom: 12px;
        color: var(--text-body, #334155);
        font-size: 0.9375rem;
        line-height: 1.55;
      }

      .isjd-section .isjd-check-list li:last-child {
        margin-bottom: 0;
      }

      .isjd-section .isjd-check-list .icon-svg {
        color: var(--color-primary, #074fae);
        margin-top: 3px;
        flex-shrink: 0;
      }

      /* Skills */
      .isjd-section .isjd-skill-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
      }

      .isjd-section .isjd-skill-tag {
        background: rgba(7, 79, 174, 0.07);
        color: var(--color-primary, #074fae);
        font-size: 0.84rem;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: var(--radius-full, 9999px);
        border: 1px solid rgba(7, 79, 174, 0.12);
        transition: background-color 0.2s ease, transform 0.2s ease;
      }

      .isjd-section .isjd-skill-tag:hover {
        background: rgba(7, 79, 174, 0.14);
        transform: translateY(-1px);
      }

      /* Sidebar Sticky Summary */
      .isjd-section .isjd-sticky {
        position: sticky;
        top: var(--header-height, 90px);
      }

      .isjd-section .isjd-overview-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px dashed var(--border-color, #e2e8f0);
      }

      .isjd-section .isjd-overview-item:last-of-type {
        border-bottom: none;
      }

      .isjd-section .isjd-overview-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: var(--radius-md, 10px);
        background: rgba(7, 79, 174, 0.08);
        color: var(--color-primary, #074fae);
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .isjd-section .isjd-overview-label {
        font-size: 0.775rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-muted, #64748b);
        margin: 0 0 2px;
        font-weight: 600;
      }

      .isjd-section .isjd-overview-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-dark, #0f172a);
        margin: 0;
      }

      /* Sidebar HR Contact Box */
      .isjd-section .isjd-contact-box {
        background: linear-gradient(135deg, var(--color-primary, #074fae) 0%, #053c85 100%);
        color: #ffffff;
        border: none;
        border-radius: var(--radius-lg, 14px);
        padding: 28px;
      }

      .isjd-section .isjd-contact-box h3 {
        font-family: var(--font-headings);
        font-size: 1.15rem;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 8px;
      }

      .isjd-section .isjd-contact-box p {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 18px;
        line-height: 1.5;
      }

      .isjd-section .isjd-contact-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #ffffff;
        text-decoration: none;
        font-size: 0.9rem;
        margin-bottom: 10px;
        transition: color 0.2s ease, transform 0.2s ease;
      }

      .isjd-section .isjd-contact-link:hover {
        color: var(--color-accent-light, #bae6fd);
        transform: translateX(3px);
      }

      /* Apply Form */
      .isjd-section .isjd-form-card {
        border-top: 4px solid var(--color-primary, #074fae);
        scroll-margin-top: var(--header-height, 90px);
      }

      .isjd-section .isjd-form-label {
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--text-dark, #0f172a);
      }

      .isjd-section .isjd-form-label span {
        color: var(--color-danger, #ef4444);
      }

      .isjd-section .isjd-input {
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: var(--radius-sm, 8px);
        padding: 10px 14px;
        font-size: 0.9rem;
        color: var(--text-main, #0b2447);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
      }

      .isjd-section .isjd-input:focus {
        border-color: var(--color-primary, #074fae);
        box-shadow: 0 0 0 3px rgba(7, 79, 174, 0.12);
        outline: none;
      }

      .isjd-section .isjd-input::placeholder {
        color: #94a3b8;
      }

      /* Resume upload (click or drag & drop) */
      .isjd-section .isjd-upload {
        border: 2px dashed #cbd5e1;
        border-radius: var(--radius-md, 10px);
        padding: 24px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.25s ease, background-color 0.25s ease;
        background: #fafcff;
      }

      .isjd-section .isjd-upload:hover,
      .isjd-section .isjd-upload.isjd-upload-active {
        border-color: var(--color-primary, #074fae);
        background: rgba(7, 79, 174, 0.05);
      }

      .isjd-section .isjd-upload .icon-svg {
        color: var(--color-primary, #074fae);
        margin-bottom: 6px;
      }

      .isjd-section .isjd-upload-text {
        font-size: 0.84rem;
        color: var(--text-muted, #64748b);
        margin: 4px 0 0;
      }

      .isjd-section .isjd-upload-name {
        font-size: 0.875rem;
        color: var(--color-primary, #074fae);
        font-weight: 600;
        margin-top: 8px;
        word-break: break-all;
      }

      .isjd-section .isjd-check-input:checked {
        background-color: var(--color-primary, #074fae);
        border-color: var(--color-primary, #074fae);
      }

      .isjd-section .isjd-success {
        display: none;
        align-items: center;
        gap: 12px;
        background: #ecfdf5;
        color: var(--color-emerald, #059669);
        border: 1px solid #a7f3d0;
        border-radius: var(--radius-md, 10px);
        padding: 14px 18px;
        font-size: 0.9rem;
        font-weight: 600;
      }

      /* enquiry-form.js status line: the green box above replaces its success text */
      .isjd-section .enquiry-form-status.is-success,
      .isjd-section .enquiry-form-status.is-pending {
        display: none;
      }

      .isjd-section .enquiry-form-status.is-error {
        color: var(--color-danger, #ef4444);
        font-size: 0.875rem;
        margin: 12px 0 0;
      }

      @media (max-width: 991px) {
        .isjd-section .isjd-sticky {
          position: static;
          margin-top: 24px;
        }
      }

      @media (max-width: 767px) {
        .isjd-section .isjd-banner {
          padding: 42px 0 85px;
        }

        .isjd-section .isjd-main {
          margin-top: -50px;
          padding-bottom: 50px;
        }

        .isjd-section .isjd-card {
          padding: 22px 18px;
        }
      }
</style>

@php
    $content = $content ?? [];
    $defaults = config('careers_page.job-detail-v1-section');
    $get = fn ($key) => filled($content[$key] ?? null) ? $content[$key] : $defaults[$key];
    $text = fn ($key) => trim(html_entity_decode(strip_tags((string) $get($key)), ENT_QUOTES | ENT_HTML5));
    $lines = fn ($key) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $get($key))), fn ($l) => $l !== ''));
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'isjd-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    $jobTitle = $get('job_title');
    $phone = $text('contact_phone');
    $email = $text('contact_email');

    $metaItems = array_filter([
        ['icon' => 'briefcase-02-stroke-rounded', 'value' => $get('experience'), 'prop' => 'experienceRequirements'],
        ['icon' => 'location-01-stroke-rounded', 'value' => $get('location'), 'prop' => 'address'],
        ['icon' => 'clock-01-stroke-rounded', 'value' => $get('job_type'), 'prop' => 'employmentType'],
        ['icon' => 'user-multiple-02-stroke-rounded', 'value' => $get('openings'), 'prop' => 'totalJobOpenings'],
    ], fn ($item) => filled(strip_tags((string) $item['value'])));

    $checkCards = array_filter([
        ['title' => 'Roles &amp; Responsibilities', 'items' => $lines('responsibilities'), 'prop' => 'responsibilities'],
        ['title' => 'Requirements', 'items' => $lines('requirements'), 'prop' => 'qualifications'],
    ], fn ($card) => $card['items']);

    $summary = array_filter([
        ['icon' => 'user-stroke-rounded', 'label' => 'Designation', 'value' => $get('designation')],
        ['icon' => 'briefcase-02-stroke-rounded', 'label' => 'Experience', 'value' => $get('summary_experience')],
        ['icon' => 'clock-01-stroke-rounded', 'label' => 'Job Type', 'value' => $get('summary_job_type')],
        ['icon' => 'currency-rupee-stroke-rounded', 'label' => 'Salary', 'value' => $get('salary')],
        ['icon' => 'graduation-cap-stroke-rounded', 'label' => 'Qualification', 'value' => $get('qualification')],
        ['icon' => 'location-01-stroke-rounded', 'label' => 'Location', 'value' => $get('location')],
    ], fn ($item) => filled(strip_tags((string) $item['value'])));
@endphp

<section class="isjd-section p-0" id="{{ strip_tags($content['section_id'] ?? '') ?: 'job-detail-section' }}" itemscope itemtype="https://schema.org/JobPosting">
    <meta itemprop="hiringOrganization" content="iSearch Solution Pvt. Ltd." />

    {{-- 1. Top Banner --}}
    <div class="isjd-banner">
        <div class="container-fluid">
            @if(filled(strip_tags($get('badge'))))
            <span class="badge badge-white mb-3" itemprop="occupationalCategory">{!! $get('badge') !!}</span>
            @endif
            <h1 class="isjd-job-title" itemprop="title">{!! $jobTitle !!}</h1>
            @if($metaItems)
            <ul class="isjd-meta-list">
                @foreach($metaItems as $item)
                    @if($item['prop'] === 'address')
                    <li itemprop="jobLocation" itemscope itemtype="https://schema.org/Place">
                    @else
                    <li>
                    @endif
                        <svg class="icon-svg" width="18" height="18" aria-hidden="true"><use href="{{ $iconSprite }}#{{ $item['icon'] }}"></use></svg>
                        <span itemprop="{{ $item['prop'] }}">{!! $item['value'] !!}</span>
                    </li>
                @endforeach
            </ul>
            @endif
            <a href="#{{ $uid }}-apply" class="btn isjd-btn-white">
                <span>Apply Now</span>
                <svg class="icon-svg" width="16" height="16" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
            </a>
        </div>
    </div>

    {{-- 2. Main 2-Column Grid --}}
    <div class="isjd-main">
        <div class="container-fluid">
            <div class="row g-4">
                {{-- Left: details & form --}}
                <div class="col-lg-8">
                    @if(filled(strip_tags($get('overview'))))
                    <div class="isjd-card">
                        <h2 class="isjd-card-title">Job Overview</h2>
                        <p class="isjd-text" itemprop="description">{!! $get('overview') !!}</p>
                    </div>
                    @endif

                    @foreach($checkCards as $card)
                    <div class="isjd-card">
                        <h2 class="isjd-card-title">{!! $card['title'] !!}</h2>
                        <ul class="isjd-check-list" itemprop="{{ $card['prop'] }}">
                            @foreach($card['items'] as $item)
                            <li>
                                <svg class="icon-svg" width="18" height="18" aria-hidden="true"><use href="{{ $iconSprite }}#check-round-stroke-rounded"></use></svg>
                                <span>{!! $item !!}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach

                    @if($skills = $lines('skills'))
                    <div class="isjd-card">
                        <h2 class="isjd-card-title">Key Skills</h2>
                        <div class="isjd-skill-wrap" itemprop="skills">
                            @foreach($skills as $skill)
                            <span class="isjd-skill-tag">{!! $skill !!}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($whyJoin = $lines('why_join'))
                    <div class="isjd-card">
                        <h2 class="isjd-card-title">Why Join iSearch Solution?</h2>
                        <ul class="isjd-check-list">
                            @foreach($whyJoin as $item)
                            <li>
                                <svg class="icon-svg" width="18" height="18" aria-hidden="true"><use href="{{ $iconSprite }}#check-round-stroke-rounded"></use></svg>
                                <span>{!! $item !!}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Job Application Form --}}
                    <div class="isjd-card isjd-form-card" id="{{ $uid }}-apply">
                        <h2 class="isjd-card-title">{!! $get('form_title') !!}</h2>
                        <p class="isjd-text mb-4">{!! $get('form_description') !!}</p>

                        <form
                            id="{{ $uid }}-form"
                            action="{{ url('/enquiry') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            novalidate
                            data-enquiry-form="Job Application - {{ $text('job_title') }}"
                            data-success-message="{{ $text('success_message') }}"
                        >
                            @csrf
                            {{-- Marks the lead as a job application (Admin > Enquiries "Service" column; not sent to the sales CRM) --}}
                            <input type="hidden" name="service" value="{{ \App\Services\EnquiryService::JOB_APPLICATION }}" />
                            <input type="hidden" name="position" value="{{ $text('job_title') }}" />

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="isjd-form-label" for="{{ $uid }}-name">Full Name <span>*</span></label>
                                    <input type="text" class="form-control isjd-input" id="{{ $uid }}-name" name="name" placeholder="Enter your full name" autocomplete="name" minlength="2" maxlength="100" required />
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="isjd-form-label" for="{{ $uid }}-email">Email Address <span>*</span></label>
                                    <input type="email" class="form-control isjd-input" id="{{ $uid }}-email" name="email" placeholder="you@example.com" autocomplete="email" required />
                                    <div class="invalid-feedback">Please enter a valid email.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="isjd-form-label" for="{{ $uid }}-phone">Phone Number <span>*</span></label>
                                    <input type="tel" class="form-control isjd-input" id="{{ $uid }}-phone" name="mobile" placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" autocomplete="tel" data-digits-only required />
                                    <div class="invalid-feedback">Please enter a valid 10-digit number.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="isjd-form-label" for="{{ $uid }}-exp">Total Experience <span>*</span></label>
                                    <select class="form-select isjd-input" id="{{ $uid }}-exp" name="experience" required>
                                        <option value="">Select experience</option>
                                        @foreach($lines('experience_options') as $option)
                                        <option>{{ strip_tags($option) }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select your experience.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="isjd-form-label" for="{{ $uid }}-ctc">Current CTC (LPA)</label>
                                    <input type="text" class="form-control isjd-input" id="{{ $uid }}-ctc" name="current_ctc" placeholder="e.g. 3.5" maxlength="20" />
                                </div>
                                <div class="col-md-6">
                                    <label class="isjd-form-label" for="{{ $uid }}-notice">Notice Period <span>*</span></label>
                                    <select class="form-select isjd-input" id="{{ $uid }}-notice" name="notice_period" required>
                                        <option value="">Select notice period</option>
                                        @foreach($lines('notice_options') as $option)
                                        <option>{{ strip_tags($option) }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select notice period.</div>
                                </div>
                                <div class="col-12">
                                    <label class="isjd-form-label" for="{{ $uid }}-portfolio">LinkedIn / Portfolio URL</label>
                                    <input type="url" class="form-control isjd-input" id="{{ $uid }}-portfolio" name="url" placeholder="https://linkedin.com/in/..." maxlength="255" />
                                    <div class="invalid-feedback">Please enter a valid URL.</div>
                                </div>
                                <div class="col-12">
                                    <label class="isjd-form-label" for="{{ $uid }}-resume">Upload Resume <span>*</span></label>
                                    <label class="isjd-upload d-block" for="{{ $uid }}-resume" data-upload-box>
                                        <svg class="icon-svg" width="30" height="30" aria-hidden="true"><use href="{{ $iconSprite }}#upload-cloud-02-stroke-rounded"></use></svg>
                                        <p class="isjd-upload-text">Click or drag resume here (PDF, DOC, DOCX &ndash; max 2MB)</p>
                                        <div class="isjd-upload-name" data-upload-name></div>
                                    </label>
                                    <input type="file" class="d-none" id="{{ $uid }}-resume" name="resume" accept=".pdf,.doc,.docx" />
                                    <div class="text-danger small mt-1 d-none" data-upload-error>Please upload your resume.</div>
                                </div>
                                <div class="col-12">
                                    <label class="isjd-form-label" for="{{ $uid }}-message">Cover Letter / Message</label>
                                    <textarea class="form-control isjd-input" id="{{ $uid }}-message" name="requirement" rows="4" maxlength="2000" placeholder="Tell us briefly about your experience, key achievements, or tools you excel at..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input isjd-check-input" type="checkbox" id="{{ $uid }}-agree" name="confirmed_details" value="Yes" required />
                                        <label class="form-check-label small" for="{{ $uid }}-agree">I confirm that the information provided is correct and genuine.</label>
                                        <div class="invalid-feedback">Please confirm before submitting.</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <span>Submit Application</span>
                                        <svg class="icon-svg" width="16" height="16" aria-hidden="true"><use href="{{ $iconSprite }}#sent-01-stroke-rounded"></use></svg>
                                    </button>
                                </div>
                                <div class="col-12">
                                    <div class="isjd-success" data-success-box role="status">
                                        <svg class="icon-svg" width="20" height="20" aria-hidden="true"><use href="{{ $iconSprite }}#checkmark-circle-02-stroke-rounded"></use></svg>
                                        <span>{!! $get('success_message') !!}</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Right: sticky job summary & HR contact --}}
                <div class="col-lg-4">
                    <div class="isjd-sticky">
                        @if($summary)
                        <div class="isjd-card">
                            <h2 class="isjd-card-title">Job Summary</h2>
                            @foreach($summary as $item)
                            <div class="isjd-overview-item">
                                <div class="isjd-overview-icon">
                                    <svg class="icon-svg" width="20" height="20" aria-hidden="true"><use href="{{ $iconSprite }}#{{ $item['icon'] }}"></use></svg>
                                </div>
                                <div>
                                    <p class="isjd-overview-label">{{ $item['label'] }}</p>
                                    <p class="isjd-overview-value">{!! $item['value'] !!}</p>
                                </div>
                            </div>
                            @endforeach

                            <a href="#{{ $uid }}-apply" class="btn btn-primary w-100 mt-4">
                                <span>Apply Now</span>
                                <svg class="icon-svg" width="16" height="16" aria-hidden="true"><use href="{{ $iconSprite }}#arrow-right-01-stroke-rounded"></use></svg>
                            </a>
                        </div>
                        @endif

                        @if($email !== '' || $phone !== '')
                        <div class="isjd-card isjd-contact-box mt-4">
                            <h3>{!! $get('contact_title') !!}</h3>
                            <p>{!! $get('contact_text') !!}</p>
                            @if($email !== '')
                            <a class="isjd-contact-link" href="mailto:{{ $email }}">
                                <svg class="icon-svg" width="18" height="18" aria-hidden="true"><use href="{{ $iconSprite }}#mail-envelope-stroke-rounded"></use></svg>
                                <span>{{ $email }}</span>
                            </a>
                            <br />
                            @endif
                            @if($phone !== '')
                            <a class="isjd-contact-link mb-0" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">
                                <svg class="icon-svg" width="18" height="18" aria-hidden="true"><use href="{{ $iconSprite }}#call-phone-stroke-rounded"></use></svg>
                                <span>{{ $phone }}</span>
                            </a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Form UI: resume pick / drag & drop, client-side checks. Registered before enquiry-form.js (deferred),
     so an invalid form is stopped here and never sent; a valid one is posted by enquiry-form.js. --}}
<script>
    (function () {
        var form = document.getElementById(@json($uid . '-form'));
        if (!form) return;

        var fileInput = form.querySelector('input[name="resume"]');
        var uploadBox = form.querySelector('[data-upload-box]');
        var fileName = form.querySelector('[data-upload-name]');
        var fileError = form.querySelector('[data-upload-error]');
        var successBox = form.querySelector('[data-success-box]');
        var allowed = ['pdf', 'doc', 'docx'];

        function validateFile() {
            var file = fileInput.files[0];
            var msg = '';
            if (!file) {
                msg = 'Please upload your resume.';
            } else if (allowed.indexOf(file.name.split('.').pop().toLowerCase()) === -1) {
                msg = 'Only PDF, DOC or DOCX files are allowed.';
            } else if (file.size > 2 * 1024 * 1024) {
                msg = 'File size must be less than 2MB.';
            }

            fileError.textContent = msg;
            fileError.classList.toggle('d-none', msg === '');
            return msg === '';
        }

        function showFile() {
            var file = fileInput.files[0];
            fileName.textContent = file ? file.name : '';
            uploadBox.classList.toggle('isjd-upload-active', !!file);
        }

        fileInput.addEventListener('change', function () {
            showFile();
            validateFile();
        });

        ['dragenter', 'dragover'].forEach(function (name) {
            uploadBox.addEventListener(name, function (e) {
                e.preventDefault();
                uploadBox.classList.add('isjd-upload-active');
            });
        });

        uploadBox.addEventListener('dragleave', function (e) {
            e.preventDefault();
            if (!fileInput.files[0]) uploadBox.classList.remove('isjd-upload-active');
        });

        uploadBox.addEventListener('drop', function (e) {
            e.preventDefault();
            if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                showFile();
                validateFile();
            }
        });

        // Phone: digits only
        form.querySelectorAll('[data-digits-only]').forEach(function (input) {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '');
            });
        });

        form.addEventListener('submit', function (e) {
            var formValid = form.checkValidity();
            var fileValid = validateFile();
            form.classList.add('was-validated');
            if (successBox) successBox.style.display = 'none';

            if (!formValid || !fileValid) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        });

        // Saved by /enquiry (see enquiry-form.js)
        form.addEventListener('enquiry:success', function () {
            form.classList.remove('was-validated');
            showFile();
            if (successBox) {
                successBox.style.display = 'flex';
                setTimeout(function () { successBox.style.display = 'none'; }, 8000);
            }
        });
    })();
</script>
