<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Section categories become editable from the admin (Sections > Categories).
     * section_templates.category keeps storing the category *name*, so the
     * existing data and the page builder keep working unchanged.
     */
    public function up(): void
    {
        Schema::create('section_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color')->default('secondary');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // The categories that used to be hard-coded in SectionTemplate::CATEGORIES
        $defaults = [
            ['Common', 'success'],
            ['Hero', 'primary'],
            ['SEO & Technical', 'success'],
            ['Services & Solutions', 'info'],
            ['Social Proof & Trust', 'warning'],
            ['Forms & CTA', 'danger'],
            ['Pricing & Plans', 'secondary'],
            ['Content & Process', 'dark'],
            ['General', 'secondary'],
        ];

        $now = now();
        foreach ($defaults as $i => [$name, $color]) {
            DB::table('section_categories')->insert([
                'name' => $name,
                'color' => $color,
                'sort_order' => ($i + 1) * 10,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Any category already used by a section but not in the list above
        $existing = DB::table('section_categories')->pluck('name')->all();
        DB::table('section_templates')
            ->whereNotNull('category')
            ->whereNotIn('category', $existing)
            ->distinct()
            ->pluck('category')
            ->each(fn ($name, $i) => DB::table('section_categories')->insert([
                'name' => $name,
                'color' => 'secondary',
                'sort_order' => 1000 + $i,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
    }

    public function down(): void
    {
        Schema::dropIfExists('section_categories');
    }
};
