<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionTemplate;
use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class SitemapPageSeeder extends Seeder
{
    use SeedsSectionTemplates;

    /** URL of the page: /site-map.html (the footer's "Site Map" link) */
    public const PAGE_SLUG = 'site-map';

    /**
     * Sitemap page (isearch-components template/sitemap.html):
     *   1. registers its sections in the page builder
     *        - sitemap-v1-section     hero + quick-jump tabs + categorized links
     *        - breadcrumb-v1-section  Home > Sitemap (Schema.org BreadcrumbList)
     *        - cta-banner-v1-section  conversion banner
     *      (header and footer come from the site layout)
     *   2. creates the "Sitemap" page with those sections, filled with the
     *      original copy (config/sitemap_page.php) so it can be edited in
     *      Admin > Pages.
     *
     * Safe to run again: fields are updated, but an existing Sitemap page and
     * what the admin changed on it are left alone.
     *
     * Run: php artisan db:seed --class=SitemapPageSeeder
     * (the 2026_10_26_100000_add_sitemap_page migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
        $this->seedPage();
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: SITEMAP V1 SECTION
            // Blade: frontend/pages/sections/sitemap-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Sitemap – All Pages Directory with Category Tabs (Sitemap)',
                'slug'       => 'sitemap-v1-section',
                'categories' => ['Content & Process', 'Hero'],
                'fields'     => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. iSearch Architecture &amp; Navigation Index)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading (H1) - highlight in <span class="gradient-text-ai">...</span>',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'categories',
                        'label'      => 'Categories (each one gets a quick-jump tab and a block of links)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Category Title (e.g. Search Engine Optimization (SEO))', 'field_type' => 'text'],
                            ['field_name' => 'tab_label', 'field_label' => 'Tab Label (short, e.g. SEO Services - default: the title)', 'field_type' => 'text'],
                            ['field_name' => 'section_id', 'field_label' => 'Anchor ID for the tab (e.g. seo-services, no spaces)', 'field_type' => 'text'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. global-search-stroke-rounded)', 'field_type' => 'text'],
                            ['field_name' => 'links', 'field_label' => 'Links (one per line: Title | /url  or  Title | /url | Tag)', 'field_type' => 'textarea'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 2: BREADCRUMB V1 SECTION
            // Blade: frontend/pages/sections/breadcrumb-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Breadcrumb – Editable Trail: Home › Current Page',
                'slug'       => 'breadcrumb-v1-section',
                'categories' => ['Common', 'SEO & Technical'],
                'fields'     => [
                    [
                        'name'       => 'items',
                        'label'      => 'Parent Links (default: Home)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Label (e.g. SEO Services)', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'Link (e.g. /search-engine-optimization/seo-services.html)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'current_label',
                        'label' => 'Current Page Label (default: the page name)',
                        'type'  => 'text',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 3: CTA BANNER V1 SECTION
            // Blade: frontend/pages/sections/cta-banner-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'CTA – Image Banner with Free Quote Button (Sitemap)',
                'slug'       => 'cta-banner-v1-section',
                'categories' => ['Forms & CTA', 'Common'],
                'fields'     => [
                    [
                        'name'  => 'heading',
                        'label' => 'Heading - highlight in <span class="ac">...</span>',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text (e.g. Get Your Free Quote)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'bg_image',
                        'label' => 'Background Image (default: contact-bg.webp)',
                        'type'  => 'file',
                    ],
                    [
                        'name'  => 'section_id',
                        'label' => 'Section ID (default: cta-banner)',
                        'type'  => 'text',
                    ],
                ],
            ],

        ];
    }

    /** The Sitemap page with its sections in the order of template/sitemap.html */
    private function seedPage(): void
    {
        $page = Page::firstOrNew(['slug' => self::PAGE_SLUG]);

        if ($page->exists) {
            $this->command?->info('Sitemap page already exists (/' . self::PAGE_SLUG . ') -- left unchanged');
            return;
        }

        $page->fill([
            'name'             => 'Sitemap',
            'is_active'        => 1,
            'meta_title'       => 'Sitemap & Site Architecture Directory | iSearch Solution',
            'meta_description' => 'Comprehensive HTML sitemap and directory of iSearch Solution Pvt. Ltd. Access all organic search capabilities, web design, mobile engineering, proprietary ERP products, and corporate resources.',
        ])->save();

        $defaults = config('sitemap_page');

        $sections = [
            'sitemap-v1-section' => [
                'badge'       => $defaults['badge'],
                'heading'     => $defaults['heading'],
                'description' => $defaults['description'],
                'categories'  => $defaults['categories'],
            ],
            'breadcrumb-v1-section' => [
                'items'         => [['label' => 'Home', 'link' => '/']],
                'current_label' => 'Sitemap',
            ],
            'cta-banner-v1-section' => [
                'heading'     => 'Ready to Grow <span class="ac">Your Online Visibility?</span>',
                'description' => 'Your competitors are already earning valuable mentions. Don\'t let your website stay invisible.',
                'btn_text'    => 'Get Your Free Quote',
                'btn_link'    => '',
                'bg_image'    => '',
                'section_id'  => 'cta-banner',
            ],
        ];

        foreach ($sections as $slug => $data) {
            PageSection::create([
                'page_id'             => $page->id,
                'section_template_id' => SectionTemplate::where('slug', $slug)->value('id'),
                'section_data'        => $data,
            ]);
        }

        $this->command?->info('Created Sitemap page: /' . self::PAGE_SLUG . '.html (' . count($sections) . ' sections)');
    }
}
