<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    private function postEnquiry(array $data)
    {
        return $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->post('/enquiry', $data);
    }

    public function test_popup_style_submission_is_saved(): void
    {
        $this->postEnquiry([
            'name' => 'Ravi Kumar',
            'mobile' => '98765 43210',
            'dial_code' => '+91',
            'email' => 'ravi@example.com',
            'url' => 'example.com',
            'service' => 'seo',
            'requirement' => 'Need SEO for my ecommerce site.',
            'source_form' => 'Site-wide Contact Popup',
            'source_url' => 'http://localhost/seo',
            'g-recaptcha-response' => 'token',
        ])->assertCreated()->assertJson(['success' => true]);

        $enquiry = Enquiry::sole();
        $this->assertSame('9876543210', $enquiry->mobile);
        $this->assertSame('https://example.com', $enquiry->url);
        $this->assertSame('Site-wide Contact Popup', $enquiry->source_form);
        $this->assertNull($enquiry->extra_data);
    }

    public function test_unknown_fields_go_to_extra_data_and_optional_fields_default(): void
    {
        $this->postEnquiry([
            'name' => 'Oliver Taylor',
            'mobile' => '+44 7123 456789',
            'email' => 'oliver@acme.co.uk',
            'company' => 'Acme Ltd',
            'budget' => '£2k',
            'source_form' => 'Audit Form Section',
        ])->assertCreated();

        $enquiry = Enquiry::sole();
        $this->assertSame('+447123456789', $enquiry->mobile);
        $this->assertSame('General Enquiry', $enquiry->service);
        $this->assertNull($enquiry->requirement);
        $this->assertSame(['company' => 'Acme Ltd', 'budget' => '£2k'], $enquiry->extra_data);
    }

    public function test_invalid_submission_returns_json_errors(): void
    {
        $this->postEnquiry(['name' => 'A', 'mobile' => '12', 'email' => 'nope'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'mobile', 'email']);

        $this->assertSame(0, Enquiry::count());
    }
}
