<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SiteLayout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function renderHeaderAndFooter(): string
    {
        return view('frontend.components.header')->render() . view('frontend.components.footer')->render();
    }

    public function test_defaults_render_the_original_content(): void
    {
        $html = $this->renderHeaderAndFooter();

        $this->assertStringContainsString('+91 954-031-0091', $html);
        $this->assertStringContainsString('href="/search-engine-optimization/local-seo.html"', $html);
        $this->assertStringContainsString('id="panel-design"', $html);
        $this->assertStringContainsString('P11, Mayur Vihar Phase 1,<br />', $html);
        $this->assertStringContainsString('2010 - ' . date('Y'), $html);
    }

    public function test_admin_editor_renders_for_every_group(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (array_keys(config('site_layout.groups')) as $group) {
            $this->get(route('site-layout.edit', $group))->assertOk();
        }
        $this->get(route('site-layout.edit', 'nope'))->assertNotFound();
    }

    public function test_saved_content_shows_on_the_site(): void
    {
        $this->actingAs(User::factory()->create());
        $header = app(SiteLayout::class)->get('header');
        $header['topbar_phone'] = '+91 111 222 3333';
        $header['nav_items'][] = ['label' => 'Blog <b>', 'url' => '/blog', 'type' => 'link', 'visibility' => 'all'];
        $header['services_categories'][] = [
            'key' => 'Analytics!', 'label' => 'Analytics', 'icon' => 'chart-stroke-rounded', 'theme' => 'ppc',
            'title' => 'Analytics', 'description' => 'Measure it',
            'groups' => [['title' => '', 'links' => [['label' => 'GA4 Setup', 'url' => '/ga4', 'badge' => 'New']]]],
        ];

        $this->put(route('site-layout.update', 'header'), ['data' => json_encode($header)])
            ->assertRedirect(route('site-layout.edit', 'header'))
            ->assertSessionHas('success');

        $html = $this->renderHeaderAndFooter();
        $this->assertStringContainsString('+91 111 222 3333', $html);
        $this->assertStringContainsString('Blog &lt;b&gt;', $html);
        $this->assertStringContainsString('id="panel-analytics"', $html);
        $this->assertStringContainsString('#cat-analytics:checked ~ .mega-menu-panels #panel-analytics', $html);
        $this->assertStringContainsString('GA4 Setup', $html);
    }

    public function test_unsafe_links_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $footer = app(SiteLayout::class)->get('footer');
        $footer['quick_links'][0]['url'] = 'javascript:alert(1)';

        $this->put(route('site-layout.update', 'footer'), ['data' => json_encode($footer)])
            ->assertSessionHasErrors('quick_links.0.url');

        $this->assertSame(0, SiteSetting::count());
    }

    public function test_logo_upload_and_reset(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $general = app(SiteLayout::class)->get('general');

        $this->put(route('site-layout.update', 'general'), [
            'data' => json_encode($general),
            'uploads' => ['logo' => UploadedFile::fake()->image('logo.png', 220, 40)],
        ])->assertSessionHas('success');

        $logo = app(SiteLayout::class)->get('general')['logo'];
        $this->assertStringStartsWith('storage/site-layout/', $logo);
        Storage::disk('public')->assertExists(substr($logo, strlen('storage/')));

        // Saving again without a file keeps the uploaded logo
        $this->put(route('site-layout.update', 'general'), ['data' => json_encode($general)]);
        $this->assertSame($logo, app(SiteLayout::class)->get('general')['logo']);

        $this->post(route('site-layout.reset', 'general'))->assertSessionHas('success');
        $this->assertSame(config('site_layout.groups.general.defaults.logo'), app(SiteLayout::class)->get('general')['logo']);
    }

    public function test_common_sections_are_offered_under_every_category(): void
    {
        $this->actingAs(User::factory()->create());
        \App\Models\SectionTemplate::create(['name' => 'Clients Strip', 'slug' => 'clients-strip', 'category' => 'Common']);
        \App\Models\SectionTemplate::create(['name' => 'Hero Banner', 'slug' => 'hero-banner']);

        $this->get(route('pages.create'))
            ->assertOk()
            ->assertSee('data-category="Common"', false)
            ->assertSee('+ 1 common', false);
    }
}
