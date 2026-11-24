<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionTemplate;
use Illuminate\Database\Seeder;

class MediaPageSeeder extends Seeder
{
    /**
     * /media/media-coverage.html - not media-room.html: the old static
     * media/media-room.html exists on the live site and old HTML pages win.
     */
    public const PAGE_SLUG = 'media/media-coverage';

    /**
     * Media page (isearch-components template/media.html), built only from
     * sections that already exist:
     *   hero-v3, trust-strip-v1, press-coverage-v1, founder-v1, blogs,
     *   breadcrumb-v1, cta-banner-v1 (header and footer come from the site layout)
     *
     * Run after HtmlComponentSectionsV6Seeder (press coverage + founder),
     * SitemapPageSeeder (breadcrumb + CTA banner) and the seeders for the
     * other sections. Safe to run again: an existing page is left alone.
     *
     * Run: php artisan db:seed --class=MediaPageSeeder
     * (the 2026_11_03_110000_add_media_page migration also runs it)
     */
    public function run(): void
    {
        $sections = [
            ['hero-v3-section', [
                'badge'              => 'Media Presence &amp; PR',
                'heading'            => 'Featured Across Top Media <span class="gradient-text-ai">National News Outlets</span>',
                'description'        => 'Since 2010, iSearch Solution has helped brands across 12+ countries scale organic visibility and digital growth. Discover our latest press releases, media features, executive interviews, and insights on AI SEO.',
                'primary_btn_text'   => 'Get Started Today',
                'primary_btn_link'   => '',
                'secondary_btn_text' => '-', // hidden, as in the template
                'secondary_btn_link' => '',
                'bg_image'           => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80',
                'section_id'         => 'home',
            ]],
            // Empty data: these sections show their original copy
            ['trust-strip-v1-section', []],
            ['press-coverage-v1-section', []],
            ['founder-v1-section', []],
            ['blog-section', []],
            ['breadcrumb-v1-section', [
                'items'         => [['label' => 'Home', 'link' => '/']],
                'current_label' => 'Media Coverage',
            ]],
            ['cta-banner-v1-section', [
                'heading'     => 'Ready to Grow <span class="ac">Your Online Visibility?</span>',
                'description' => 'Your competitors are already earning valuable mentions. Don\'t let your website stay invisible.',
                'btn_text'    => 'Get Your Free Quote',
                'btn_link'    => '',
                'bg_image'    => '',
                'section_id'  => 'cta-banner',
            ]],
        ];

        if (Page::where('slug', self::PAGE_SLUG)->exists()) {
            $this->command?->info('Page /' . self::PAGE_SLUG . '.html already exists -- left unchanged');
            return;
        }

        $templateIds = SectionTemplate::whereIn('slug', array_column($sections, 0))->pluck('id', 'slug');
        if ($missing = array_diff(array_column($sections, 0), $templateIds->keys()->all())) {
            $this->command?->warn('Page /' . self::PAGE_SLUG . '.html not created -- missing sections: ' . implode(', ', $missing));
            return;
        }

        $page = Page::create([
            'slug'             => self::PAGE_SLUG,
            'name'             => 'Media Coverage',
            'is_active'        => 1,
            'meta_title'       => 'Media Coverage, Press Releases & News | iSearch Solution',
            'meta_description' => 'Press coverage, media mentions, executive interviews and news about iSearch Solution from Hindustan Times, Outlook, Silicon India and other leading publications.',
        ]);

        foreach ($sections as [$sectionSlug, $data]) {
            PageSection::create([
                'page_id'             => $page->id,
                'section_template_id' => $templateIds[$sectionSlug],
                'section_data'        => $data,
            ]);
        }

        $this->command?->info('Created page /' . self::PAGE_SLUG . '.html (' . count($sections) . ' sections)');
    }
}
