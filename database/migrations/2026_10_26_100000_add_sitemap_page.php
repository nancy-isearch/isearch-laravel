<?php

use App\Models\Page;
use App\Models\SectionTemplate;
use Database\Seeders\SitemapPageSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'sitemap-v1-section',
        'breadcrumb-v1-section',
        'cta-banner-v1-section',
    ];

    /**
     * Registers the Sitemap page sections and creates the Sitemap page on
     * every server - including the live IIS site, which has no command line
     * to run the seeder by hand. Everything lives in SitemapPageSeeder.
     */
    public function up(): void
    {
        (new SitemapPageSeeder())->run();
    }

    public function down(): void
    {
        Page::where('slug', SitemapPageSeeder::PAGE_SLUG)->first()?->delete(); // page_sections cascade

        foreach (SectionTemplate::whereIn('slug', self::SLUGS)->get() as $section) {
            // Leave sections that are used on other pages alone
            if (! $section->pageSections()->exists()) {
                $section->sectionFields()->delete();
                $section->categories()->detach();
                $section->delete();
            }
        }
    }
};
