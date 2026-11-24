<?php

use Database\Seeders\CitySeoSectionsSeeder;
use Database\Seeders\FaqSectionFieldSeeder;
use Database\Seeders\SectionTemplateSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Brings the page-builder fields in line with what the section blades read
     * (the live IIS site has no command line to re-run seeders by hand):
     *  - CTA (slug cta) gets heading / description / button fields
     *  - FAQ (slug faq) fields are found by slug and get question / answer sub-fields
     *  - Why Choose iSearch gets its button text / link fields
     * All three seeders are safe to run again (updateOrCreate).
     */
    public function up(): void
    {
        (new SectionTemplateSeeder())->run();
        (new FaqSectionFieldSeeder())->run();
        (new CitySeoSectionsSeeder())->run();
    }

    public function down(): void
    {
        // Field definitions only - nothing to undo
    }
};
