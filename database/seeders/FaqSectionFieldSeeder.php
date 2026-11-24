<?php

namespace Database\Seeders;

use App\Models\SectionField;
use App\Models\SectionTemplate;
use Illuminate\Database\Seeder;

class FaqSectionFieldSeeder extends Seeder
{
    /**
     * Fields of the old "FAQ" section (slug faq, blade frontend/pages/sections/faq.blade.php).
     * Looked up by slug: a fixed id pointed at a different section on fresh databases.
     */
    public function run(): void
    {
        $faqTemplate = SectionTemplate::where('slug', 'faq')->first();

        if (! $faqTemplate) {
            $this->command?->warn('FAQ section template (slug "faq") not found - run SectionTemplateSeeder first.');

            return;
        }

        $fields = [
            [
                'field_name'  => 'faq_title',
                'field_label' => 'FAQ Title',
                'field_type'  => 'text',
                'is_required' => 1,
                'sub_fields'  => null,
            ],
            [
                'field_name'  => 'faq_subtitle',
                'field_label' => 'FAQ Subtitle',
                'field_type'  => 'textarea',
                'is_required' => 0,
                'sub_fields'  => null,
            ],
            [
                'field_name'  => 'faqs',
                'field_label' => 'FAQs',
                'field_type'  => 'repeater',
                'is_required' => 0,
                'sub_fields'  => [
                    ['field_name' => 'question', 'field_label' => 'Question', 'field_type' => 'text'],
                    ['field_name' => 'answer', 'field_label' => 'Answer', 'field_type' => 'textarea'],
                ],
            ],
        ];

        foreach ($fields as $index => $field) {
            SectionField::updateOrCreate(
                [
                    'section_template_id' => $faqTemplate->id,
                    'field_name'          => $field['field_name'],
                ],
                $field + ['sort_order' => $index + 1]
            );
        }
    }
}
