<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsV7Seeder extends Seeder
{
    use SeedsSectionTemplates;

    /**
     * Seventh batch of static HTML components converted into page-builder
     * sections. Blade files: frontend/pages/sections/*-section.blade.php
     *
     * Every field is optional: an empty field falls back to the original
     * copy from the HTML component. "-" as a text hides that element.
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsV7Seeder
     * (the 2026_11_18_100000_add_html_component_sections_v7 migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
    }

    protected function sections(): array
    {
        $buttonLinkHelp = '(leave empty for the original link - # opens the enquiry popup)';

        return [

            // ============================================================
            // SECTION 1: WHY IT MATTERS V3 (isearch-components services/why-it-matters-v3.html)
            // Blade: frontend/pages/sections/why-it-matters-v3-section.blade.php
            // ============================================================
            [
                'name'       => 'Why It Matters v3 – Stat Points Grid with Button & Illustration',
                'slug'       => 'why-it-matters-v3-section',
                'categories' => ['Services & Solutions', 'Content & Process'],
                'fields'     => [
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="ac">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description (- hides it)', 'type' => 'textarea'],
                    [
                        'name'       => 'items',
                        'label'      => 'Stat Points (2 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'icon', 'field_label' => 'Icon id from icons.svg (e.g. search-01-stroke-rounded)', 'field_type' => 'text'],
                            ['field_name' => 'title', 'field_label' => 'Title (e.g. 8.5 billion searches are conducted on Google every day.)', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                        ],
                    ],
                    ['name' => 'btn_text', 'label' => 'Button Text (e.g. Get Free SEO Audit - "-" hides it)', 'type' => 'text'],
                    ['name' => 'btn_link', 'label' => 'Button Link (default: #audit-form ' . $buttonLinkHelp . ')', 'type' => 'text'],
                    ['name' => 'image', 'label' => 'Illustration (default: why-seo.webp, 741x444 - hidden on mobile)', 'type' => 'file'],
                    ['name' => 'image_alt', 'label' => 'Illustration Alt Text', 'type' => 'text'],
                    ['name' => 'service_type', 'label' => 'Schema Service Type (default: Search Engine Optimization (SEO))', 'type' => 'text'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: why-seo-choice)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 2: CLIENTS GALLERY V1 (isearch-components trust/clients-gallery-v1.html)
            // Blade: frontend/pages/sections/clients-gallery-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Clients Gallery – Filterable Client Logo Grid',
                'slug'       => 'clients-gallery-v1-section',
                'categories' => ['Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Complete Client Directory)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description (- hides it)', 'type' => 'textarea'],
                    ['name' => 'all_filter_text', 'label' => 'First Tab Text (default: All Clients)', 'type' => 'text'],
                    [
                        'name'       => 'filters',
                        'label'      => 'Filter Tabs',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Tab Label (e.g. Travel &amp; Hospitality)', 'field_type' => 'text'],
                            ['field_name' => 'key', 'field_label' => 'Key used in the logos\' categories (e.g. travel)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'       => 'logos',
                        'label'      => 'Client Logos',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'name', 'field_label' => 'Client Name (alt text)', 'field_type' => 'text'],
                            ['field_name' => 'logo', 'field_label' => 'Logo (about 140x44)', 'field_type' => 'file'],
                            ['field_name' => 'link', 'field_label' => 'Website Link (optional, opens in a new tab)', 'field_type' => 'text'],
                            ['field_name' => 'categories', 'field_label' => 'Tab Keys, comma separated (e.g. travel, enterprise)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'section_id', 'label' => 'Section ID (default: clients-gallery)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 3: ENTERPRISE IMPACT V1 (isearch-components trust/enterprise-impact-v1.html)
            // Blade: frontend/pages/sections/enterprise-impact-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Enterprise Impact – Client Spotlight Cards (Light / Dark)',
                'slug'       => 'enterprise-impact-v1-section',
                'categories' => ['Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Enterprise Impact)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading (e.g. Featured Enterprise <br />Client Spotlights)', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description on the right (- hides it)', 'type' => 'textarea'],
                    [
                        'name'       => 'cards',
                        'label'      => 'Spotlight Cards (3 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Client / Title (e.g. Lenskart Eyewear)', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'Arrow Link (optional, e.g. https://www.lenskart.com/)', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                            ['field_name' => 'image', 'field_label' => 'Image (16:10, e.g. 800x500)', 'field_type' => 'file'],
                            ['field_name' => 'image_alt', 'field_label' => 'Image Alt Text', 'field_type' => 'text'],
                            ['field_name' => 'theme', 'field_label' => 'Card Style: light or dark (empty: the middle card is dark)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'section_id', 'label' => 'Section ID (default: enterprise-impact)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 4: TESTIMONIALS GRID V1 (isearch-components trust/testimonials-grid-v1.html)
            // Blade: frontend/pages/sections/testimonials-grid-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Testimonials Grid – Wall of Love with Category Tabs & Counter',
                'slug'       => 'testimonials-grid-v1-section',
                'categories' => ['Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Testimonials)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="ac">...</span>', 'type' => 'textarea'],
                    ['name' => 'all_filter_text', 'label' => 'First Tab Text (default: All Stories)', 'type' => 'text'],
                    [
                        'name'       => 'filters',
                        'label'      => 'Filter Tabs',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Tab Label (e.g. AI Search &amp; GEO)', 'field_type' => 'text'],
                            ['field_name' => 'key', 'field_label' => 'Key used in the reviews\' category (e.g. ai-search)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'counter_text', 'label' => 'Counter Text ({shown} and {total} are replaced - "-" hides it)', 'type' => 'text'],
                    [
                        'name'       => 'reviews',
                        'label'      => 'Reviews',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'quote', 'field_label' => 'Review Text (wrap words in <mark>...</mark> to highlight)', 'field_type' => 'textarea'],
                            ['field_name' => 'name', 'field_label' => 'Name (e.g. Elena Rostova)', 'field_type' => 'text'],
                            ['field_name' => 'role', 'field_label' => 'Role &amp; Company (e.g. VP Digital Growth, Lenskart)', 'field_type' => 'text'],
                            ['field_name' => 'category', 'field_label' => 'Tab Key (e.g. ecommerce)', 'field_type' => 'text'],
                            ['field_name' => 'logo', 'field_label' => 'Brand Logo (optional, about 120x38)', 'field_type' => 'file'],
                            ['field_name' => 'logo_alt', 'field_label' => 'Brand Name (logo alt text)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'empty_title', 'label' => 'No Results Title', 'type' => 'text'],
                    ['name' => 'empty_text', 'label' => 'No Results Text', 'type' => 'text'],
                    ['name' => 'reset_text', 'label' => 'Reset Button Text (default: Reset All Filters)', 'type' => 'text'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: wall-of-love)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 5: HERO V7 (isearch-components hero/hero-v7.html)
            // Blade: frontend/pages/sections/hero-v7-section.blade.php
            // ============================================================
            [
                'name'       => 'Hero v7 – Clients Hero with Orbiting Logo Rings & Stats',
                'slug'       => 'hero-v7-section',
                'categories' => ['Hero', 'Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Our Clients)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading (H1) - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    [
                        'name'       => 'stats',
                        'label'      => 'Stats',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'value', 'field_label' => 'Value (e.g. 500+)', 'field_type' => 'text'],
                            ['field_name' => 'label', 'field_label' => 'Label (e.g. Brands Scaled)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'btn_text', 'label' => 'Button Text (e.g. Become Our Next Client - "-" hides it)', 'type' => 'text'],
                    ['name' => 'btn_link', 'label' => 'Button Link (default: /corporate/contact.html ' . $buttonLinkHelp . ')', 'type' => 'text'],
                    [
                        'name'       => 'logos',
                        'label'      => 'Outer Ring Logos (round, 60x60 - about 16 look best)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'name', 'field_label' => 'Client Name (alt text)', 'field_type' => 'text'],
                            ['field_name' => 'logo', 'field_label' => 'Logo (square, e.g. 120x120)', 'field_type' => 'file'],
                        ],
                    ],
                    [
                        'name'       => 'inner_logos',
                        'label'      => 'Inner Ring Logos (about 12 - empty: the outer logos reversed)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'name', 'field_label' => 'Client Name (alt text)', 'field_type' => 'text'],
                            ['field_name' => 'logo', 'field_label' => 'Logo (square, e.g. 120x120)', 'field_type' => 'file'],
                        ],
                    ],
                    ['name' => 'section_id', 'label' => 'Section ID (default: hero-clients)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 6: HERO V6 (isearch-components hero/hero-v6.html)
            // Blade: frontend/pages/sections/hero-v6-section.blade.php
            // ============================================================
            [
                'name'       => 'Hero v6 – Social Proof Hero with Rating Pills & Two Buttons',
                'slug'       => 'hero-v6-section',
                'categories' => ['Hero', 'Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (- hides it)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading (H1) - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description (- hides it)', 'type' => 'textarea'],
                    [
                        'name'       => 'stats',
                        'label'      => 'Proof Pills (hidden on mobile)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'icon', 'field_label' => 'Icon: "stars" for 5 gold stars, or an icon id (e.g. shield-check-stroke-rounded)', 'field_type' => 'text'],
                            ['field_name' => 'icon_color', 'field_label' => 'Icon Colour (optional, e.g. #059669)', 'field_type' => 'text'],
                            ['field_name' => 'value', 'field_label' => 'Bold Value (e.g. 4.9 / 5.0)', 'field_type' => 'text'],
                            ['field_name' => 'label', 'field_label' => 'Label (e.g. Average Rating)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'primary_btn_text', 'label' => 'Primary Button Text (e.g. Browse All Reviews - "-" hides it)', 'type' => 'text'],
                    ['name' => 'primary_btn_link', 'label' => 'Primary Button Link (default: #wall-of-love ' . $buttonLinkHelp . ')', 'type' => 'text'],
                    ['name' => 'secondary_btn_text', 'label' => 'Secondary Button Text (e.g. Claim Free Audit - "-" hides it)', 'type' => 'text'],
                    ['name' => 'secondary_btn_link', 'label' => 'Secondary Button Link (default: # = enquiry popup)', 'type' => 'text'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: hero-testimonials)', 'type' => 'text'],
                ],
            ],

        ];
    }
}
