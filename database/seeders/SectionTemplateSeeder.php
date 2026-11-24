<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SectionField;
use App\Models\SectionTemplate;

class SectionTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [

            [
                'name' => 'Breadcrumb – Fixed Trail: Home › SEO Services › Enterprise SEO (not editable)',
                'slug' => 'breadcrumb'
            ],

            [
                'name' => 'CTA',
                'slug' => 'cta',
                // Keys read by frontend/pages/sections/cta.blade.php
                'fields' => [
                    ['field_name' => 'heading', 'field_label' => 'Heading', 'field_type' => 'textarea'],
                    ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                    ['field_name' => 'btn_text', 'field_label' => 'Button Text', 'field_type' => 'text'],
                    ['field_name' => 'btn_link', 'field_label' => 'Button Link', 'field_type' => 'text'],
                ],
            ],

            [
                'name' => 'FAQ – Classic Accordion',
                'slug' => 'faq'
                // fields: FaqSectionFieldSeeder
            ],

            [
                'name' => 'Testimonial',
                'slug' => 'testimonial'
            ],

            [
                'name' => 'Footer',
                'slug' => 'footer'
            ],

        ];

        foreach ($sections as $data) {
            // Safe to run again: existing sections (and the category the admin chose) are kept
            $section = SectionTemplate::firstOrCreate(
                ['slug' => $data['slug']],
                ['name' => $data['name']]
            );

            foreach ($data['fields'] ?? [] as $index => $field) {
                SectionField::updateOrCreate(
                    [
                        'section_template_id' => $section->id,
                        'field_name'          => $field['field_name'],
                    ],
                    $field + ['is_required' => 0, 'sort_order' => $index]
                );
            }
        }
    }
}
