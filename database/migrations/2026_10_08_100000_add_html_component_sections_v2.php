<?php

use App\Models\SectionTemplate;
use Database\Seeders\HtmlComponentSectionsV2Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'cms-platforms-v1-section',
        'geo-overview-v1-section',
        'geo-solutions-v1-section',
        'geo-strategy-v1-section',
        'industries-v1-section',
        'why-choose-us-geo-v1-section',
        'why-choose-us-v2-section',
    ];

    /**
     * Registers the second batch of sections converted from the static HTML
     * components so they show up in the page builder on every server - including
     * the live IIS site, which has no command line to run the seeder by hand.
     * The section/field definitions live in HtmlComponentSectionsV2Seeder.
     */
    public function up(): void
    {
        (new HtmlComponentSectionsV2Seeder())->run();
    }

    public function down(): void
    {
        foreach (SectionTemplate::whereIn('slug', self::SLUGS)->get() as $section) {
            // Leave sections that are already used on pages alone
            if (! $section->pageSections()->exists()) {
                $section->sectionFields()->delete();
                $section->delete();
            }
        }
    }
};
