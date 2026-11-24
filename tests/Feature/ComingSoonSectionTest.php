<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComingSoonSectionTest extends TestCase
{
    use RefreshDatabase;

    private function render(array $content = []): string
    {
        return view('frontend.pages.sections.coming-soon-v1-section', ['content' => $content])->render();
    }

    public function test_notify_form_posts_name_mobile_and_email_to_enquiry(): void
    {
        $html = $this->render();

        $this->assertStringContainsString('data-enquiry-form="Coming Soon Notify - Pharma Digital Marketing Services"', $html);
        $this->assertStringContainsString('action="' . url('/enquiry') . '"', $html);
        foreach (['name', 'mobile', 'email'] as $field) {
            $this->assertMatchesRegularExpression('/<input[^>]*name="' . $field . '"[^>]*required/s', $html);
        }
        $this->assertStringContainsString('data-success-message="You are on the priority list!', $html);
        $this->assertStringContainsString('data-cs-notify-toggle=', $html);
    }

    public function test_admin_texts_are_used(): void
    {
        $html = $this->render([
            'service_type' => 'Pharma SEO',
            'name_placeholder' => 'Your name',
            'submit_btn_text' => 'Count me in',
            'success_message' => 'Done!',
            'form_label' => 'Pharma Launch List',
        ]);

        $this->assertStringContainsString('placeholder="Your name"', $html);
        $this->assertStringContainsString('Count me in', $html);
        $this->assertStringContainsString('data-success-message="Done!"', $html);
        $this->assertStringContainsString('data-enquiry-form="Pharma Launch List"', $html);
        $this->assertStringContainsString('name="service" value="Pharma SEO"', $html);
        $this->assertStringContainsString('Wants to be notified when Pharma SEO launches.', $html);
    }

    public function test_button_link_replaces_the_form(): void
    {
        $html = $this->render(['primary_btn_link' => '/contact']);

        $this->assertStringContainsString('href="/contact"', $html);
        $this->assertStringNotContainsString('data-enquiry-form', $html);
    }

    public function test_a_submitted_notify_form_is_saved_as_an_enquiry(): void
    {
        // Exactly what the rendered form sends (enquiry-form.js adds source_form / source_url)
        $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->post('/enquiry', [
                'name' => 'Anita Rao',
                'mobile' => '+91 98765 43210',
                'email' => 'anita@pharma.example',
                'service' => 'Pharma Digital Marketing Services',
                'requirement' => 'Wants to be notified when Pharma Digital Marketing Services launches.',
                'source_form' => 'Coming Soon Notify - Pharma Digital Marketing Services',
                'source_url' => 'http://localhost/pharma',
            ])->assertCreated();

        $enquiry = Enquiry::sole();
        $this->assertSame('Pharma Digital Marketing Services', $enquiry->service);
        $this->assertSame('Coming Soon Notify - Pharma Digital Marketing Services', $enquiry->source_form);
        $this->assertNull($enquiry->extra_data);
    }
}
