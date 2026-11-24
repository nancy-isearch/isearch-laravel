<?php

use App\Models\SectionTemplate;
use Database\Seeders\HtmlComponentSectionsV4Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'coming-soon-v1-section',
    ];

    /**
     * Registers the fourth batch of sections converted from the static HTML
     * components so they show up in the page builder on every server - including
     * the live IIS site, which has no command line to run the seeder by hand.
     * The section/field definitions live in HtmlComponentSectionsV4Seeder.
     */
    public function up(): void
    {
        (new HtmlComponentSectionsV4Seeder())->run();
    }

    public function down(): void
    {
        foreach (SectionTemplate::whereIn('slug', self::SLUGS)->get() as $section) {
            // Leave sections that are already used on pages alone
            if (! $section->pageSections()->exists()) {
                $section->sectionFields()->delete();
                $section->categories()->detach();
                $section->delete();
            }
        }
    }
};
