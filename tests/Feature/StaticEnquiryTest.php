<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StaticEnquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::fake();
        config([
            'enquiry.mail.to' => ['deelip@isearchsolution.com'],
            'enquiry.mail.cc' => ['mukesh@isearchsolution.com'],
            'enquiry.mail.bcc' => [],
            'enquiry.crm.token' => null,
        ]);
    }

    private function validForm(array $override = []): array
    {
        return array_merge([
            'name' => 'Ravi Kumar',
            'mobile' => '+91 98765-43210',
            'email' => 'ravi@example.com',
            'url' => 'example.com',
            'service' => 'SEO',
            'requirement' => 'Need an SEO analysis for my ecommerce site.',
            'website_url' => '',
            'form_time' => now()->subMinute()->timestamp,
        ], $override);
    }

    private function postForm(array $data)
    {
        // Plain form post from a static page: no CSRF token, no AJAX headers
        return $this->withHeaders(['Referer' => 'http://localhost/corporate/contact.html'])
            ->post('/enquiry/static', $data);
    }

    public function test_valid_enquiry_is_saved_mailed_with_cc_and_redirects_to_thank_you(): void
    {
        $this->postForm($this->validForm())->assertRedirect('/thankyou.html');

        $enquiry = Enquiry::sole();
        $this->assertSame('+919876543210', $enquiry->mobile);
        $this->assertSame('Static Site - Enquiry Form', $enquiry->source_form);
        $this->assertSame('http://localhost/corporate/contact.html', $enquiry->source_url);
        $this->assertNull($enquiry->extra_data);

        Mail::assertSent(EnquiryReceived::class, fn ($mail) => $mail->hasTo('deelip@isearchsolution.com')
            && $mail->hasCc('mukesh@isearchsolution.com'));
    }

    public function test_spam_is_silently_redirected_without_saving_or_mailing(): void
    {
        $this->postForm($this->validForm(['website_url' => 'http://bot.example']))->assertRedirect('/thankyou.html');
        $this->postForm($this->validForm(['form_time' => now()->timestamp]))->assertRedirect('/thankyou.html');
        $this->postForm($this->validForm(['requirement' => 'Best casino offers for your users']))->assertRedirect('/thankyou.html');
        $this->postForm($this->validForm(['email' => 'x@mailinator.com']))->assertRedirect('/thankyou.html');

        $this->assertSame(0, Enquiry::count());
        Mail::assertNothingSent();
    }

    public function test_words_containing_spam_keywords_are_not_blocked(): void
    {
        $this->postForm($this->validForm(['requirement' => 'Better analytics and analysis between pages please']))
            ->assertRedirect('/thankyou.html');

        $this->assertSame(1, Enquiry::count());
    }

    public function test_invalid_field_goes_back_to_the_form_page_with_error_code(): void
    {
        $this->postForm($this->validForm(['requirement' => 'short']))
            ->assertRedirect('http://localhost/corporate/contact.html?error=invalid_message');
        $this->postForm($this->validForm(['mobile' => '12']))
            ->assertRedirect('http://localhost/corporate/contact.html?error=invalid_phone');
        $this->postForm($this->validForm(['name' => '']))
            ->assertRedirect('http://localhost/corporate/contact.html?error=missing');

        $this->assertSame(0, Enquiry::count());
    }

    public function test_lead_is_kept_even_when_mail_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->postForm($this->validForm())->assertRedirect('/thankyou.html');

        $this->assertSame(1, Enquiry::count());
    }

    public function test_lead_is_pushed_to_crm_when_token_is_set(): void
    {
        config(['enquiry.crm.token' => 'secret', 'enquiry.crm.url' => 'https://crm.test/api/lead']);

        $this->postForm($this->validForm());

        Http::assertSent(fn ($request) => $request->url() === 'https://crm.test/api/lead'
            && $request->hasHeader('X-Public-Token', 'secret')
            && $request['email'] === 'ravi@example.com');
    }
}
