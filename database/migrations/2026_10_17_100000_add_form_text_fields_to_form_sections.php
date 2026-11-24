<?php

use Database\Seeders\CitySeoSectionsSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * The enquiry forms of the Hero (City SEO), Hero (AI Search UK) and Audit
     * Form sections get page-builder fields for their texts (form name in
     * Admin > Enquiries, placeholders, button, service options, success message).
     * Re-running the seeder only adds/updates fields.
     */
    public function up(): void
    {
        (new CitySeoSectionsSeeder())->run();
    }

    public function down(): void
    {
        // Field definitions only - nothing to undo
    }
};
