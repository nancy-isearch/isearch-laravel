<?php

use App\Models\SectionTemplate;
use Database\Seeders\HtmlComponentSectionsV5Seeder;
use Database\Seeders\HtmlComponentSectionsV6Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'tab-section-v1-section',
        'press-coverage-v1-section',
        'founder-v1-section',
    ];

    /**
     * Registers the sixth batch of sections converted from the static HTML
     * components so they show up in the page builder on every server - including
     * the live IIS site, which has no command line to run the seeder by hand.
     * The section/field definitions live in HtmlComponentSectionsV6Seeder.
     * V5 runs again to refresh the hero-v3 button labels ("-" hides a button).
     */
    public function up(): void
    {
        (new HtmlComponentSectionsV5Seeder())->run();
        (new HtmlComponentSectionsV6Seeder())->run();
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
