<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Every enquiry form on the site (hero forms, popup, audit form, etc.)
     * posts to this same table, so we track which page and which form each
     * lead actually came from, on top of the ip_address/user_agent that
     * were already captured for every submission.
     */
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('source_form')->nullable()->after('user_agent');
            $table->string('source_url', 512)->nullable()->after('source_form');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn(['source_form', 'source_url']);
        });
    }
};
