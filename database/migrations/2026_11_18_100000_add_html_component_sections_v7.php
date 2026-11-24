<?php

use App\Models\SectionTemplate;
use Database\Seeders\HtmlComponentSectionsV7Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUGS = [
        'why-it-matters-v3-section',
        'clients-gallery-v1-section',
        'enterprise-impact-v1-section',
        'testimonials-grid-v1-section',
        'hero-v7-section',
        'hero-v6-section',
    ];

    /**
     * Registers the seventh batch of sections converted from the static HTML
     * components so they show up in the page builder on every server - including
     * the live IIS site, which has no command line to run the seeder by hand.
     * The section/field definitions live in HtmlComponentSectionsV7Seeder.
     */
    public function up(): void
    {
        (new HtmlComponentSectionsV7Seeder())->run();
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
