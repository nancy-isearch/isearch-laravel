<?php

namespace Tests\Feature;

use App\Models\SectionCategory;
use App\Models\SectionTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionMultipleCategoriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Promo Strip',
            'slug' => 'promo-strip',
            'categories' => ['Hero', 'Forms & CTA'],
            'fields' => [
                ['field_label' => 'Heading', 'field_name' => 'heading', 'field_type' => 'text'],
            ],
        ], $overrides);
    }

    public function test_section_can_be_saved_with_several_categories(): void
    {
        $this->post(route('section-templates.store'), $this->payload())
            ->assertRedirect(route('section-templates.index'));

        $section = SectionTemplate::where('slug', 'promo-strip')->sole();
        $this->assertSame('Hero', $section->category);
        $this->assertEqualsCanonicalizing(['Hero', 'Forms & CTA'], $section->categories->pluck('name')->all());
        $this->assertSame('Hero', $section->categoryNames()[0]);

        // Listed under both categories in the admin filter
        foreach (['Hero', 'Forms & CTA'] as $category) {
            $this->get(route('section-templates.index', ['category' => $category, 'search' => 'promo']))
                ->assertOk()->assertSee('Promo Strip');
        }
        $this->get(route('section-templates.index', ['category' => 'Pricing & Plans', 'search' => 'promo']))
            ->assertOk()->assertDontSee('Promo Strip');
    }

    public function test_update_changes_categories_and_keeps_primary_while_picked(): void
    {
        $this->post(route('section-templates.store'), $this->payload());
        $section = SectionTemplate::where('slug', 'promo-strip')->sole();

        $this->put(route('section-templates.update', $section), $this->payload([
            'categories' => ['Common', 'Pricing & Plans', 'Hero'],
        ]))->assertRedirect(route('section-templates.index'));

        $section->refresh();
        $this->assertSame('Hero', $section->category);
        $this->assertEqualsCanonicalizing(['Common', 'Pricing & Plans', 'Hero'], $section->categories->pluck('name')->all());

        // Primary no longer picked -> first non-Common category
        $this->put(route('section-templates.update', $section), $this->payload([
            'categories' => ['Common', 'Pricing & Plans'],
        ]));
        $this->assertSame('Pricing & Plans', $section->fresh()->category);
    }

    public function test_no_category_picked_guesses_from_name_and_single_category_still_works(): void
    {
        $this->post(route('section-templates.store'), $this->payload(['name' => 'Hero Banner', 'slug' => 'hero-banner', 'categories' => []]));
        $this->assertSame(['Hero'], SectionTemplate::where('slug', 'hero-banner')->sole()->categoryNames());

        $this->post(route('section-templates.store'), $this->payload(['name' => 'Old Form', 'slug' => 'old-form', 'categories' => null, 'category' => 'Pricing & Plans']));
        $this->assertSame(['Pricing & Plans'], SectionTemplate::where('slug', 'old-form')->sole()->categoryNames());
    }

    public function test_unknown_category_is_rejected(): void
    {
        $this->post(route('section-templates.store'), $this->payload(['categories' => ['Hero', 'Nope']]))
            ->assertSessionHasErrors('categories.1');
    }

    public function test_deleting_a_category_keeps_the_other_categories(): void
    {
        $promo = SectionCategory::create(['name' => 'Promotions', 'color' => 'info']);
        $this->post(route('section-templates.store'), $this->payload(['categories' => ['Promotions', 'Hero']]));
        $this->post(route('section-templates.store'), $this->payload(['name' => 'Only Promo', 'slug' => 'only-promo', 'categories' => ['Promotions']]));

        $this->get(route('section-categories.index'))->assertOk()->assertSee('2 section(s)');

        $this->delete(route('section-categories.destroy', $promo))->assertSessionHas('success');

        $both = SectionTemplate::where('slug', 'promo-strip')->sole();
        $this->assertSame('Hero', $both->category);
        $this->assertSame(['Hero'], $both->categoryNames());

        $only = SectionTemplate::where('slug', 'only-promo')->sole();
        $this->assertSame(['General'], $only->categoryNames());
    }

    public function test_page_builder_lists_section_under_each_of_its_categories(): void
    {
        $this->post(route('section-templates.store'), $this->payload());

        $this->get(route('pages.create'))
            ->assertOk()
            ->assertSee('data-categories="Hero|Forms &amp; CTA"', false);
    }

    public function test_created_sections_are_linked_to_their_category(): void
    {
        $section = SectionTemplate::create(['name' => 'Clients Strip', 'slug' => 'clients-strip', 'category' => 'Common']);

        $this->assertSame(['Common'], $section->fresh()->categories->pluck('name')->all());
    }
}
