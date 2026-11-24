<?php

namespace Database\Seeders;

use App\Models\SectionField;
use App\Models\SectionTemplate;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsSeeder extends Seeder
{
    /**
     * Static HTML components ko page-builder sections bana kar unke
     * dynamic fields seed karta hai.
     * Blade files: frontend/pages/sections/*.blade.php
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsSeeder
     * (the 2026_10_07_100000_add_html_component_sections migration also runs it)
     */
    public function run(): void
    {
        $sectionsToCreate = [

            // ============================================================
            // SECTION 1: HERO V2 SECTION (Diagonal Split CMS Showcase)
            // Blade: frontend/pages/sections/hero-v2-section.blade.php
            // Right-side CMS mockup is fixed design; left side is editable.
            // ============================================================
            [
                'name' => 'Hero – CMS Dashboard Showcase (CMS)',
                'slug' => 'hero-v2-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. CMS Development & Management)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading (H1) - first line, <br /> allowed',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'heading_highlight',
                        'label' => 'Heading Highlight - second line (e.g. Scale Your Content.)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Hero Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'primary_btn_text',
                        'label' => 'Primary Button Text (e.g. Get Free CMS Audit)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'primary_btn_link',
                        'label' => 'Primary Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_text',
                        'label' => 'Secondary Button Text (e.g. Explore Services)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_link',
                        'label' => 'Secondary Button Link (e.g. #services)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'trust_text',
                        'label' => 'Trust Text (e.g. <strong>200+ websites</strong> powered by our CMS solutions.)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'trust_avatars',
                        'label'      => 'Trust Avatars (small round photos)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'image', 'field_label' => 'Avatar Image', 'field_type' => 'file'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 2: LINK BUILDING PROCESS V1 SECTION
            // Blade: frontend/pages/sections/link-building-process-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Process – Numbered Steps (Link Building)',
                'slug' => 'link-building-process-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. How It Works)',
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
                        'label'      => 'Process Steps (2 to 8, numbered automatically)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Step Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Step Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. link-01-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 3: LINK BUILDING SERVICES V1 SECTION
            // Blade: frontend/pages/sections/link-building-services-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Services – Icon Cards (Link Building)',
                'slug' => 'link-building-services-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Our Link Building Services)',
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
                        'name'       => 'services',
                        'label'      => 'Service Cards (3 per row)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. link-01-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 4: TICKER V1 SECTION (Scrolling marquee strip)
            // Blade: frontend/pages/sections/ticker-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Ticker – Scrolling Keywords Strip',
                'slug' => 'ticker-v1-section',
                'fields' => [
                    [
                        'name'       => 'items',
                        'label'      => 'Scrolling Items',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'text', 'field_label' => 'Item Text (e.g. Guest Post Outreach)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'theme',
                        'label' => 'Theme: light (default), white or dark',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'speed',
                        'label' => 'Scroll Speed in seconds (default 60, lower = faster)',
                        'type'  => 'number',
                    ],
                ],
            ],

        ];

        // ---------------------------------------------------------------
        // Loop: Har section create karo aur uske fields seed karo
        // ---------------------------------------------------------------
        foreach ($sectionsToCreate as $data) {

            // New sections get their category from the name (Hero, Services ...);
            // a category the admin already chose is kept.
            // Name only on first create - a name the admin changed later is kept
            $section = SectionTemplate::firstOrCreate(
                ['slug' => $data['slug']],
                ['name' => $data['name']]
            );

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

            $this->command?->info("Seeded: [{$data['slug']}] -- " . count($data['fields']) . " fields");
        }

        $this->command?->info('Done! Total sections seeded: ' . count($sectionsToCreate));
    }
}
