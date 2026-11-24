<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class EnquiryAdminAndFormsTest extends TestCase
{
    use RefreshDatabase;

    private function enquiry(array $overrides = []): Enquiry
    {
        return Enquiry::create(array_merge([
            'name' => 'Ravi Kumar',
            'mobile' => '9876543210',
            'email' => 'ravi@example.com',
            'service' => 'SEO',
            'source_form' => 'Hero Section Form',
            'source_url' => 'http://localhost/seo/link-building.html?utm=x',
            'ip_address' => '203.0.113.7',
            'user_agent' => 'Mozilla/5.0 Test',
            'status' => 'pending',
        ], $overrides));
    }

    private function listJson(array $query = [])
    {
        return $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->get(route('enquiries.index', array_merge(['draw' => 1, 'start' => 0, 'length' => 25], $query)));
    }

    public function test_admin_list_shows_page_name_ip_and_real_stats(): void
    {
        $this->actingAs(User::factory()->create());
        Page::create(['name' => 'Link Building', 'slug' => 'seo/link-building']);
        $this->enquiry();
        $this->enquiry(['name' => 'Old Lead', 'source_form' => 'Old Site - Contact Form', 'source_url' => 'http://localhost/contact-us.html', 'ip_address' => '198.51.100.9', 'status' => 'completed']);

        $json = $this->listJson()->assertOk()->json();

        $rows = collect($json['data'])->keyBy('full_name');
        $this->assertSame('Link Building', $rows['Ravi Kumar']['page']['name']);
        $this->assertSame('/seo/link-building.html', $rows['Ravi Kumar']['page']['path']);
        $this->assertSame('203.0.113.7', $rows['Ravi Kumar']['ip']);
        $this->assertNull($rows['Old Lead']['page']['name']); // not a page-builder page: the path is shown
        $this->assertSame(['total' => 2, 'pending' => 1, 'in-progress' => 0, 'completed' => 1], $json['stats']);

        // Filter by form, and search by IP
        $this->assertCount(1, $this->listJson(['form' => 'Old Site - Contact Form'])->json('data'));
        $search = $this->listJson([
            'search' => ['value' => '198.51.100', 'regex' => 'false'],
            'columns' => [['data' => 'ip', 'name' => 'ip', 'searchable' => 'true', 'orderable' => 'false', 'search' => ['value' => '', 'regex' => 'false']]],
        ])->json('data');
        $this->assertSame(['Old Lead'], array_column($search, 'full_name'));

        $this->flushHeaders()->get(route('enquiries.index'))->assertOk()
            ->assertSee('IP Address')
            ->assertSee('<option value="Old Site - Contact Form">', false);
    }

    public function test_enquiry_details_include_page_ip_and_browser(): void
    {
        $this->actingAs(User::factory()->create());
        Page::create(['name' => 'Link Building', 'slug' => 'seo/link-building']);
        $enquiry = $this->enquiry();

        $this->getJson(route('enquiries.show', $enquiry->id))->assertOk()->assertJson([
            'ip_address' => '203.0.113.7',
            'user_agent' => 'Mozilla/5.0 Test',
            'page' => ['name' => 'Link Building'],
        ]);
    }

    public function test_a_real_submission_records_ip_and_page(): void
    {
        $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json', 'User-Agent' => 'PHPUnit Browser'])
            ->withServerVariables(['REMOTE_ADDR' => '192.0.2.44'])
            ->post('/enquiry', [
                'name' => 'Meera Shah', 'mobile' => '9876543210', 'email' => 'meera@example.com',
                'source_form' => 'Hero Section Form', 'source_url' => 'http://localhost/delhi-seo',
            ])->assertCreated();

        $enquiry = Enquiry::sole();
        $this->assertSame('192.0.2.44', $enquiry->ip_address);
        $this->assertSame('http://localhost/delhi-seo', $enquiry->source_url);
        $this->assertSame('PHPUnit Browser', $enquiry->user_agent);
    }

    public function test_section_forms_use_the_page_builder_texts(): void
    {
        $content = [
            'form_label' => 'Delhi Hero Form',
            'name_placeholder' => 'Aapka naam',
            'submit_btn_text' => 'Send Now',
            'success_message' => 'Shukriya!',
        ];

        foreach (['hero-section', 'hero-stope-chase-section', 'audit-form-v1-section'] as $slug) {
            $html = view('frontend.pages.sections.' . $slug, ['content' => $content])->render();
            $this->assertStringContainsString('data-enquiry-form="Delhi Hero Form"', $html, $slug);
            $this->assertStringContainsString('data-success-message="Shukriya!"', $html, $slug);
            $this->assertStringContainsString('placeholder="Aapka naam"', $html, $slug);
            $this->assertStringContainsString('action="' . url('/enquiry') . '"', $html, $slug);
        }

        $html = view('frontend.pages.sections.hero-stope-chase-section', ['content' => ['service_options' => "Pharma SEO\nLocal SEO"]])->render();
        $this->assertStringContainsString('<option value="Pharma SEO">Pharma SEO</option>', $html);
        $this->assertStringNotContainsString('DevOps Services', $html);
    }

    public function test_old_static_pages_get_the_form_capture_script(): void
    {
        $dir = storage_path('framework/testing/static-site');
        File::ensureDirectoryExists($dir);
        File::put($dir . '/contact-old.html', '<html><head><title>Contact</title></head><body><form action="https://www.isearchsolution.com/isearchenquiry.aspx"><input name="name"></form></body></html>');
        File::put($dir . '/about-old.html', '<html><head></head><body><p>No form here</p></body></html>');
        config(['static_site.path' => $dir]);

        $this->get('/contact-old.html')->assertOk()
            ->assertSee('<meta name="csrf-token"', false)
            ->assertSee('legacy-form-capture.js', false)
            ->assertSee('data-endpoint="' . url('/enquiry') . '"', false);

        $this->get('/about-old.html')->assertOk()->assertDontSee('legacy-form-capture.js', false);

        config(['static_site.capture_forms' => false]);
        $this->get('/contact-old.html')->assertOk()->assertDontSee('legacy-form-capture.js', false);

        File::deleteDirectory($dir);
    }
}
