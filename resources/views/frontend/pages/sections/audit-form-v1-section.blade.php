<style>
#audit-form {
  position: relative;
  overflow: hidden;
  background: radial-gradient(ellipse at 20% 30%, rgba(2, 132, 199, 0.09) 0%, transparent 50%),
    radial-gradient(ellipse at 80% 70%, rgba(7, 79, 174, 0.07) 0%, transparent 50%),
    linear-gradient(180deg, #ffffff 0%, #eaf3fe 20%, #e0edfc 60%, #eaf3fe 90%, #ffffff 100%);
}

#audit-form .form-section-grid {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 48px;
  align-items: center;
}

#audit-form .audit-bullet-list {
  list-style: none;
  padding: 0;
  margin: 0 0 24px 0;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

#audit-form .audit-bullet-list li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  font-size: 0.95rem;
  color: #475569;
  line-height: 1.5;
}

#audit-form .audit-bullet-list li svg {
  color: var(--color-primary);
  flex-shrink: 0;
  margin-top: 2px;
}

#audit-form .audit-img-wrapper {
  width: 100%;
  max-height: 260px;
  margin-top: 24px;
  border-radius: 12px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

#audit-form .audit-img-wrapper img {
  width: 100%;
  height: auto;
  display: block;
  object-fit: contain;
  mix-blend-mode: multiply;
  opacity: 0.85;
  border-radius: 12px;
}

#audit-form .audit-form-box {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 36px 30px;
  box-shadow: 0 12px 35px rgba(11, 36, 71, 0.06);
}

#audit-form .audit-form-label {
  font-size: 0.86rem;
  font-weight: 600;
  color: #0b2447;
  margin-bottom: 6px;
  display: block;
}

#audit-form .audit-form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
}

#audit-form .form-input {
  width: 100%;
  background-color: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  padding: 12px 16px;
  color: var(--text-main);
  font-family: var(--font-body);
  font-size: 0.95rem;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

#audit-form .form-input:focus {
  outline: none;
  border-color: var(--color-accent);
  box-shadow: 0 0 10px rgba(2, 132, 199, 0.15);
}

#audit-form .form-select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-color: #ffffff;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23475569'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 16px center;
  background-size: 16px;
  padding-right: 42px;
  cursor: pointer;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

#audit-form .form-select:focus {
  outline: none;
  border-color: var(--color-accent);
  box-shadow: 0 0 10px rgba(2, 132, 199, 0.15);
}

#audit-form .audit-privacy-note {
  font-size: 0.8rem;
  color: #64748b;
  text-align: center;
  margin-top: 15px;
}

@media (max-width: 992px) {
  #audit-form .form-section-grid {
    grid-template-columns: 1fr;
    gap: 36px;
  }
}

@media (max-width: 576px) {
  #audit-form .audit-form-box {
    padding: 24px 18px;
  }

  #audit-form .audit-form-grid {
    grid-template-columns: 1fr;
    gap: 0;
  }
}

</style>

@php
    $bullets = !empty($content['bullets'])
               ? $content['bullets']
               : [
                   ['text' => '<strong>Over 30% of queries in the UK</strong> trigger AI overviews.'],
                   ['text' => 'The use of ChatGPT in Britain is estimated to <strong>increase by 45% year-on-year</strong> through 2025.'],
                   ['text' => '<strong>41% of B2B buyers</strong> use AI-assisted search to find new suppliers.'],
               ];

    $options = !empty($content['options'])
               ? $content['options']
               : [
                   ['label' => 'Free Site Audit & Strategy Call'],
                   ['label' => 'Starter SEO Plan (£350/mo)'],
                   ['label' => 'Growth SEO Plan (£550/mo)'],
                   ['label' => 'Enterprise Growth Plan (£950/mo)'],
                   ['label' => 'Special Combo Package (£600/mo)'],
               ];

    $imageRaw = $content['image'] ?? '';
    $sideImage = empty($imageRaw)
        ? asset('assets/frontend/images/seo-graph.webp')
        : (\Illuminate\Support\Str::startsWith($imageRaw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
            ? asset(ltrim($imageRaw, '/'))
            : asset('storage/' . ltrim($imageRaw, '/')));

    $submitText = $content['submit_text'] ?? 'Get My Free Audit &amp; Call';
@endphp

<section class="section-clean" id="audit-form" aria-labelledby="audit-title">
    <div class="container-fluid form-section-grid">
        <div class="form-info">
            <div class="badge badge-primary">{!! $content['badge'] ?? 'Let’s connect' !!}</div>
            <h2 class="section-title" id="audit-title">{!! $content['heading'] ?? 'Your AI Search Visibility Starts With a Click' !!}</h2>
            <p class="section-desc">
                {!! $content['description'] ?? 'Why do UK businesses go unseen by Google and AI search? Let\'s discuss the burning concern and find out what gaps you have to fill to boost your presence on Google and AI platforms. One click, and we\'ll map exactly where you\'re losing rankings and how to fix it.' !!}
            </p>
            <ul class="audit-bullet-list">
                @foreach($bullets as $bullet)
                @if(!empty(trim(strip_tags($bullet['text'] ?? ''))))
                <li>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#074fae" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    <span>{!! $bullet['text'] !!}</span>
                </li>
                @endif
                @endforeach
            </ul>
            <div class="img-wrapper audit-img-wrapper">
                <img src="{{ $sideImage }}" alt="{{ strip_tags($content['image_alt'] ?? 'London Digital Search Agency Headquarters Operations') }}" loading="lazy" width="480" height="260" />
            </div>
        </div>
        <div class="form-container-box audit-form-box">
            <h3 class="card-title">{!! $content['form_title'] ?? 'Request Your Free Audit &amp; Strategy Call' !!}</h3>
            <p class="card-desc">{!! $content['form_description'] ?? 'Get a custom growth map directly from a UK digital consultant.' !!}</p>

            @php
                // Form texts from the page builder; empty = the original copy
                $formText = fn ($key, $default) => filled($content[$key] ?? null) ? strip_tags($content[$key]) : $default;
            @endphp
            {{-- Submitted by enquiry-form.js to /enquiry; listed in Admin > Enquiries under the form label --}}
            <form
                action="{{ url('/enquiry') }}"
                method="POST"
                aria-label="Complimentary AI Search Audit and Strategy Form"
                data-enquiry-form="{{ $formText('form_label', 'Audit Form Section') }}"
                data-success-message="{{ $formText('success_message', 'Thank you! We\'ve received your enquiry and will get back to you shortly.') }}"
                data-redirect="{{ config('enquiry.thank_you_url') }}"
            >
                @csrf
                {{-- No free-text field in this form's design — this default message
                     tells the team what the lead asked for. Company (and any other
                     extra field) is saved in the enquiry's extra_data automatically. --}}
                <input type="hidden" name="requirement" value="{{ $formText('form_requirement', 'Requested a free SEO audit & strategy call.') }}" />

                <div class="form-group mb-3">
                    <label for="audit-full-name" class="audit-form-label">Full Name</label>
                    <input type="text" id="audit-full-name" name="name" class="form-input" placeholder="{{ $formText('name_placeholder', 'e.g. Oliver Taylor') }}" autocomplete="name" aria-required="true" required />
                </div>
                <div class="form-row audit-form-grid">
                    <div class="form-group mb-3">
                        <label for="audit-phone" class="audit-form-label">UK Phone Number</label>
                        <input type="tel" id="audit-phone" name="mobile" class="form-input" placeholder="{{ $formText('mobile_placeholder', 'e.g. +44 7123 456789') }}" autocomplete="tel" aria-required="true" required />
                    </div>
                    <div class="form-group mb-3">
                        <label for="audit-email" class="audit-form-label">Business Email</label>
                        <input type="email" id="audit-email" name="email" class="form-input" placeholder="{{ $formText('email_placeholder', 'e.g. name@company.co.uk') }}" autocomplete="email" aria-required="true" required />
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label for="audit-company" class="audit-form-label">Company / Org</label>
                    <input type="text" id="audit-company" name="company" class="form-input" placeholder="{{ $formText('company_placeholder', 'e.g. Acme Enterprises Ltd') }}" autocomplete="organization" aria-required="true" required />
                </div>
                <div class="form-group mb-3">
                    <label for="growth-plan" class="audit-form-label">Select Your Package or Interest</label>
                    <select id="growth-plan" name="service" class="form-input form-select" aria-label="Select Package or Service Interest">
                        @foreach($options as $option)
                        @if(!empty(trim(strip_tags($option['label'] ?? ''))))
                        <option value="{{ strip_tags($option['label']) }}">{{ strip_tags($option['label']) }}</option>
                        @endif
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100" aria-label="{{ strip_tags(html_entity_decode($submitText)) }}">{!! $submitText !!}</button>
                <p class="form-privacy-note text-center mt-3 mb-0 audit-privacy-note">{!! $content['privacy_note'] ?? '⚡ Average response time: under 2 hours. 100% confidential.' !!}</p>
            </form>
        </div>
    </div>
</section>
