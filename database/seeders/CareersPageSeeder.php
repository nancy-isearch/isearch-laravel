<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionTemplate;
use Database\Seeders\Concerns\SeedsSectionTemplates;
use Illuminate\Database\Seeder;

class CareersPageSeeder extends Seeder
{
    use SeedsSectionTemplates;

    /** /corporate/careers.html - the URL the footer and the sitemap already link to */
    public const CAREERS_SLUG = 'corporate/careers';

    /** /corporate/careers/seo-executive.html - copy this page for every other job */
    public const JOB_SLUG = 'corporate/careers/seo-executive';

    /**
     * Careers page + Career Detail page (isearch-components):
     *   1. registers their new sections in the page builder
     *        - hero-v4-section              hero, text + buttons left, image right
     *        - careers-openings-v1-section  job list with department filter
     *        - work-framework-v1-section    4 staggered "How We Work" cards
     *        - why-choose-us-v4-section     photo + overlapping 3 cards
     *        - split-banner-v1-section      About Us / Contact photo cards
     *        - job-detail-v1-section        job details + apply form (resume upload)
     *      Testimonials, FAQ, Breadcrumb and CTA Banner reuse existing sections
     *      (Breadcrumb / CTA Banner come from SitemapPageSeeder, which runs first).
     *   2. creates both pages with the original copy (config/careers_page.php),
     *      so everything can be edited in Admin > Pages.
     *
     * Safe to run again: fields are updated, but pages that already exist (and
     * what the admin changed on them) are left alone.
     *
     * Run: php artisan db:seed --class=CareersPageSeeder
     * (the 2026_10_26_120000_add_careers_pages migration also runs it)
     */
    public function run(): void
    {
        $this->seedSections();

        $this->seedPage(self::CAREERS_SLUG, [
            'name'             => 'Careers',
            'meta_title'       => 'Careers at iSearch Solution | Build Your Career. Create Real Impact.',
            'meta_description' => 'Join iSearch Solution in Delhi. Explore open positions in SEO, AI search, web engineering, UI/UX design and performance marketing, and build your career with a high-performance team.',
        ], $this->careersSections());

        $this->seedPage(self::JOB_SLUG, [
            'name'             => 'Career – SEO Executive',
            'meta_title'       => 'SEO Executive Job (2-3 Years Experience) | Careers at iSearch Solution',
            'meta_description' => 'iSearch Solution is hiring an SEO Executive with 2–3 years of experience in Mayur Vihar Phase 1, New Delhi. See the roles, requirements and key skills, and apply online with your resume.',
        ], $this->jobSections());
    }

    protected function sections(): array
    {
        return [

            // ============================================================
            // SECTION 1: HERO V4
            // Blade: frontend/pages/sections/hero-v4-section.blade.php
            // ============================================================
            [
                'name'       => 'Hero – Text & Buttons Left, Image Right (Careers)',
                'slug'       => 'hero-v4-section',
                'categories' => ['Hero'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Careers at iSearch Solution)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Main Heading (H1) - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ['name' => 'primary_btn_text', 'label' => 'Primary Button Text (e.g. View Open Positions)', 'type' => 'text'],
                    ['name' => 'primary_btn_link', 'label' => 'Primary Button Link (e.g. #openings - leave empty to open the enquiry popup)', 'type' => 'text'],
                    ['name' => 'secondary_btn_text', 'label' => 'Secondary Button Text (e.g. Why You\'ll Love It Here)', 'type' => 'text'],
                    ['name' => 'secondary_btn_link', 'label' => 'Secondary Button Link (e.g. #why-us - leave empty to open the enquiry popup)', 'type' => 'text'],
                    ['name' => 'image', 'label' => 'Right Side Image (default: career-hero-img.webp)', 'type' => 'file'],
                    ['name' => 'image_alt', 'label' => 'Image Alt Text', 'type' => 'text'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: home)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 2: CAREERS OPENINGS V1
            // Blade: frontend/pages/sections/careers-openings-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Careers – Job Openings with Department Filter',
                'slug'       => 'careers-openings-v1-section',
                'categories' => ['Content & Process'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Join iSearch Solution)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    [
                        'name'       => 'jobs',
                        'label'      => 'Jobs (filter tabs and their counts are made from the Department of each job)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Job Title (e.g. Technical SEO Consultant)', 'field_type' => 'text'],
                            ['field_name' => 'department', 'field_label' => 'Department / Filter Tab (e.g. SEO &amp; AI Search - same text = same tab)', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Short Description', 'field_type' => 'textarea'],
                            ['field_name' => 'experience', 'field_label' => 'Experience (e.g. 2 – 4 Years Exp)', 'field_type' => 'text'],
                            ['field_name' => 'job_type', 'field_label' => 'Job Type (e.g. Full Time)', 'field_type' => 'text'],
                            ['field_name' => 'location', 'field_label' => 'Location (e.g. Mayur Vihar Ph-1, Delhi)', 'field_type' => 'text'],
                            ['field_name' => 'link', 'field_label' => 'Job Detail Page Link (e.g. /corporate/careers/seo-executive.html - empty: Apply opens the enquiry popup)', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'all_tab_text', 'label' => 'First Filter Tab Text (e.g. All Roles)', 'type' => 'text'],
                    ['name' => 'apply_text', 'label' => 'Apply Button Text (e.g. Apply Now)', 'type' => 'text'],
                    ['name' => 'image', 'label' => 'Left Side Image (default: career-hiring-specialist.webp)', 'type' => 'file'],
                    ['name' => 'pill_text', 'label' => 'Floating Pill Text - {count} = number of jobs (e.g. We\'re Hiring • {count} Roles)', 'type' => 'text'],
                    ['name' => 'empty_title', 'label' => 'No Jobs - Title', 'type' => 'text'],
                    ['name' => 'empty_text', 'label' => 'No Jobs - Text', 'type' => 'textarea'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: openings - the hero button links to #openings)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 3: WORK FRAMEWORK V1
            // Blade: frontend/pages/sections/work-framework-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Process – 4 Staggered Step Cards (How We Work)',
                'slug'       => 'work-framework-v1-section',
                'categories' => ['Content & Process'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Our Work Framework)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    [
                        'name'       => 'steps',
                        'label'      => 'Step Cards (designed for 4)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'badge', 'field_label' => 'Pill Text (e.g. 01 • DISCOVER)', 'field_type' => 'text'],
                            ['field_name' => 'icon', 'field_label' => 'Icon Symbol ID (e.g. compass-01-stroke-rounded)', 'field_type' => 'text'],
                            ['field_name' => 'title', 'field_label' => 'Title (<br /> for a line break)', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                            ['field_name' => 'style', 'field_label' => 'Card Colour: light, dark or blue', 'field_type' => 'text'],
                        ],
                    ],
                    ['name' => 'section_id', 'label' => 'Section ID (default: culture)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 4: WHY CHOOSE US V4
            // Blade: frontend/pages/sections/why-choose-us-v4-section.blade.php
            // ============================================================
            [
                'name'       => 'Why Choose Us – Photo with Overlapping 3 Cards (Careers)',
                'slug'       => 'why-choose-us-v4-section',
                'categories' => ['Social Proof & Trust'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Badge Text (e.g. Why Choose Us)', 'type' => 'text'],
                    ['name' => 'heading', 'label' => 'Heading - <br /> allowed, highlight in <span class="gradient-text-ai">...</span>', 'type' => 'textarea'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ['name' => 'image', 'label' => 'Right Side Photo (default: growth_framework_team.webp)', 'type' => 'file'],
                    [
                        'name'       => 'cards',
                        'label'      => 'Numbered Cards (designed for 3 - the 2nd one is the dark photo card)',
                        'type'       => 'repeater',
                        'sub_fields' => [
                            ['field_name' => 'title', 'field_label' => 'Title', 'field_type' => 'text'],
                            ['field_name' => 'description', 'field_label' => 'Description', 'field_type' => 'textarea'],
                        ],
                    ],
                    ['name' => 'featured_image', 'label' => '2nd Card Background Photo (default: team-discussion-card.webp)', 'type' => 'file'],
                    ['name' => 'section_id', 'label' => 'Section ID (default: why-us - the hero button links to #why-us)', 'type' => 'text'],
                ],
            ],

            // ============================================================
            // SECTION 5: SPLIT BANNER V1
            // Blade: frontend/pages/sections/split-banner-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Banner – Two Photo Link Cards (About Us & Contact)',
                'slug'       => 'split-banner-v1-section',
                'categories' => ['Forms & CTA', 'Common'],
                'fields'     => [
                    ['name' => 'left_title', 'label' => 'Left Card (coral) - Title', 'type' => 'text'],
                    ['name' => 'left_description', 'label' => 'Left Card - Description', 'type' => 'textarea'],
                    ['name' => 'left_link', 'label' => 'Left Card - Link (e.g. /corporate/who-we-are.html)', 'type' => 'text'],
                    ['name' => 'left_image', 'label' => 'Left Card - Background Photo (default: about-banner-team.webp)', 'type' => 'file'],
                    ['name' => 'right_title', 'label' => 'Right Card (blue) - Title', 'type' => 'text'],
                    ['name' => 'right_description', 'label' => 'Right Card - Description', 'type' => 'textarea'],
                    ['name' => 'right_link', 'label' => 'Right Card - Link (e.g. /corporate/contact.html)', 'type' => 'text'],
                    ['name' => 'right_image', 'label' => 'Right Card - Background Photo (default: contact-banner-team.webp)', 'type' => 'file'],
                ],
            ],

            // ============================================================
            // SECTION 6: JOB DETAIL V1
            // Blade: frontend/pages/sections/job-detail-v1-section.blade.php
            // ============================================================
            [
                'name'       => 'Careers – Job Detail with Apply Form & Resume Upload',
                'slug'       => 'job-detail-v1-section',
                'categories' => ['Content & Process', 'Forms & CTA'],
                'fields'     => [
                    ['name' => 'badge', 'label' => 'Banner - Badge Text (e.g. WE ARE HIRING)', 'type' => 'text'],
                    ['name' => 'job_title', 'label' => 'Banner - Job Title (H1, also saved with each application)', 'type' => 'text'],
                    ['name' => 'experience', 'label' => 'Banner - Experience (e.g. 2 – 3 Years Experience)', 'type' => 'text'],
                    ['name' => 'location', 'label' => 'Location (banner and summary, e.g. Mayur Vihar Phase 1, New Delhi)', 'type' => 'text'],
                    ['name' => 'job_type', 'label' => 'Banner - Job Type (e.g. Full Time)', 'type' => 'text'],
                    ['name' => 'openings', 'label' => 'Banner - Openings (e.g. 2 Openings)', 'type' => 'text'],
                    ['name' => 'overview', 'label' => 'Job Overview', 'type' => 'textarea'],
                    ['name' => 'responsibilities', 'label' => 'Roles & Responsibilities (one per line)', 'type' => 'textarea'],
                    ['name' => 'requirements', 'label' => 'Requirements (one per line)', 'type' => 'textarea'],
                    ['name' => 'skills', 'label' => 'Key Skills (one per line)', 'type' => 'textarea'],
                    ['name' => 'why_join', 'label' => 'Why Join iSearch Solution? (one per line)', 'type' => 'textarea'],
                    ['name' => 'designation', 'label' => 'Summary - Designation', 'type' => 'text'],
                    ['name' => 'summary_experience', 'label' => 'Summary - Experience (e.g. 2 – 3 Years)', 'type' => 'text'],
                    ['name' => 'summary_job_type', 'label' => 'Summary - Job Type (e.g. Full Time (Work from Office))', 'type' => 'text'],
                    ['name' => 'salary', 'label' => 'Summary - Salary', 'type' => 'text'],
                    ['name' => 'qualification', 'label' => 'Summary - Qualification', 'type' => 'text'],
                    ['name' => 'form_title', 'label' => 'Apply Form - Title', 'type' => 'text'],
                    ['name' => 'form_description', 'label' => 'Apply Form - Description', 'type' => 'textarea'],
                    ['name' => 'experience_options', 'label' => 'Apply Form - Experience Options (one per line)', 'type' => 'textarea'],
                    ['name' => 'notice_options', 'label' => 'Apply Form - Notice Period Options (one per line)', 'type' => 'textarea'],
                    ['name' => 'success_message', 'label' => 'Apply Form - Message after submit', 'type' => 'textarea'],
                    ['name' => 'contact_title', 'label' => 'HR Box - Title', 'type' => 'text'],
                    ['name' => 'contact_text', 'label' => 'HR Box - Text', 'type' => 'textarea'],
                    ['name' => 'contact_email', 'label' => 'HR Box - Email', 'type' => 'text'],
                    ['name' => 'contact_phone', 'label' => 'HR Box - Phone', 'type' => 'text'],
                ],
            ],

        ];
    }

    /** Careers page, in the order of the template */
    private function careersSections(): array
    {
        $copy = array_map([$this, 'withoutDefaultImages'], config('careers_page'));

        return [
            ['hero-v4-section', $copy['hero-v4-section']],
            ['careers-openings-v1-section', $copy['careers-openings-v1-section']],
            ['work-framework-v1-section', $copy['work-framework-v1-section']],
            ['why-choose-us-v4-section', $copy['why-choose-us-v4-section']],
            ['testimonial-section', [
                'heading'      => 'What UK Brands <span class="ac">Say</span>',
                'description'  => 'Voices of Our UK Growth Partners',
                'illustration' => '',
                'testimonials' => [
                    [
                        'quote'       => 'iSearch Solution completely transformed our local search visibility across the UK. By restructuring our landing pages and targeting high-intent commercial and domestic keywords, our qualified inbound enquiries grew significantly. Their proactive communication and AI-driven SEO insights have made them a trusted, long-term growth partner.',
                        'author_name' => 'Bob Jenkins',
                        'author_role' => 'Managing Director',
                        'brand_logo'  => 'assets/frontend/images/sections/testimonial/project-multi-pest.webp',
                    ],
                    [
                        'quote'       => 'The UK private tour and luxury travel market is fiercely competitive. iSearch Solution delivered an exceptional SEO and content marketing strategy that ranked our signature packages right at the top of Google UK search results. Both our direct site inquiries and high-value bookings have grown consistently season after season.',
                        'author_name' => 'Oliver',
                        'author_role' => 'Founder &amp; CEO',
                        'brand_logo'  => 'assets/frontend/images/sections/testimonial/Tailored-Tours.webp',
                    ],
                    [
                        'quote'       => 'Ranking for competitive removals, storage, and logistics searches across key UK cities was our biggest challenge. iSearch overhauled our technical site architecture, eliminated Core Web Vitals speed issues, and aligned our search campaigns. Our cost per acquisition dropped by over 40% while bookings reached record levels.',
                        'author_name' => 'Marcus Cooper',
                        'author_role' => 'Operations Director',
                        'brand_logo'  => 'assets/frontend/images/sections/testimonial/helpful-movers.webp',
                    ],
                ],
            ]],
            ['faq-section', [
                'faq_title'    => 'Frequently Asked Questions',
                'faq_subtitle' => 'Get answers to everything you need to know about SEO, AI search, and AEO Services in the UK for better clarity.',
                'faqs' => [
                    ['question' => 'What are AI SEO services in the UK?', 'answer' => 'AI SEO Services in the UK cover everything from optimizing digital content to checking technical issues. Under AI SEO, we optimize brand presence to boost visibility, citations, and recommendations within generative AI platforms, answer engines, and AI-driven search features.'],
                    ['question' => 'What is AI search optimization in the UK?', 'answer' => 'AI search optimization in the UK is about optimising your digital content for AI-driven platforms such as ChatGPT, Google AI Overviews, Perplexity, and Gemini so these tools can cite your business when British users search. AI SEO is also considered Answer Engine Optimisation (AEO) or Generative Engine Optimisation (GEO).'],
                    ['question' => 'What does a GEO agency in the UK do?', 'answer' => 'A GEO agency in the UK helps businesses increase their visibility and citations in AI-generated responses and citations when potential customers search for relevant products, services, or information.'],
                    ['question' => 'How much do SEO services cost in the UK?', 'answer' => 'It is difficult to share the exact price of SEO services in the UK. There are many variables, such as the size of your website, industry competition, business objectives, and the level of optimisation, that decide the pricing of SEO services. Make sure to discuss your concerns before hiring an SEO agency in the UK.'],
                    ['question' => 'What is the difference between SEO, AEO and GEO?', 'answer' => 'SEO (Search engine optimisation) focuses on rankings in traditional search engine result pages, AEO (Answer Engine Optimisation) works to enhance your visibility for direct answers, and GEO (Generative Engine Optimisation) boosts your presence on generative AI tools like ChatGPT, Claude, or Perplexity.'],
                ],
            ]],
            ['breadcrumb-v1-section', [
                'items'         => [['label' => 'Home', 'link' => '/']],
                'current_label' => 'Careers',
            ]],
            ['split-banner-v1-section', $copy['split-banner-v1-section']],
        ];
    }

    /** Career Detail page (SEO Executive), in the order of the template */
    private function jobSections(): array
    {
        return [
            ['breadcrumb-v1-section', [
                'items' => [
                    ['label' => 'Home', 'link' => '/'],
                    ['label' => 'Careers', 'link' => '/' . self::CAREERS_SLUG . '.html'],
                ],
                'current_label' => 'SEO Executive',
            ]],
            ['job-detail-v1-section', $this->withoutDefaultImages(config('careers_page.job-detail-v1-section'))],
            ['cta-banner-v1-section', [
                'heading'     => 'Ready to Grow <span class="ac">Your Online Visibility?</span>',
                'description' => 'Your competitors are already earning valuable mentions. Don\'t let your website stay invisible.',
                'btn_text'    => 'Get Your Free Quote',
                'btn_link'    => '',
                'bg_image'    => '',
                'section_id'  => 'cta-banner',
            ]],
        ];
    }

    /**
     * Image fields are left empty: the blade then shows the original image from
     * config/careers_page.php, and the admin uploads a new one only to change it.
     */
    private function withoutDefaultImages(array $data): array
    {
        return array_map(fn ($value) => is_string($value) && str_starts_with($value, 'assets/') ? '' : $value, $data);
    }

    /** Creates the page with its sections, unless a page with this URL already exists */
    private function seedPage(string $slug, array $attributes, array $sections): void
    {
        if (Page::where('slug', $slug)->exists()) {
            $this->command?->info("Page /{$slug}.html already exists -- left unchanged");
            return;
        }

        $templateIds = SectionTemplate::whereIn('slug', array_column($sections, 0))->pluck('id', 'slug');
        if ($missing = array_diff(array_column($sections, 0), $templateIds->keys()->all())) {
            $this->command?->warn("Page /{$slug}.html not created -- missing sections: " . implode(', ', $missing));
            return;
        }

        $page = Page::create($attributes + ['slug' => $slug, 'is_active' => 1]);

        foreach ($sections as [$sectionSlug, $data]) {
            PageSection::create([
                'page_id'             => $page->id,
                'section_template_id' => $templateIds[$sectionSlug],
                'section_data'        => $data,
            ]);
        }

        $this->command?->info("Created page /{$slug}.html (" . count($sections) . ' sections)');
    }
}
