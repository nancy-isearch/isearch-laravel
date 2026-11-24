<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionTemplateCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function faqPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'FAQ Block',
            'category' => 'Content & Process',
            'fields' => [
                ['field_label' => 'Heading', 'field_name' => 'heading', 'field_type' => 'text', 'is_required' => '1'],
                ['field_label' => 'Items', 'field_name' => 'items', 'field_type' => 'repeater', 'is_required' => '0', 'sub_fields' => [
                    ['field_label' => 'Question', 'field_name' => 'question', 'field_type' => 'text'],
                    ['field_label' => 'Answer', 'field_name' => 'answer', 'field_type' => 'textarea'],
                ]],
            ],
        ], $overrides);
    }

    public function test_admin_pages_render(): void
    {
        $section = SectionTemplate::create(['name' => 'Hero Banner', 'slug' => 'hero-banner']);

        $this->get(route('section-templates.index'))->assertOk()->assertSee('Hero Banner');
        $this->get(route('section-templates.index', ['category' => 'Hero', 'search' => 'banner']))->assertOk()->assertSee('Hero Banner');
        $this->get(route('section-templates.create'))->assertOk();
        $this->get(route('section-templates.show', $section))->assertOk();
        $this->get(route('section-templates.edit', $section))->assertOk();
    }

    public function test_store_creates_section_with_fields_and_sub_fields(): void
    {
        $this->post(route('section-templates.store'), $this->faqPayload())
            ->assertRedirect(route('section-templates.index'));

        $section = SectionTemplate::where('slug', 'faq-block')->sole();
        $this->assertSame('faq-block', $section->slug);
        $this->assertSame('Content & Process', $section->category);

        $fields = $section->sectionFields;
        $this->assertSame(['heading', 'items'], $fields->pluck('field_name')->all());
        $this->assertTrue((bool) $fields[0]->is_required);
        $this->assertNull($fields[0]->sub_fields);
        $this->assertSame('answer', $fields[1]->sub_fields[1]['field_name']);
    }

    public function test_update_syncs_fields(): void
    {
        $this->post(route('section-templates.store'), $this->faqPayload());
        $section = SectionTemplate::where('slug', 'faq-block')->sole();
        [$heading, $items] = $section->sectionFields->all();

        // Keep "items" (moved first, relabelled), drop "heading", add "subtitle"
        $this->put(route('section-templates.update', $section), [
            'name' => 'FAQ Block',
            'slug' => 'faq-block',
            'fields' => [
                ['id' => $items->id, 'field_label' => 'Questions', 'field_name' => 'items', 'field_type' => 'repeater', 'sub_fields' => [
                    ['field_label' => 'Question', 'field_name' => 'question', 'field_type' => 'text'],
                ]],
                ['field_label' => 'Subtitle', 'field_name' => 'subtitle', 'field_type' => 'textarea'],
            ],
        ])->assertRedirect(route('section-templates.index'));

        $fields = $section->fresh()->sectionFields;
        $this->assertSame(['items', 'subtitle'], $fields->pluck('field_name')->all());
        $this->assertSame($items->id, $fields[0]->id);
        $this->assertSame('Questions', $fields[0]->field_label);
        $this->assertCount(1, $fields[0]->sub_fields);
        $this->assertDatabaseMissing('section_fields', ['id' => $heading->id]);
    }

    public function test_invalid_field_keys_are_rejected(): void
    {
        $this->post(route('section-templates.store'), $this->faqPayload([
            'fields' => [
                ['field_label' => 'A', 'field_name' => 'Bad Key', 'field_type' => 'text'],
                ['field_label' => 'B', 'field_name' => 'dup', 'field_type' => 'text'],
                ['field_label' => 'C', 'field_name' => 'dup', 'field_type' => 'text'],
            ],
        ]))->assertSessionHasErrors(['fields.0.field_name', 'fields.1.field_name']);

        $this->assertDatabaseMissing('section_templates', ['slug' => 'faq-block']);
    }

    public function test_delete_is_blocked_while_section_is_used_on_a_page(): void
    {
        $this->post(route('section-templates.store'), $this->faqPayload());
        $section = SectionTemplate::where('slug', 'faq-block')->sole();
        $page = Page::create(['name' => 'Home', 'slug' => 'home']);
        PageSection::create(['page_id' => $page->id, 'section_template_id' => $section->id, 'section_data' => []]);

        $this->delete(route('section-templates.destroy', $section))->assertSessionHas('error');
        $this->assertModelExists($section);

        PageSection::query()->delete();
        $this->delete(route('section-templates.destroy', $section))->assertSessionHas('success');
        $this->assertModelMissing($section);
        $this->assertDatabaseMissing('section_fields', ['section_template_id' => $section->id]);
    }
}
