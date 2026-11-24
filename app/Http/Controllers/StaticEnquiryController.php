<?php

namespace App\Http\Controllers;

use App\Services\EnquiryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

/**
 * Enquiry forms of the old static HTML pages (replaces isearchenquiry.aspx).
 *
 * Plain HTML form post (no AJAX, no CSRF token - see bootstrap/app.php), so it
 * always answers with a redirect: the thank-you page, or back to the form's
 * page with ?error=<code> when a field is invalid. Spam is silently sent to
 * the thank-you page too, so bots can't tell they were blocked.
 * Every outcome is written to storage/logs/laravel.log ("Static enquiry: ...").
 */
class StaticEnquiryController extends Controller
{
    public function __construct(private EnquiryService $enquiries) {}

    public function store(Request $request)
    {
        $email = (string) $request->input('email');

        if ($reason = $this->enquiries->spamReason() ?? $this->captchaFailure($request)) {
            Log::info("Static enquiry blocked: {$reason}", ['email' => $email, 'ip' => $request->ip()]);
            return $this->thankYou();
        }

        if ($error = $this->validationError($request)) {
            Log::info("Static enquiry rejected: {$error}", ['email' => $email, 'ip' => $request->ip()]);
            return $this->backWithError($request, $error);
        }

        $enquiry = $this->enquiries->create([
            'name'        => trim((string) $request->input('name')),
            'mobile'      => preg_replace('/[\s\-\(\)\.]/', '', (string) $request->input('mobile')),
            'email'       => trim($email),
            'url'         => $request->input('url'),
            'service'     => $request->input('service'),
            'requirement' => trim((string) $request->input('requirement')),
            'source_form' => $request->input('source_form') ?: 'Static Site - Enquiry Form',
            'source_url'  => $request->headers->get('referer'),
        ]);

        $this->enquiries->notify($enquiry);

        return $this->thankYou();
    }

    /**
     * "Request a call back now" form of the WordPress blog sidebar (replaces
     * callback.aspx). It posts Name / Email / Mobile / Website / Services / Url,
     * email is optional and there is no message field.
     */
    public function callback(Request $request)
    {
        // Map the blog form's field names onto ours, so nothing lands twice in extra_data.
        // Any other field it sends is kept (EnquiryService saves it in extra_data).
        $request->replace(array_merge($request->except(['Name', 'Email', 'Mobile', 'Website', 'Services']), [
            'name'    => $request->input('Name', $request->input('name')),
            'email'   => $request->input('Email', $request->input('email')),
            'mobile'  => $request->input('Mobile', $request->input('mobile')),
            'url'     => $request->input('Website', $request->input('url')),
            'service' => $request->input('Services', $request->input('service')),
            'website_url' => $request->input('website_url'),
            'form_time'   => $request->input('form_time'),
        ]));

        $email = (string) $request->input('email');

        if ($reason = $this->enquiries->spamReason()) {
            Log::info("Blog callback blocked: {$reason}", ['email' => $email, 'ip' => $request->ip()]);
            return $this->backTo($request, "callback=success");
        }

        $data = $request->all();
        $data['mobile_digits'] = preg_replace('/[\s\-\(\)\.\+]/', '', (string) $request->input('mobile'));

        $checks = [
            'missing'       => ['name' => 'required', 'mobile' => 'required'],
            'invalid_name'  => ['name' => ['regex:/^[\pL\s.\'\-]{2,60}$/u']],
            'invalid_phone' => ['mobile_digits' => ['regex:/^\d{7,15}$/']],
            'invalid_email' => ['email' => 'nullable|email|max:150'],
        ];

        foreach ($checks as $code => $rules) {
            if (Validator::make($data, $rules)->fails()) {
                Log::info("Blog callback rejected: {$code}", ['email' => $email, 'ip' => $request->ip()]);
                return $this->backTo($request, "callback_error={$code}");
            }
        }

        $enquiry = $this->enquiries->create([
            'name'        => trim((string) $request->input('name')),
            'mobile'      => $data['mobile_digits'],
            'email'       => trim($email),
            'url'         => Str::limit((string) $request->input('url'), 255, '') ?: null,
            'service'     => $request->input('service'),
            'source_form' => 'Blog - Request a Call Back',
            'source_url'  => $request->headers->get('referer'),
        ]);

        $this->enquiries->notify($enquiry);

        return $this->backTo($request, "callback=success");
    }

    /**
     * Every static form has the reCAPTCHA widget, but enquiry.js only checks
     * it in the browser: bots posting straight to this URL skipped it. Verify
     * the token with Google here. Not used for the blog callback (no widget).
     */
    private function captchaFailure(Request $request): ?string
    {
        $secret = config('enquiry.recaptcha_secret');
        if (!$secret) {
            return null;
        }

        $token = (string) $request->input('g-recaptcha-response');
        if ($token === '') {
            return 'recaptcha missing';
        }

        try {
            $result = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ])->json();
        } catch (Throwable $e) {
            // Google unreachable: let the lead through rather than lose it
            Log::warning('Static enquiry: reCAPTCHA check failed: ' . $e->getMessage());
            return null;
        }

        return ($result['success'] ?? false) ? null : 'recaptcha invalid';
    }

    /** Error code for the first invalid field (same codes the .aspx page used), or null. */
    private function validationError(Request $request): ?string
    {
        $data = $request->all();
        // "+91 98765-43210" -> "919876543210"
        $data['mobile_digits'] = preg_replace('/[\s\-\(\)\.\+]/', '', (string) $request->input('mobile'));

        $checks = [
            'missing'         => ['name' => 'required', 'mobile' => 'required', 'email' => 'required', 'requirement' => 'required'],
            'invalid_name'    => ['name' => ['regex:/^[\pL\s.\'\-]{2,60}$/u']],
            'invalid_phone'   => ['mobile_digits' => ['regex:/^\d{7,15}$/']],
            'invalid_email'   => ['email' => 'email|max:150'],
            'invalid_url'     => ['url' => ['nullable', 'max:255', 'regex:#^(https?://)?([a-zA-Z0-9\-]+\.)+[a-zA-Z]{2,}(/.*)?$#']],
            'invalid_message' => ['requirement' => 'string|min:10|max:2000'],
        ];

        foreach ($checks as $code => $rules) {
            if (Validator::make($data, $rules)->fails()) {
                return $code;
            }
        }

        return null;
    }

    private function thankYou()
    {
        return redirect()->to(config('enquiry.thank_you_url'));
    }

    /** Back to the page the form was on (only on this site), with ?error=<code>. */
    private function backWithError(Request $request, string $code)
    {
        return $this->backTo($request, 'error=' . $code);
    }

    /** Back to the page the form was on (only on this site), with the given query string. */
    private function backTo(Request $request, string $query)
    {
        $referer = (string) $request->headers->get('referer');
        $base = parse_url($referer, PHP_URL_HOST) === $request->getHost()
            ? strtok($referer, '?#')
            : url('/');

        return redirect()->to($base . '?' . $query);
    }
}
