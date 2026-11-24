<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsV6Seeder extends Seeder
{
    use SeedsSectionTemplates;

    /**
     * Sixth batch of static HTML components converted into page-builder
     * sections. Blade files: frontend/pages/sections/*-section.blade.php
     *
     * Every field is optional: an empty field falls back to the original
     * copy from the HTML component.
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsV6Seeder
     * (the 2026_11_03_100000_add_html_component_sections_v6 migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: TAB SECTION V1 (isearch-components services/tab-section-v1.html)
            // Blade: frontend/pages/sections/tab-section-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Tabs – Sticky Topic List with Article Panels & Quote Button',
                'slug'       => 'tab-section-v1-section',
                'categories' => ['Services & Solutions', 'Content & Process'],
                'fields'     => [
                    [
                        'name'       => 'tabs',
                        'label'      => 'Tabs (each one is a button on the left and an article on the right)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Tab Title (e.g. How Medical SEO Drives Patient Appointments)', 'field_type' => 'text'],
                            ['field_name' => 'heading', 'field_label' => 'Article Heading (default: the tab title)', 'field_type' => 'text'],
                            ['field_name' => 'intro', 'field_label' => 'Intro Paragraph', 'field_type' => 'textarea'],
                            ['field_name' => 'list_title', 'field_label' => 'List Title (e.g. Key Aspects of High-Converting Medical SEO)', 'field_type' => 'text'],
                            ['field_name' => 'points', 'field_label' => 'List Points (one per line: Bold Label | description)', 'field_type' => 'textarea'],
                            ['field_name' => 'closing', 'field_label' => 'Closing Paragraph', 'field_type' => 'textarea'],
                        ],
                    ],
                    ['name' => 'aside_image', 'label' => 'Side Image under the tabs (default: tab-cta-specialist.webp)', 'type' => 'file'],
                    ['name' => 'aside_image_alt', 'label' => 'Side Image Alt Text (e.g. Healthcare SEO Specialist)', 'type' => 'text'],
                    ['name' => 'btn_text', 'label' => 'Button Text (e.g. Request a quote)', 'type' => 'text'],
                    ['name' => 'btn_link', 'label' => 'Button Link (leave empty to open the enquiry popup)', 'type' => 'text'],
                    ['name' => 'aside_text', 'label' => 'Text under the button', 'type' => 'textarea'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: industry-tabs)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 2: PRESS COVERAGE V1 (isearch-components trust/press-coverage-v1.html)
            // Blade: frontend/pages/sections/press-coverage-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Press Coverage – Media Mention Cards with Year Filter',
                'slug'       => 'press-coverage-v1-section',
                'categories' => ['Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Press Coverage &amp; News)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="ac">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ['name' => 'all_filter_text', 'label' => 'First Filter Button Text (default: All)', 'type' => 'text'],
                    [
                        'name'       => 'filters',
                        'label'      => 'Year Filters (cards are sorted into them by their date)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Button Label (e.g. 2025 – 2026)', 'field_type' => 'text'],
                            ['field_name' => 'years', 'field_label' => 'Years (a range like 2025-2026, or one year like 2024)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'       => 'items',
                        'label'      => 'Media Mentions',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'publisher', 'field_label' => 'Publisher (e.g. Hindustan Times)', 'field_type' => 'text'],
                            ['field_name' => 'logo', 'field_label' => 'Publisher Logo (no logo: the publisher name is shown)', 'field_type' => 'file'],
                            ['field_name' => 'dark_banner', 'field_label' => 'Dark Logo Background (yes for white logos)', 'field_type' => 'text'],
                            ['field_name' => 'title', 'field_label' => 'Article Headline', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'Article Link (opens in a new tab)', 'field_type' => 'text'],
                            ['field_name' => 'date', 'field_label' => 'Published Date (YYYY-MM-DD, e.g. 2026-03-12)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'read_more_text', 'label' => 'Card Button Text (default: Read More)', 'type' => 'text'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: press-coverage)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 3: FOUNDER V1 (isearch-components trust/founder-v1.html)
            // Blade: frontend/pages/sections/founder-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Founder – Leadership Intro with Animated Portrait & LinkedIn Badge',
                'slug'       => 'founder-v1-section',
                'categories' => ['Social Proof & Trust', 'Content & Process'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Founder &amp; Leadership)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="ac">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ['name' => 'founder_name', 'label' => 'Founder Name (e.g. Deelip Kumar)', 'type' => 'text'],
                    ['name' => 'job_title', 'label' => 'Job Title (e.g. Founder &amp; CEO)', 'type' => 'text'],
                    ['name' => 'image', 'label' => 'Portrait Image (default: CEO-sir.webp, 360x440)', 'type' => 'file'],
                    ['name' => 'image_alt', 'label' => 'Portrait Alt Text', 'type' => 'text'],
                    ['name' => 'linkedin_url', 'label' => 'LinkedIn Profile URL', 'type' => 'text'],
                    ['name' => 'years_number', 'label' => 'Experience Badge Number (e.g. 15+)', 'type' => 'text'],
                    ['name' => 'years_label', 'label' => 'Experience Badge Label (e.g. Years)', 'type' => 'text'],
                    ['name' => 'primary_btn_text', 'label' => 'Primary Button Text (e.g. Contact Us)', 'type' => 'text'],
                    ['name' => 'primary_btn_link', 'label' => 'Primary Button Link (e.g. /corporate/contact.html - # opens the enquiry popup)', 'type' => 'text'],
                    ['name' => 'secondary_btn_text', 'label' => 'Secondary Button Text (e.g. Explore Services)', 'type' => 'text'],
                    ['name' => 'secondary_btn_link', 'label' => 'Secondary Button Link (e.g. /our-services.html - # opens the enquiry popup)', 'type' => 'text'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: founder)', 'type' => 'text'],
                ],
            ],

        ];
    }
}
