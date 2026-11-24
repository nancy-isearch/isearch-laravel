<?php

use App\Models\SectionTemplate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The category column was added with a DB default of 'General', so every
     * existing section landed in 'General'. Re-derive the category from the
     * section name for those rows so the category filters are useful.
     */
    public function up(): void
    {
        DB::table('section_templates')
            ->whereNull('category')
            ->orWhere('category', 'General')
            ->orderBy('id')
            ->get(['id', 'name'])
            ->each(function ($row) {
                DB::table('section_templates')
                    ->where('id', $row->id)
                    ->update(['category' => SectionTemplate::guessCategory($row->name)]);
            });
    }

    public function down(): void
    {
        // Data backfill only; nothing to undo.
    }
};
