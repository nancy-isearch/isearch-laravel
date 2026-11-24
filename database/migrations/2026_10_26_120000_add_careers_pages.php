<?php

use App\Models\Page;
use App\Models\SectionTemplate;
use Database\Seeders\CareersPageSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'hero-v4-section',
        'careers-openings-v1-section',
        'work-framework-v1-section',
        'why-choose-us-v4-section',
        'split-banner-v1-section',
        'job-detail-v1-section',
    ];

    /**
     * Registers the Careers page sections and creates the Careers and Career
     * Detail (SEO Executive) pages on every server - including the live IIS
     * site, which has no command line to run the seeder by hand. Everything
     * lives in CareersPageSeeder.
     */
    public function up(): void
    {
        (new CareersPageSeeder())->run();
    }

    public function down(): void
    {
        Page::whereIn('slug', [CareersPageSeeder::CAREERS_SLUG, CareersPageSeeder::JOB_SLUG])->get()
            ->each->delete(); // page_sections cascade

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
