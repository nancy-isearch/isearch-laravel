<?php

use App\Models\Page;
use Database\Seeders\MediaPageSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Creates the Media Coverage page (/media/media-coverage.html) on every
     * server - including the live IIS site, which has no command line to run
     * the seeder by hand. Everything lives in MediaPageSeeder.
     */
    public function up(): void
    {
        (new MediaPageSeeder())->run();
    }

    public function down(): void
    {
        Page::where('slug', MediaPageSeeder::PAGE_SLUG)->first()?->delete(); // page_sections cascade
    }
};
