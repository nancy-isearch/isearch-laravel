<?php

namespace Tests\Feature;

use App\Models\SectionTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionNamesAndPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function renameMigration()
    {
        return require database_path('migrations/2026_10_16_110000_give_sections_friendly_names.php');
    }

    public function test_seeded_sections_get_friendly_names(): void
    {
        // the migrations already ran: seeded sections carry the new names
        $this->assertSame('Hero – Coming Soon with Notify Form', SectionTemplate::where('slug', 'coming-soon-v1-section')->value('name'));
        $this->assertSame('GEO – Solutions Checklist Cards', SectionTemplate::where('slug', 'geo-solutions-v1-section')->value('name'));
    }

    public function test_rename_only_touches_sections_with_the_old_name(): void
    {
        $section = SectionTemplate::where('slug', 'ticker-v1-section')->sole();
        $section->update(['name' => 'Ticker V1 Section']);
        $custom = SectionTemplate::where('slug', 'stats-strip-v1-section')->sole();
        $custom->update(['name' => 'My Own Name']);

        $this->renameMigration()->up();

        $this->assertSame('Ticker – Scrolling Keywords Strip', $section->fresh()->name);
        $this->assertSame('My Own Name', $custom->fresh()->name);
    }

    public function test_reseeding_keeps_a_name_changed_in_the_admin(): void
    {
        SectionTemplate::where('slug', 'coming-soon-v1-section')->update(['name' => 'Pharma Launch Hero']);

        $this->seed(\Database\Seeders\HtmlComponentSectionsV4Seeder::class);
        $this->seed(\Database\Seeders\CitySeoSectionsSeeder::class);

        $this->assertSame('Pharma Launch Hero', SectionTemplate::where('slug', 'coming-soon-v1-section')->value('name'));
    }

    public function test_page_builder_offers_previews_and_hides_layout_sections_by_slug(): void
    {
        $this->seed(\Database\Seeders\SectionTemplateSeeder::class);
        SectionTemplate::where('slug', 'cta')->update(['name' => 'Renamed CTA']);
        $preview = route('section-templates.preview', SectionTemplate::where('slug', 'faq-section')->value('id'));

        $this->get(route('pages.create'))
            ->assertOk()
            ->assertSee('id="sectionPreviewModal"', false)
            ->assertSee('window.sectionPreviewUrl', false)
            ->assertSee('js-section-preview', false)
            ->assertDontSee('>Renamed CTA</option>', false);

        $this->get($preview)->assertOk()->assertSee('Frequently Asked Questions');

        // Edit screen: previews of sections already on the page use the page's saved content
        $page = \App\Models\Page::create(['name' => 'Home', 'slug' => 'home']);
        $this->get(route('pages.edit', $page))
            ->assertOk()
            ->assertSee('existingPageSectionIdMap', false)
            ->assertSee('id="sectionPreviewModal"', false);
    }

    public function test_sections_list_uses_the_shared_preview_popup(): void
    {
        $this->get(route('section-templates.index'))
            ->assertOk()
            ->assertSee('id="sectionPreviewModal"', false)
            ->assertSee('js-section-preview', false);
    }
}
