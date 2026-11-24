<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Every frontend form posts to the same enquiries table. Fields a form
     * collects that have no dedicated column (company, budget, ...) are
     * stored in extra_data, so a new form never needs a schema change.
     * service/requirement become optional because not every form asks them.
     */
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->json('extra_data')->nullable()->after('requirement');
            $table->string('service')->nullable()->change();
            $table->text('requirement')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn('extra_data');
        });
    }
};
