<?php

use App\Models\SectionTemplate;
use Database\Seeders\HtmlComponentSectionsSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'hero-v2-section',
        'link-building-process-v1-section',
        'link-building-services-v1-section',
        'ticker-v1-section',
    ];

    /**
     * Registers the sections converted from the static HTML components so they
     * show up in the page builder on every server - including the live IIS site,
     * which has no command line to run the seeder by hand.
     * The section/field definitions live in HtmlComponentSectionsSeeder.
     */
    public function up(): void
    {
        (new HtmlComponentSectionsSeeder())->run();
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
