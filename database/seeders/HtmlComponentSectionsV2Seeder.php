<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsV2Seeder extends Seeder
{
    use SeedsSectionTemplates;

    /**
     * Second batch of static HTML components converted into page-builder
     * sections (CMS / GEO / Link Building pages) with their dynamic fields.
     * Blade files: frontend/pages/sections/*-section.blade.php
     *
     * Every field is optional: an empty field falls back to the original
     * copy from the HTML component.
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsV2Seeder
     * (the 2026_10_08_100000_add_html_component_sections_v2 migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: CMS PLATFORMS V1 SECTION (3-column platform cards)
            // Blade: frontend/pages/sections/cms-platforms-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'Services – Platform Cards with Tags (CMS)',
                'slug'     => 'cms-platforms-v1-section',
                'categories' => ['Services & Solutions'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. CMS Platforms)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'platforms',
                        'label'      => 'Platform Cards (3 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Platform Name (e.g. WordPress)', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. wordpress-stroke-rounded, shopify-stroke-rounded, drupal-icon, joomla-brands-solid, adobe-commerce)', 'field_type' => 'text'],
                            ['field_name' => 'color', 'field_label' => 'Accent Colour hex (e.g. #21759b, empty = brand blue)', 'field_type' => 'text'],
                            ['field_name' => 'badge', 'field_label' => 'Corner Badge (optional, e.g. Most Popular)', 'field_type' => 'text'],
                            ['field_name' => 'tags', 'field_label' => 'Capability Tags (one per line)', 'field_type' => 'textarea'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 2: GEO OVERVIEW V1 SECTION (sticky image + read more)
            // Blade: frontend/pages/sections/geo-overview-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'GEO – Intro with Image & Read More',
                'slug'     => 'geo-overview-v1-section',
                'categories' => ['SEO & Technical', 'Content & Process'],
                'fields'   => [
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Paragraph',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'read_more_text',
                        'label' => 'Read More Text (shown after clicking "Read More")',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'image',
                        'label' => 'Side Image (800 x 480)',
                        'type'  => 'file',
                    ],
                    [
                        'name'  => 'image_alt',
                        'label' => 'Image Alt Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'primary_btn_text',
                        'label' => 'Primary Button Text (e.g. Get Free SEO Audit)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'primary_btn_link',
                        'label' => 'Primary Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_text',
                        'label' => 'Secondary Button Text (e.g. Explore Solutions)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_link',
                        'label' => 'Secondary Button Link (e.g. #geo-solutions)',
                        'type'  => 'text',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 3: GEO SOLUTIONS V1 SECTION (sticky sidebar + checklist cards)
            // Blade: frontend/pages/sections/geo-solutions-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'GEO – Solutions Checklist Cards',
                'slug'     => 'geo-solutions-v1-section',
                'categories' => ['Services & Solutions', 'SEO & Technical'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Solutions)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Sidebar Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'primary_btn_text',
                        'label' => 'Primary Button Text (e.g. Get Free SEO Audit)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'primary_btn_link',
                        'label' => 'Primary Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_text',
                        'label' => 'Secondary Button Text (e.g. Talk to SEO Expert)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_link',
                        'label' => 'Secondary Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'card_icon',
                        'label' => 'Card Icon Image for all cards (40 x 40, default sparkle icon)',
                        'type'  => 'file',
                    ],
                    [
                        'name'       => 'solutions',
                        'label'      => 'Solution Cards (2 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'points', 'field_label' => 'Checklist Points (one per line)', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Card Icon Image (optional, overrides the common icon)', 'field_type' => 'file'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 4: GEO STRATEGY V1 SECTION (dark 6-step process grid)
            // Blade: frontend/pages/sections/geo-strategy-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'GEO – 6-Step Strategy (Dark)',
                'slug'     => 'geo-strategy-v1-section',
                'categories' => ['Content & Process', 'SEO & Technical'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Proven AI Growth Framework)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'steps',
                        'label'      => 'Strategy Steps (3 per row, arrows added automatically)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Step Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Step Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. artificial-intelligence-04-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 5: INDUSTRIES V1 SECTION (image card carousel)
            // Blade: frontend/pages/sections/industries-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'Industries – Image Card Carousel',
                'slug'     => 'industries-v1-section',
                'categories' => ['Services & Solutions', 'Social Proof & Trust'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Who We Help)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'industries',
                        'label'      => 'Industry Cards (carousel slides)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Industry Name', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'image', 'field_label' => 'Card Image (360 x 380)', 'field_type' => 'file'],
                            ['field_name' => 'link', 'field_label' => 'Card Link (optional)', 'field_type' => 'url'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 6: WHY CHOOSE US GEO V1 SECTION (background image + pill features)
            // Blade: frontend/pages/sections/why-choose-us-geo-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'Why Choose Us – Background Image with Pills (GEO)',
                'slug'     => 'why-choose-us-geo-v1-section',
                'categories' => ['Content & Process', 'SEO & Technical'],
                'fields'   => [
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'background_image',
                        'label' => 'Background Image (desktop only, keep the right half light; empty = plain full-width layout)',
                        'type'  => 'file',
                    ],
                    [
                        'name'       => 'features',
                        'label'      => 'Feature Pills (2 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'text', 'field_label' => 'Feature Text', 'field_type' => 'text'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. user-search-01-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text (e.g. Get Free SEO Audit)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 7: WHY CHOOSE US V2 SECTION (sticky image + feature list)
            // Blade: frontend/pages/sections/why-choose-us-v2-section.blade.php
            // ============================================================
            [
                'name'     => 'Why Choose Us – Image with Feature List (Link Building)',
                'slug'     => 'why-choose-us-v2-section',
                'categories' => ['Content & Process', 'SEO & Technical'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Why Choose Us?)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading (wrap highlight in <span class="ac">...</span>)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'image',
                        'label' => 'Side Image (800 x 600)',
                        'type'  => 'file',
                    ],
                    [
                        'name'  => 'image_alt',
                        'label' => 'Image Alt Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'stat_number',
                        'label' => 'Floating Badge Number (e.g. 15+)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'stat_label',
                        'label' => 'Floating Badge Label (e.g. Years of Excellence)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'features',
                        'label'      => 'Feature List',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Feature Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Feature Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (optional, default tick-01-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

        ];
    }
}
