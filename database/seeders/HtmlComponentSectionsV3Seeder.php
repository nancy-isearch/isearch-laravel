<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsV3Seeder extends Seeder
{
    use SeedsSectionTemplates;

    /**
     * Third batch of static HTML components converted into page-builder
     * sections (Industry / Healthcare pages) with their dynamic fields.
     * Blade files: frontend/pages/sections/*-section.blade.php
     *
     * Every field is optional: an empty field falls back to the original
     * copy from the HTML component.
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsV3Seeder
     * (the 2026_10_13_100000_add_html_component_sections_v3 migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: EXPERTISE SECTORS V1 SECTION (image + tags industry cards)
            // Blade: frontend/pages/sections/expertise-sectors-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'Industries – Sector Cards with Tags',
                'slug'     => 'expertise-sectors-v1-section',
                'categories' => ['Services & Solutions', 'Social Proof & Trust'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Expertise Across Sectors)',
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
                        'name'  => 'link_text',
                        'label' => 'Card Link Text (e.g. Explore Solutions)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'sectors',
                        'label'      => 'Industry Cards (2 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Industry Name', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'image', 'field_label' => 'Card Image (square, 1000 x 1000)', 'field_type' => 'file'],
                            ['field_name' => 'tags', 'field_label' => 'Specialization Tags (one per line)', 'field_type' => 'textarea'],
                            ['field_name' => 'link', 'field_label' => 'Card Link (empty = no link)', 'field_type' => 'text'],
                            ['field_name' => 'theme', 'field_label' => 'Link Colour: ecommerce, healthcare, saas, finance, education or realestate', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 2: INDUSTRY SOLUTIONS V1 SECTION (numbered 9-card services grid)
            // Blade: frontend/pages/sections/industry-solutions-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'Services – Numbered Cards Grid (Healthcare)',
                'slug'     => 'industry-solutions-v1-section',
                'categories' => ['Services & Solutions'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Healthcare Solutions)',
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
                        'name'  => 'link_text',
                        'label' => 'Card Link Text (e.g. Learn More)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'services',
                        'label'      => 'Service Cards (numbered automatically)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. search-01-stroke-rounded)', 'field_type' => 'text'],
                            ['field_name' => 'color', 'field_label' => 'Icon Colour: blue, coral, amber, violet, teal or green', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'Card Link (empty = no link)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 3: WHY CHOOSE US V3 SECTION (numbered editorial grid)
            // Blade: frontend/pages/sections/why-choose-us-v3-section.blade.php
            // ============================================================
            [
                'name'     => 'Why Choose Us – Numbered Grid (Healthcare)',
                'slug'     => 'why-choose-us-v3-section',
                'categories' => ['Content & Process', 'Social Proof & Trust'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Why iSearch Solution)',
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
                        'name'       => 'items',
                        'label'      => 'Reasons (numbered 01, 02 ... automatically)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Title (bold part in <strong>...</strong>)', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 4: WHY IT MATTERS V1 SECTION (heading + CTA with 2x2 cards)
            // Blade: frontend/pages/sections/why-it-matters-v1-section.blade.php
            // ============================================================
            [
                'name'     => 'Why It Matters – Cards with Button',
                'slug'     => 'why-it-matters-v1-section',
                'categories' => ['Content & Process'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Why It Matters)',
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
                        'name'  => 'btn_text',
                        'label' => 'Button Text (e.g. Get Started)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'featured_card',
                        'label' => 'Highlighted (blue) Card Number (default 1)',
                        'type'  => 'number',
                    ],
                    [
                        'name'       => 'cards',
                        'label'      => 'Cards (2 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. user-group-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 5: WHY IT MATTERS V2 SECTION (sticky heading + tagged item list)
            // Blade: frontend/pages/sections/why-it-matters-v2-section.blade.php
            // ============================================================
            [
                'name'     => 'Why It Matters – Tagged List (Healthcare)',
                'slug'     => 'why-it-matters-v2-section',
                'categories' => ['Content & Process'],
                'fields'   => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Why It Matters)',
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
                        'name'  => 'btn_text',
                        'label' => 'Button Text (e.g. Get Started)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'item_btn_text',
                        'label' => 'Item Button Text (e.g. View Impact)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'items',
                        'label'      => 'Items',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'tag', 'field_label' => 'Tag Badge (e.g. Compliance & Trust)', 'field_type' => 'text'],
                            ['field_name' => 'tag_color', 'field_label' => 'Tag Colour: cyan, danger, success, purple, primary or warning', 'field_type' => 'text'],
                            ['field_name' => 'meta', 'field_label' => 'Meta Text (e.g. HIPAA • E-E-A-T Standard)', 'field_type' => 'text'],
                            ['field_name' => 'title', 'field_label' => 'Item Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Item Description', 'field_type' => 'textarea'],
                            ['field_name' => 'link', 'field_label' => 'Item Button Link (empty = no button, e.g. #all-services-grid)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

        ];
    }
}
