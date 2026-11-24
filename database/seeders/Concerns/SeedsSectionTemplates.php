<?php

namespace Database\Seeders\Concerns;

use App\Models\SectionCategory;
use App\Models\SectionField;
use App\Models\SectionTemplate;
use Illuminate\Support\Facades\Schema;

/**
 * Shared by the HTML component section seeders. Each section in sections() is
 * ['name', 'slug', 'categories' => [primary, ...more], 'fields' => [...]].
 */
trait SeedsSectionTemplates
{
    abstract protected function sections(): array;

    protected function seedSections(): void
    {
        $sections = $this->sections();

        foreach ($sections as $data) {
            $section = SectionTemplate::firstOrNew(['slug' => $data['slug']]);

            // Name and categories only on first create - what the admin changed later is kept.
            // A category deleted in the admin falls back to General.
            $isNew = ! $section->exists;
            if ($isNew) {
                $section->name = $data['name'];
                $section->category = $this->existingCategories($data)[0];
            }
            $section->save();

            if ($isNew && Schema::hasTable('section_category_section_template')) {
                $section->syncCategories($this->existingCategories($data));
            }

            // Remove fields that are no longer in the seeder data
            $currentFieldNames = array_column($data['fields'], 'name');
            SectionField::where('section_template_id', $section->id)
                        ->whereNotIn('field_name', $currentFieldNames)
                        ->delete();

            foreach ($data['fields'] as $fIndex => $field) {
                SectionField::updateOrCreate(
                    [
                        'section_template_id' => $section->id,
                        'field_name'          => $field['name'],
                    ],
                    [
                        'field_label' => $field['label'],
                        'field_type'  => $field['type'],
                        'is_required' => 0,
                        'sort_order'  => $fIndex,
                        'sub_fields'  => $field['sub_fields'] ?? null,
                    ]
                );
            }

            $this->command?->info("Seeded: [{$data['slug']}] (" . implode(', ', $this->existingCategories($data)) . ') -- ' . count($data['fields']) . ' fields');
        }

        $this->command?->info('Done! Total sections seeded: ' . count($sections));
    }

    /**
     * Give already-created sections their extra categories. Only touches a section
     * that still has just its seeded primary category (i.e. the admin hasn't
     * changed it). Used by the migration that adds multiple categories.
     */
    public function syncSeededCategories(): void
    {
        foreach ($this->sections() as $data) {
            $wanted = $this->existingCategories($data);
            $section = SectionTemplate::with('categories')->where('slug', $data['slug'])->first();

            if (! $section || count($wanted) < 2) {
                continue;
            }

            $current = $section->categories->pluck('name')->all();
            if ($current === [$wanted[0]] || ($current === [] && $section->category === $wanted[0])) {
                $section->syncCategories($wanted);
            }
        }
    }

    /** The section's categories that exist in the admin, primary first (General if none do) */
    private function existingCategories(array $data): array
    {
        $names = $data['categories'] ?? [$data['category'] ?? SectionCategory::GENERAL];
        $existing = SectionCategory::whereIn('name', $names)->pluck('name')->all();
        $names = array_values(array_filter($names, fn ($name) => in_array($name, $existing, true)));

        return $names ?: [SectionCategory::GENERAL];
    }
}
