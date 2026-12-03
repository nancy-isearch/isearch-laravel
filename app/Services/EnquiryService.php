<?php

namespace App\Services;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class EnquiryService
{
    /**
     * Fields with their own column, plus framework/anti-spam fields that are
     * never worth storing. Everything else a form posts goes to extra_data.
     */
    private const IGNORED_FIELDS = [
        'name', 'mobile', 'dial_code', 'email', 'url', 'service', 'requirement',
        'source_form', 'source_url',
        '_token', '_method', 'submit', 'g-recaptcha-response', 'form_time',
        'form_token', 'website_url', // static site form: anti-spam fields
        'captchacode', 'submit_btn', 'csubmit', 'submit_x', 'submit_y', 'submit_btn_x', 'submit_btn_y', // old forms: captcha / image buttons
        'resume', // stored as a file, see create()
    ];

    private const MAX_EXTRA_FIELDS = 30;

    private const MAX_EXTRA_LENGTH = 1000;

    /** "service" of the career forms: these are job applicants, not sales leads */
    public const JOB_APPLICATION = 'Job Application';

    /** Uploaded resumes, on the private "local" disk (only admins can download them) */
    public const RESUME_DIR = 'resumes';

    private const SERVICE_LABELS = [
        'seo' => 'Search Engine Optimization (SEO)',
        'social-media' => 'Social Media',
        'performance-marketing' => 'Paid Ads / Performance Marketing',
        'orm' => 'Online Reputation Management (ORM)',
        'web-design' => 'Web Design',
        'web-application' => 'Web Application',
        'mobile-app-development' => 'Mobile App Development',
        'web-analytics' => 'Web Analytics',
        'devops-services' => 'DevOps Services',
        'software-solutions' => 'Software Solutions',
        'website-development' => 'Website Development',
        'other' => 'Other Service',
        'other-service' => 'Other Service',
    ];

    public function create(array $data)
    {
        $extra = $this->extraFields();
        if ($resume = request()->file('resume')) {
            $extra[Enquiry::RESUME_KEY] = $resume->storeAs(
                self::RESUME_DIR.'/'.now()->format('Y/m'),
                Str::random(32).'.'.strtolower($resume->getClientOriginalExtension()),
                'local'
            );
        }

        return Enquiry::create([
            'name' => $data['name'],
            'mobile' => $data['mobile'],
            'dial_code' => $data['dial_code'] ?? null,
            'email' => $data['email'],
            'url' => $data['url'] ?? null,
            'service' => $this->normalizeService($data['service'] ?? null),
            'requirement' => $data['requirement'] ?? null,
            'extra_data' => $extra ?: null,
            // Captured server-side for every submission regardless of what
            // the form sends, so this can never be spoofed or missed.
            'ip_address' => request()->ip(),
            'user_agent' => Str::limit((string) request()->userAgent(), 250, ''),
            // Which form/section and which page the lead came from. Falls
            // back to the HTTP Referer header when a form didn't explicitly
            // send it, so this is populated even for older/third-party forms.
            'source_form' => $data['source_form'] ?? null,
            'source_url' => $data['source_url'] ?? request()->headers->get('referer'),
        ]);
    }

    private function normalizeService(?string $raw): string
    {
        $value = trim((string) $raw);
        if ($value === '') {
            return 'General Enquiry';
        }

        $parts = array_filter(array_map('trim', explode(',', $value)));
        $mapped = array_map(function (string $item): string {
            $lower = Str::lower($item);
            if (isset(self::SERVICE_LABELS[$lower])) {
                return self::SERVICE_LABELS[$lower];
            }
            // Convert any unknown lowercase slug (e.g. "custom-app") to Title Case
            if ($item === $lower && str_contains($item, '-')) {
                return Str::headline($item);
            }

            return $item;
        }, $parts);

        return $mapped ? implode(', ', $mapped) : 'General Enquiry';
    }

    /**
     * Why the current request looks like a bot / spam, or null when it looks
     * fine. Shared by every enquiry endpoint (dynamic and static forms).
     */
    public function spamReason(): ?string
    {
        $request = request();

        // Hidden field real visitors never fill
        if (filled($request->input('website_url'))) {
            return 'honeypot filled';
        }

        $formTime = $request->input('form_time');
        if (is_numeric($formTime) && now()->timestamp - (int) $formTime < config('enquiry.min_seconds')) {
            return 'submitted too fast';
        }

        $email = Str::lower(trim((string) $request->input('email')));
        $local = Str::before($email, '@');
        $domain = Str::after($email, '@');
        if (in_array($domain, config('enquiry.blocked_email_domains'), true)) {
            return "disposable email domain {$domain}";
        }
        // Bots vary one Gmail inbox with dots: "x.u.kow.oh.5.0.0@gmail.com"
        if (in_array($domain, ['gmail.com', 'googlemail.com'], true) && substr_count($local, '.') >= 3) {
            return 'dotted gmail address';
        }

        // A real name never holds a link or markup. Bots put their whole message
        // in it: "* * * test message 1: https://myxa.cc/ * * * hs=918924b9e76e..."
        $name = (string) ($request->input('name') ?? $request->input('Name') ?? '');
        if (preg_match('#https?://|www\.|<[a-z/!]|\*\s*\*|\bhs=[0-9a-f]{8,}#i', $name)) {
            return 'link or markup in name';
        }

        // A message may mention a plain URL (the client's own site), but HTML/BBCode links are spam
        $message = (string) ($request->input('requirement') ?? $request->input('message') ?? '');
        if (preg_match('#<a\s|\[url[=\]]|\bhs=[0-9a-f]{8,}#i', $message)) {
            return 'link markup in message';
        }

        $text = implode(' ', array_map('strval', $request->only('name', 'email', 'requirement', 'url')));
        foreach (config('enquiry.spam_keywords') as $keyword) {
            if (preg_match('/(?<![A-Za-z0-9])'.preg_quote($keyword, '/').'(?![A-Za-z0-9])/i', $text)) {
                return "spam keyword \"{$keyword}\"";
            }
        }

        // Random strings like "SvDtoJbAoMxAwATJnQS": a long word that keeps
        // flipping between lower and upper case ("iSearchSolution" flips twice)
        $words = implode(' ', array_map('strval', $request->only('name', 'requirement')));
        foreach (preg_split('/[^A-Za-z]+/', $words) as $word) {
            if (strlen($word) >= 8 && preg_match_all('/[a-z][A-Z]/', $word) >= 3) {
                return "random text \"{$word}\"";
            }
        }

        return null;
    }

    /**
     * Email the new enquiry to the team, then push it to the CRM (the same
     * lead-request call the old .aspx site made). Failures are only logged:
     * the lead is already saved in Admin > Enquiries, so the visitor never
     * sees an error because of them.
     */
    public function notify(Enquiry $enquiry): void
    {
        $this->sendMail($enquiry);

        // Job applicants are not sales leads
        if ($enquiry->service !== self::JOB_APPLICATION) {
            $this->sendToCrm($enquiry);
        }
    }

    private function sendMail(Enquiry $enquiry): void
    {
        $to = ($enquiry->service === self::JOB_APPLICATION ? config('enquiry.mail.careers_to') : null)
            ?: config('enquiry.mail.to');
        if (! $to) {
            return;
        }

        try {
            Mail::to($to)
                ->cc(config('enquiry.mail.cc'))
                ->bcc(config('enquiry.mail.bcc'))
                ->send(new EnquiryReceived($enquiry));

            Log::info('Enquiry mailed', ['id' => $enquiry->id, 'to' => $to]);
        } catch (Throwable $e) {
            Log::error('Enquiry mail failed: '.$e->getMessage(), ['id' => $enquiry->id]);
        }
    }

    private function sendToCrm(Enquiry $enquiry): void
    {
        $token = config('enquiry.crm.token');
        if (! $token) {
            return;
        }

        try {
            Http::timeout(10)
                ->withHeaders(['X-Public-Token' => $token])
                ->post(config('enquiry.crm.url'), [
                    'name' => $enquiry->name,
                    'phone' => $enquiry->mobile,
                    'email' => $enquiry->email,
                    'company' => 'Individual',
                    'website' => $enquiry->url,
                    'source_id' => 'Website',
                    'status' => 'New',
                    'priority' => 'Warm',
                    'notes' => $enquiry->requirement,
                    'pipeline_stage' => 'New',
                ])
                ->throw();

            Log::info('Enquiry pushed to CRM', ['id' => $enquiry->id]);
        } catch (Throwable $e) {
            Log::error('Enquiry CRM push failed: '.$e->getMessage(), ['id' => $enquiry->id]);
        }
    }

    /**
     * Any extra field a form sends (company, budget, ...) keyed by its input
     * name. Only non-empty scalar values are kept, capped in count and length.
     */
    private function extraFields(): array
    {
        $extra = [];

        foreach (request()->except(self::IGNORED_FIELDS) as $key => $value) {
            if (count($extra) >= self::MAX_EXTRA_FIELDS) {
                break;
            }
            // Checkbox groups / multi-selects (name="services[]") arrive as arrays: keep every value
            if (is_array($value)) {
                $value = implode(', ', array_filter(array_map(
                    fn ($v) => is_scalar($v) ? trim((string) $v) : '',
                    Arr::flatten($value)
                ), fn ($v) => $v !== ''));
            }
            if (! is_scalar($value) || trim((string) $value) === '') {
                continue;
            }
            $key = Str::limit(preg_replace('/[^A-Za-z0-9_\-]/', '', (string) $key), 64, '');
            if ($key === '') {
                continue;
            }
            $extra[$key] = Str::limit(trim((string) $value), self::MAX_EXTRA_LENGTH);
        }

        return $extra;
    }
}
