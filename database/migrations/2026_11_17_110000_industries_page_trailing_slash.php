<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The Industries page must open as /industries/ (with the slash), like the
     * static site. A slug ending in "/" makes SiteController serve the page
     * only at the folder URL and 301 "/industries" there.
     */
    public function up(): void
    {
        if (! Schema::hasTable('pages') || DB::table('pages')->where('slug', 'industries/')->exists()) {
            return;
        }

        DB::table('pages')->where('slug', 'industries')->update(['slug' => 'industries/', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'industries/')->update(['slug' => 'industries']);
    }
};
