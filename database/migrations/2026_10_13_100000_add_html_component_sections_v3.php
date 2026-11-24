<?php

use App\Models\SectionTemplate;
use Database\Seeders\HtmlComponentSectionsV3Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'expertise-sectors-v1-section',
        'industry-solutions-v1-section',
        'why-choose-us-v3-section',
        'why-it-matters-v1-section',
        'why-it-matters-v2-section',
    ];

    /**
     * Registers the third batch of sections converted from the static HTML
     * components so they show up in the page builder on every server - including
     * the live IIS site, which has no command line to run the seeder by hand.
     * The section/field definitions live in HtmlComponentSectionsV3Seeder.
     */
    public function up(): void
    {
        (new HtmlComponentSectionsV3Seeder())->run();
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
