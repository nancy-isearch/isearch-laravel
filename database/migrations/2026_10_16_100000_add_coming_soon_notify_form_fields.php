<?php

use Database\Seeders\HtmlComponentSectionsV4Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Coming Soon section: adds the "Get Notified" form fields (placeholders,
     * button text, success message ...) on servers where the V4 migration
     * already ran. Re-running the seeder only adds/updates fields.
     */
    public function up(): void
    {
        (new HtmlComponentSectionsV4Seeder())->run();
    }

    public function down(): void
    {
        // Field definitions only - nothing to undo
    }
};
