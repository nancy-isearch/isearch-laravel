<?php

use Database\Seeders\HtmlComponentSectionsV2Seeder;
use Database\Seeders\HtmlComponentSectionsV3Seeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A section can now belong to several categories (pivot below).
     * section_templates.category stays as the section's primary category
     * (the first one picked), so the badges and older code keep working.
     */
    public function up(): void
    {
        Schema::create('section_category_section_template', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_template_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['section_template_id', 'section_category_id'], 'section_category_template_unique');
        });

        // Every section starts with the category it already has
        $categoryIds = DB::table('section_categories')->pluck('id', 'name');
        $generalId = $categoryIds['General'] ?? null;
        $now = now();

        $rows = DB::table('section_templates')->select('id', 'category')->get()
            ->map(function ($section) use ($categoryIds, $generalId, $now) {
                $categoryId = $categoryIds[$section->category] ?? $generalId;

                return $categoryId ? [
                    'section_template_id' => $section->id,
                    'section_category_id' => $categoryId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ] : null;
            })
            ->filter()
            ->values();

        foreach ($rows->chunk(200) as $chunk) {
            DB::table('section_category_section_template')->insert($chunk->all());
        }

        // Seeded sections that belong to more than one category get the extra ones
        // (only where the admin hasn't changed the category in the meantime)
        (new HtmlComponentSectionsV2Seeder())->syncSeededCategories();
        (new HtmlComponentSectionsV3Seeder())->syncSeededCategories();
    }

    public function down(): void
    {
        Schema::dropIfExists('section_category_section_template');
    }
};
