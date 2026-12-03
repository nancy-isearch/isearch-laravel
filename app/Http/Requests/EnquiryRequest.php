<?php

namespace App\Http\Requests;

use App\Services\EnquiryService;
use Illuminate\Foundation\Http\FormRequest;

class EnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalise input the same way for every form so the frontend can stay
     * lenient: "example.com" becomes "https://example.com" and phone numbers
     * lose their spaces/dashes/brackets before validation.
     */
    protected function prepareForValidation(): void
    {
        $url = trim((string) $this->input('url', ''));
        if ($url !== '' && !preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        $service = $this->input('service');
        if (is_array($service)) {
            $service = implode(', ', array_values(array_filter(array_map(fn ($v) => trim((string) $v), $service))));
        }

        $this->merge([
            'mobile'  => preg_replace('/[\s\-\(\)\.]/', '', (string) $this->input('mobile', '')),
            'url'     => $url !== '' ? $url : null,
            'service' => is_string($service) && trim($service) !== '' ? trim($service) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|min:2|max:100',
            'mobile'      => ['required', 'string', 'regex:/^\+?\d{7,15}$/'],
            'dial_code'   => 'nullable|string|max:10',
            'email'       => 'required|email|max:255',
            'url'         => 'nullable|url|max:255',
            // Optional: not every form has a service dropdown or a message
            // box. EnquiryService fills a default service when blank.
            'service'     => 'nullable|string|max:1000',
            'requirement' => 'nullable|string|max:2000',

            // Generic tracking: which form/section and which page a lead
            // came from. Sent automatically by the frontend handlers.
            'source_form' => 'nullable|string|max:255',
            'source_url'  => 'nullable|string|max:512',

            // Careers apply form: resume is required there, optional elsewhere
            'resume'      => ['required_if:service,' . EnquiryService::JOB_APPLICATION, 'nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],

            // Any other field a form sends is kept in extra_data by
            // EnquiryService; only plain scalar values are accepted there.

            // 'g-recaptcha-response' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'mobile.required' => 'Mobile number is required.',
            'mobile.regex' => 'Please enter a valid phone number.',
            'email.required' => 'Email is required.',
            'url.url' => 'Please enter a valid website URL.',
            'resume.required_if' => 'Please upload your resume.',
            'resume.mimes' => 'Only PDF, DOC or DOCX files are allowed.',
            'resume.max' => 'File size must be less than 2MB.',
            // 'g-recaptcha-response.required' => 'Captcha verification required.'
        ];
    }
}
