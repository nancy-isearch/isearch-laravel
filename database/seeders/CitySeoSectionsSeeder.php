<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SectionTemplate;
use App\Models\SectionField;

class CitySeoSectionsSeeder extends Seeder
{
    /**
     * City-SEO page ke sare section templates aur unke
     * dynamic fields seed karta hai.
     * Blade files: frontend/pages/sections/*.blade.php
     */
    public function run(): void
    {
        $sectionsToCreate = [

            // ============================================================
            // SECTION 1: HERO SECTION
            // Blade: frontend/pages/sections/hero-section.blade.php
            // ============================================================
            [
                'name' => 'Hero – Banner with Enquiry Form (City SEO)',
                'slug' => 'hero-section',
                'fields' => [
                    [
                        'name'  => 'badge_text',
                        'label' => 'Badge Text (e.g. Delhi’s Top SEO Agency)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading (H1)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Hero Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'primary_btn_text',
                        'label' => 'Primary Button Text (e.g. Get Free SEO Audit)',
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
                        'name'       => 'stats',
                        'label'      => 'Hero Stats Counter',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'value', 'field_label' => 'Stat Value (e.g. 200+)', 'field_type' => 'text'],
                            ['field_name' => 'label', 'field_label' => 'Stat Label (e.g. Happy Clients)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'       => 'pills_list',
                        'label'      => 'Bottom Scrolling Pills / Marquee',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'pill_text', 'field_label' => 'Pill Text (e.g. 100% White Hat SEO)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'form_label',
                        'label' => 'Form Name in Admin > Enquiries (default: Hero Section Form)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'name_placeholder',
                        'label' => 'Form - Name Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'mobile_placeholder',
                        'label' => 'Form - Phone Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'email_placeholder',
                        'label' => 'Form - Email Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'company_placeholder',
                        'label' => 'Form - Company Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'message_placeholder',
                        'label' => 'Form - Message Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'submit_btn_text',
                        'label' => 'Form - Submit Button Text (e.g. Enquire Now)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'privacy_note',
                        'label' => 'Form - Note under the button',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'success_message',
                        'label' => 'Form - Message after submit',
                        'type'  => 'textarea',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 2: DIGITAL SPACE / WHY US
            // Blade: frontend/pages/sections/digital-space-section.blade.php
            // ============================================================
            [
                'name' => 'SEO – Image with Benefits List (City SEO)',
                'slug' => 'digital-space-section',
                'category' => 'Content & Process',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'side_image',
                        'label' => 'Side Image',
                        'type'  => 'file',
                    ],
                    [
                        'name'       => 'steps_list',
                        'label'      => 'Strategy / Feature Points (List)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'step_title', 'field_label' => 'Point Title', 'field_type' => 'text'],
                            ['field_name' => 'step_description', 'field_label' => 'Point Description', 'field_type' => 'textarea'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 3: SEO PROCESS / RANKING
            // Blade: frontend/pages/sections/seo-process-ranking-section.blade.php
            // ============================================================
            [
                'name' => 'SEO – Services Icon Grid (Higher Rankings)',
                'slug' => 'seo-process-ranking-section',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'process_cards',
                        'label'      => 'Process Cards (6 Steps)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'card_title', 'field_label' => 'Card Title (e.g. Technical SEO)', 'field_type' => 'text'],
                            ['field_name' => 'card_description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'card_icon', 'field_label' => 'Icon Symbol ID (e.g. search-01-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 4: WHY CHOOSE ISEARCH
            // Blade: frontend/pages/sections/why-choose-isearch-section.blade.php
            // ============================================================
            [
                'name' => 'Why Choose Us – Icon Cards with Button (City SEO)',
                'slug' => 'why-choose-isearch-section',
                'category' => 'Content & Process',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Subtitle / Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text (e.g. Talk to SEO Expert)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link (leave empty to open the enquiry popup)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'cards',
                        'label'      => 'Why Choose Grid Cards',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'card_title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'card_description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'card_icon', 'field_label' => 'Icon Symbol ID (e.g. target-02-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 5: SEO SERVICES / TECHNIQUES SLIDER
            // Blade: frontend/pages/sections/seo-services-section.blade.php
            // ============================================================
            [
                'name' => 'SEO – Techniques Card Slider',
                'slug' => 'seo-services-section',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Section Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'service_cards',
                        'label'      => 'Slider Service Cards',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'service_title', 'field_label' => 'Service Title (e.g. SEO Process)', 'field_type' => 'text'],
                            ['field_name' => 'service_link', 'field_label' => 'Anchor / Target Link', 'field_type' => 'text'],
                            ['field_name' => 'service_link_text', 'field_label' => 'Link Text (e.g. Learn more →)', 'field_type' => 'text'],
                            ['field_name' => 'service_icon', 'field_label' => 'Icon Symbol ID', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 6: SEO DUAL SECTION
            // Blade: frontend/pages/sections/seo-dual-section.blade.php
            // ============================================================
            [
                'name' => 'SEO – Two Blocks with Illustrations (City SEO)',
                'slug' => 'seo-dual-section',
                'fields' => [
                    [
                        'name'  => 'left_heading',
                        'label' => 'Left Column Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'left_description',
                        'label' => 'Left Column Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'right_heading',
                        'label' => 'Right Column Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'right_description',
                        'label' => 'Right Column Description',
                        'type'  => 'textarea',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 7: FAQ SECTION
            // Blade: frontend/pages/sections/faq.blade.php
            // ============================================================
            [
                'name' => 'FAQ – Modern Accordion',
                'slug' => 'faq-section',
                'fields' => [
                    [
                        'name'  => 'faq_title',
                        'label' => 'FAQ Heading',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'faq_subtitle',
                        'label' => 'FAQ Subtitle',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'faqs',
                        'label'      => 'FAQs List',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'question', 'field_label' => 'Question', 'field_type' => 'text'],
                            ['field_name' => 'answer', 'field_label' => 'Answer', 'field_type' => 'textarea'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 8: TESTIMONIAL SECTION
            // Blade: frontend/pages/sections/testimonial.blade.php
            // ============================================================
            [
                'name' => 'Trust – Client Testimonials Slider',
                'slug' => 'testimonial-section',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'illustration',
                        'label' => 'Illustration Image',
                        'type'  => 'file',
                    ],
                    [
                        'name'       => 'testimonials',
                        'label'      => 'Testimonials',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'quote', 'field_label' => 'Quote', 'field_type' => 'textarea'],
                            ['field_name' => 'author_name', 'field_label' => 'Author Name', 'field_type' => 'text'],
                            ['field_name' => 'author_role', 'field_label' => 'Author Role', 'field_type' => 'text'],
                            ['field_name' => 'brand_logo', 'field_label' => 'Brand Logo Icon / Image', 'field_type' => 'file'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 9: TECHNICAL SEO DETAILS
            // Blade: frontend/pages/sections/technical-seo-details-blade.php
            // ============================================================
            [
                'name' => 'SEO – Detail Tabs (Technical SEO)',
                'slug' => 'technical-seo-details-section',
                'fields' => [
                    [
                        'name'       => 'tabs_list',
                        'label'      => 'Tabs List',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'tab_title', 'field_label' => 'Tab Title', 'field_type' => 'text'],
                            ['field_name' => 'tab_heading', 'field_label' => 'Tab Content Heading', 'field_type' => 'text'],
                            ['field_name' => 'tab_content', 'field_label' => 'Tab Content', 'field_type' => 'textarea'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 10: CTA SECTION
            // Blade: frontend/pages/sections/cta.blade.php
            // ============================================================
            [
                'name' => 'CTA – Blue Banner with Button',
                'slug' => 'cta-section',
                'category' => 'Forms & CTA',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link',
                        'type'  => 'text',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 11: BLOG SECTION
            // Blade: frontend/pages/sections/blog.blade.php
            // ============================================================
            [
                'name' => 'Blog – Latest Posts',
                'slug' => 'blog-section',
                'fields' => [
                    [
                        'name'  => 'heading',
                        'label' => 'Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'blogs',
                        'label'      => 'Blogs',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Title', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'Link', 'field_type' => 'text'],
                            ['field_name' => 'image', 'field_label' => 'Image', 'field_type' => 'file'],
                            ['field_name' => 'excerpt', 'field_label' => 'Excerpt', 'field_type' => 'textarea'],
                            ['field_name' => 'author_name', 'field_label' => 'Author Name', 'field_type' => 'text'],
                            ['field_name' => 'author_avatar', 'field_label' => 'Author Avatar', 'field_type' => 'file'],
                            ['field_name' => 'date', 'field_label' => 'Date & Read Time (e.g. Feb 26 • 4 min)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 12: HERO STOP CHASING SECTION
            // Blade: frontend/pages/sections/hero-stope-chase-section.blade.php
            // ============================================================
            [
                'name' => 'Hero – AI Search Banner with Enquiry Form (UK)',
                'slug' => 'hero-stope-chase-section',
                'fields' => [
                    [
                        'name'  => 'bg_image',
                        'label' => 'Background Image',
                        'type'  => 'file',
                    ],
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Next-Gen Search Intelligence)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading (H1)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Hero Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'features',
                        'label'      => 'Feature Cards',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Feature Label', 'field_type' => 'text'],
                            ['field_name' => 'icon', 'field_label' => 'Icon ID (e.g. file-text-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'form_label',
                        'label' => 'Form Name in Admin > Enquiries (default: Hero Stop Chasing Section)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'name_placeholder',
                        'label' => 'Form - Name Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'mobile_placeholder',
                        'label' => 'Form - Phone Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'email_placeholder',
                        'label' => 'Form - Email Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'url_placeholder',
                        'label' => 'Form - Website Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'service_placeholder',
                        'label' => 'Form - Service Dropdown Placeholder (e.g. Choose Services*)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'service_options',
                        'label' => 'Form - Service Options (one per line)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'message_placeholder',
                        'label' => 'Form - Message Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'submit_btn_text',
                        'label' => 'Form - Submit Button Text (e.g. Enquire Now)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'success_message',
                        'label' => 'Form - Message after submit',
                        'type'  => 'textarea',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 13: SERVICES GRID V1 SECTION
            // Blade: frontend/pages/sections/services-grid-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Services – AI SEO Services Cards',
                'slug' => 'services-grid-v1-section',
                'category' => 'Services & Solutions',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. SEO Agency UK)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'services',
                        'label'      => 'Service Cards',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Service Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                            ['field_name' => 'image', 'field_label' => 'Card Image', 'field_type' => 'file'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. sparkles-stroke-rounded)', 'field_type' => 'text'],
                            ['field_name' => 'link_text', 'field_label' => 'Link Text', 'field_type' => 'text'],
                            ['field_name' => 'link_url', 'field_label' => 'Link URL', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'hubs_label',
                        'label' => 'Hubs Label Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'hubs',
                        'label'      => 'Hub Cities List',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'name', 'field_label' => 'City Name', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 14: AI ORBIT V1 SECTION
            // Blade: frontend/pages/sections/ai-orbit-v1-section.blade.php
            // ============================================================
            [
                'name' => 'AI Search – Orbit of AI Platforms',
                'slug' => 'ai-orbit-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Future-Ready Search)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'lead_text',
                        'label' => 'Lead Text (First Paragraph)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'paragraph_2',
                        'label' => 'Second Paragraph',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'stat_number',
                        'label' => 'Stat Number (e.g. 80%)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'stat_strong',
                        'label' => 'Stat Highlighted Text (e.g. of Consumers read AI summaries)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'stat_span',
                        'label' => 'Stat Subtext',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'paragraph_3',
                        'label' => 'Third Paragraph (Below Stat)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'summary_box',
                        'label' => 'Summary Box Text',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link / URL',
                        'type'  => 'text',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 15: WHY CHOOSE US V1 SECTION
            // Blade: frontend/pages/sections/why-choose-us-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Why Choose Us – Feature Cards (Real Buyers)',
                'slug' => 'why-choose-us-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Why choose iSearchSolution?)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'btn_text',
                        'label' => 'Button Text (e.g. Book Strategy Call)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'btn_link',
                        'label' => 'Button Link (e.g. #audit-form)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'cards',
                        'label'      => 'Why Choose Us Cards',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. star-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 16: RANKING BARRIERS V1 SECTION
            // Blade: frontend/pages/sections/ranking-barriers-v1-section.blade.php
            // ============================================================
            [
                'name' => 'SEO – Ranking Problems with Stats',
                'slug' => 'ranking-barriers-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Hidden Ranking Barriers)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'bullets',
                        'label'      => 'Barrier Bullet Points',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'bullet_title', 'field_label' => 'Bold Title (e.g. You are using generic content:)', 'field_type' => 'text'],
                            ['field_name' => 'bullet_text', 'field_label' => 'Bullet Text', 'field_type' => 'textarea'],
                        ],
                    ],
                    [
                        'name'  => 'card_title',
                        'label' => 'Right Card Title (e.g. AI Overview)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'card_badge',
                        'label' => 'Right Card Badge (e.g. AI Search Trend)',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'stats',
                        'label'      => 'Right Card Stats',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Stat Label (e.g. Informational queries)', 'field_type' => 'text'],
                            ['field_name' => 'value', 'field_label' => 'Stat Value (e.g. 36%)', 'field_type' => 'text'],
                            ['field_name' => 'trend', 'field_label' => 'Trend Symbol (e.g. ↑)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'card_text',
                        'label' => 'Right Card Paragraph',
                        'type'  => 'textarea',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 17: OUR PRESENCE V1 SECTION
            // Blade: frontend/pages/sections/our-presence-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Locations – Our Presence in Cities',
                'slug' => 'our-presence-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Our Presence)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'cities',
                        'label'      => 'Cities List',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'name', 'field_label' => 'City Link Text (e.g. SEO Company in Delhi)', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'City Page URL', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 18: PROCESS TIMELINE V1 SECTION
            // Blade: frontend/pages/sections/process-timeline-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Process – Step Timeline with Image',
                'slug' => 'process-timeline-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. SEO Framework)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'steps',
                        'label'      => 'Timeline Steps (numbered automatically)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'step_meta', 'field_label' => 'Small Label (e.g. Discovery)', 'field_type' => 'text'],
                            ['field_name' => 'step_title', 'field_label' => 'Step Title (e.g. Stage 1: Discover and Discuss)', 'field_type' => 'text'],
                            ['field_name' => 'step_description', 'field_label' => 'Step Description', 'field_type' => 'textarea'],
                        ],
                    ],
                    [
                        'name'  => 'showcase_image',
                        'label' => 'Right Side Showcase Image',
                        'type'  => 'file',
                    ],
                    [
                        'name'  => 'showcase_alt',
                        'label' => 'Showcase Image Alt Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'badge_logo',
                        'label' => 'Rotating Badge Center Logo',
                        'type'  => 'file',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 19: STATS STRIP V1 SECTION
            // Blade: frontend/pages/sections/stats-strip-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Trust – Numbers Strip',
                'slug' => 'stats-strip-v1-section',
                'fields' => [
                    [
                        'name'       => 'stats',
                        'label'      => 'Statistics (up to 4 look best)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'value', 'field_label' => 'Stat Value (e.g. 800+)', 'field_type' => 'text'],
                            ['field_name' => 'label', 'field_label' => 'Stat Label (e.g. Trusted by Global Brands)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 20: TRUST STRIP V1 SECTION
            // Blade: frontend/pages/sections/trust-strip-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Trust – Google Partner & Client Logos Strip',
                'slug' => 'trust-strip-v1-section',
                'fields' => [
                    [
                        'name'  => 'partner_text',
                        'label' => 'Partner Text (e.g. Google Partner)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'reviews_text',
                        'label' => 'Reviews Text (e.g. ( 120+ Verified Reviews ))',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'logos',
                        'label'      => 'Client / Partner Logos (scrolling)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'image', 'field_label' => 'Logo Image', 'field_type' => 'file'],
                            ['field_name' => 'alt', 'field_label' => 'Logo Alt Text (e.g. Project Multi Pest)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

            // ============================================================
            // SECTION 21: AUDIT FORM V1 SECTION
            // Blade: frontend/pages/sections/audit-form-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Form – Free Audit Request',
                'slug' => 'audit-form-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Let’s connect)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'bullets',
                        'label'      => 'Bullet Points (HTML allowed, e.g. <strong>bold</strong>)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'text', 'field_label' => 'Bullet Text', 'field_type' => 'textarea'],
                        ],
                    ],
                    [
                        'name'  => 'image',
                        'label' => 'Left Side Image',
                        'type'  => 'file',
                    ],
                    [
                        'name'  => 'image_alt',
                        'label' => 'Image Alt Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'form_title',
                        'label' => 'Form Box Title',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'form_description',
                        'label' => 'Form Box Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'options',
                        'label'      => 'Package / Interest Dropdown Options',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'label', 'field_label' => 'Option Label (e.g. Starter SEO Plan (£350/mo))', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'submit_text',
                        'label' => 'Submit Button Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'privacy_note',
                        'label' => 'Note Below Button',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'form_label',
                        'label' => 'Form Name in Admin > Enquiries (default: Audit Form Section)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'name_placeholder',
                        'label' => 'Form - Name Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'mobile_placeholder',
                        'label' => 'Form - Phone Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'email_placeholder',
                        'label' => 'Form - Email Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'company_placeholder',
                        'label' => 'Form - Company Placeholder',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'form_requirement',
                        'label' => 'Form - Requirement saved with each lead (e.g. Requested a free SEO audit & strategy call.)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'success_message',
                        'label' => 'Form - Message after submit',
                        'type'  => 'textarea',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 22: CASE STUDIES V1 SECTION
            // Blade: frontend/pages/sections/case-studies-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Trust – Case Studies with Results',
                'slug' => 'case-studies-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Use Cases)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'cases',
                        'label'      => 'Case Study Cards',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'image', 'field_label' => 'Card Image', 'field_type' => 'file'],
                            ['field_name' => 'industry', 'field_label' => 'Industry (e.g. Travel & Tour Company)', 'field_type' => 'text'],
                            ['field_name' => 'title', 'field_label' => 'Card Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Card Description', 'field_type' => 'textarea'],
                            ['field_name' => 'metric_1_value', 'field_label' => 'Metric 1 Value (e.g. +289%)', 'field_type' => 'text'],
                            ['field_name' => 'metric_1_label', 'field_label' => 'Metric 1 Label', 'field_type' => 'text'],
                            ['field_name' => 'metric_2_value', 'field_label' => 'Metric 2 Value (e.g. -2.1s)', 'field_type' => 'text'],
                            ['field_name' => 'metric_2_label', 'field_label' => 'Metric 2 Label', 'field_type' => 'text'],
                            ['field_name' => 'link_text', 'field_label' => 'Link Text (e.g. View Strategy Blueprint)', 'field_type' => 'text'],
                            ['field_name' => 'link_url', 'field_label' => 'Link URL', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'bottom_title',
                        'label' => 'Bottom Bar Title',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'bottom_text',
                        'label' => 'Bottom Bar Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'bottom_btn_text',
                        'label' => 'Bottom Bar Button Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'bottom_btn_link',
                        'label' => 'Bottom Bar Button Link (e.g. #audit-form)',
                        'type'  => 'text',
                    ],
                ],
            ],

            // ============================================================
            // SECTION 23: PRICING TABLES V1 SECTION
            // Blade: frontend/pages/sections/pricing-tables-v1-section.blade.php
            // ============================================================
            [
                'name' => 'Pricing – Plan Cards',
                'slug' => 'pricing-tables-v1-section',
                'fields' => [
                    [
                        'name'  => 'badge',
                        'label' => 'Badge Text (e.g. Transparent Pricing)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'heading',
                        'label' => 'Main Heading',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'description',
                        'label' => 'Lead Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'       => 'plans',
                        'label'      => 'Pricing Plans (fill "Ribbon Text" to highlight a plan as featured)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'stage_badge', 'field_label' => 'Small Badge (e.g. Local & Emerging)', 'field_type' => 'text'],
                            ['field_name' => 'title', 'field_label' => 'Plan Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Plan Description', 'field_type' => 'textarea'],
                            ['field_name' => 'currency', 'field_label' => 'Currency Symbol (e.g. £)', 'field_type' => 'text'],
                            ['field_name' => 'price', 'field_label' => 'Price (e.g. 350)', 'field_type' => 'text'],
                            ['field_name' => 'period', 'field_label' => 'Period (e.g. / month)', 'field_type' => 'text'],
                            ['field_name' => 'callout', 'field_label' => 'Highlighted Callout (e.g. 14-Day Fast Onboarding Kickoff)', 'field_type' => 'text'],
                            ['field_name' => 'features', 'field_label' => 'Features (one per line, HTML allowed e.g. <strong>10 Keywords</strong> Managed)', 'field_type' => 'textarea'],
                            ['field_name' => 'btn_text', 'field_label' => 'Button Text', 'field_type' => 'text'],
                            ['field_name' => 'btn_link', 'field_label' => 'Button Link (e.g. #audit-form)', 'field_type' => 'text'],
                            ['field_name' => 'ribbon_text', 'field_label' => 'Ribbon Text (e.g. Most Popular • Best ROI) — marks plan as featured', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'  => 'combo_badge',
                        'label' => 'Combo Card Badge (e.g. Multi-Channel Growth Accelerator)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'combo_title',
                        'label' => 'Combo Card Title',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'combo_description',
                        'label' => 'Combo Card Description',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'combo_features',
                        'label' => 'Combo Features (one per line)',
                        'type'  => 'textarea',
                    ],
                    [
                        'name'  => 'combo_currency',
                        'label' => 'Combo Currency Symbol (e.g. £)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'combo_price',
                        'label' => 'Combo Price (e.g. 600)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'combo_period',
                        'label' => 'Combo Period (e.g. / month)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'combo_btn_text',
                        'label' => 'Combo Button Text',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'combo_btn_link',
                        'label' => 'Combo Button Link (e.g. #audit-form)',
                        'type'  => 'text',
                    ],
                    [
                        'name'  => 'addons_title',
                        'label' => 'Add-ons Box Title',
                        'type'  => 'text',
                    ],
                    [
                        'name'       => 'addons',
                        'label'      => 'Individual / Bolt-on Services',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Add-on Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Add-on Short Description', 'field_type' => 'text'],
                            ['field_name' => 'price', 'field_label' => 'Add-on Price (e.g. £200 /mo)', 'field_type' => 'text'],
                        ],
                    ],
                    [
                        'name'       => 'trust_items',
                        'label'      => 'Bottom Trust Points',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'text', 'field_label' => 'Trust Point Text', 'field_type' => 'text'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. shield-01-stroke-rounded)', 'field_type' => 'text'],
                        ],
                    ],
                ],
            ],

        ];

        // ---------------------------------------------------------------
        // Loop: Har section create karo aur uske fields seed karo
        // ---------------------------------------------------------------
        foreach ($sectionsToCreate as $data) {

            // Name only on first create - a name the admin changed later is kept
            $section = SectionTemplate::firstOrCreate(
                ['slug' => $data['slug']],
                // No category given = guessed from the name on create
                array_filter(['name' => $data['name'], 'category' => $data['category'] ?? null])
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
                        'sub_fields'  => isset($field['sub_fields']) ? $field['sub_fields'] : null,
                    ]
                );
            }

            $this->command?->info("Seeded: [{$data['slug']}] -- " . count($data['fields']) . " fields");
        }

        $this->command?->info('Done! Total sections seeded: ' . count($sectionsToCreate));
    }
}