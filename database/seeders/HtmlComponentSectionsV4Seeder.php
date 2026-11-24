<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class HtmlComponentSectionsV4Seeder extends Seeder
{
    use SeedsSectionTemplates;

    /**
     * Fourth batch of static HTML components converted into page-builder
     * sections, with their dynamic fields and categories.
     * Blade files: frontend/pages/sections/*-section.blade.php
     *
     * Every field is optional: an empty field falls back to the original
     * copy from the HTML component.
     *
     * Run: php artisan db:seed --class=HtmlComponentSectionsV4Seeder
     * (the 2026_10_15_100000_add_html_component_sections_v4 migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: COMING SOON V1 SECTION (hero with animated vector background)
            // Blade: frontend/pages/sections/coming-soon-v1-section.blade.php
            // The background circles / orbiting dots are a fixed design.
            // ============================================================
            [
                'name'       => 'Hero – Coming Soon with Notify Form',
                'slug'       => 'coming-soon-v1-section',
                'categories' => ['Hero', 'Forms & CTA'],
                'fields'     => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Coming Soon)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading (H1) - <br> allowed, highlight in <span class="cs-title-accent">...</span>',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'service_type',
                        'label' => 'Service Name for Google (schema, e.g. Pharma Digital Marketing Services)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'primary_btn_text',
                        'label' => 'Primary Button Text (e.g. Get Notified)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'primary_btn_link',
                        'label' => 'Primary Button Link (leave empty to open the "Get Notified" form below)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'name_placeholder',
                        'label' => 'Notify Form - Name Placeholder (e.g. Full name*)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'mobile_placeholder',
                        'label' => 'Notify Form - Phone Placeholder (e.g. Phone number*)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'email_placeholder',
                        'label' => 'Notify Form - Email Placeholder (e.g. Corporate email*)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'submit_btn_text',
                        'label' => 'Notify Form - Submit Button Text (e.g. Notify Me)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'success_message',
                        'label' => 'Notify Form - Message after submit',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'form_label',
                        'label' => 'Notify Form - Name shown in Admin > Enquiries (default: Coming Soon Notify - <service>)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'form_requirement',
                        'label' => 'Notify Form - Requirement saved with each lead (default: Wants to be notified when <service> launches.)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'secondary_btn_text',
                        'label' => 'Secondary Button Text (e.g. Explore Other Services)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'secondary_btn_link',
                        'label' => 'Secondary Button Link (default: home page)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'trust_items',
                        'label'      => 'Bottom Trust Items',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'text', 'field_label' => 'Text (e.g. Trusted Expertise)', 'field_type' => 'text'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. user-multiple-02-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

        ];
    }
}
