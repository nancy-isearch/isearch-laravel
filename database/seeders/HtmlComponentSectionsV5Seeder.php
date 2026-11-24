<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsV5Seeder extends Seeder
{
    use SeedsSectionTemplates;

    /**
     * Fifth batch of static HTML components converted into page-builder
     * sections. Blade files: frontend/pages/sections/*-section.blade.php
     *
     * Every field is optional: an empty field falls back to the original
     * copy from the HTML component.
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsV5Seeder
     * (the 2026_10_27_100000_add_html_component_sections_v5 migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: HERO V3 (isearch-components hero/hero-v3.html)
            // Blade: frontend/pages/sections/hero-v3-section.blade.php
            // ============================================================
            [
                'name'       => 'Hero – Background Image with Text & Two Buttons',
                'slug'       => 'hero-v3-section',
                'categories' => ['Hero'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Next-Gen Digital Solutions)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Main Heading (H1) - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ['name' => 'primary_btn_text', 'label' => 'Primary Button Text (e.g. Get Started Today - enter - to hide the button)', 'type' => 'text'],
                    ['name' => 'primary_btn_link', 'label' => 'Primary Button Link (leave empty to open the enquiry popup)', 'type' => 'text'],
                    ['name' => 'secondary_btn_text', 'label' => 'Secondary Button Text (e.g. Explore All Services - enter - to hide the button)', 'type' => 'text'],
                    ['name' => 'secondary_btn_link', 'label' => 'Secondary Button Link (leave empty to open the enquiry popup)', 'type' => 'text'],
                    ['name' => 'bg_image', 'label' => 'Background Image (default: hero-background-v3.webp)', 'type' => 'file'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: home)', 'type' => 'text'],
                ],
            ],

        ];
    }
}
