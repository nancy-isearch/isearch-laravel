<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * slug => [old seeded name, new name], same "Type – what it looks like (page)"
     * style as 2026_10_16_110000_give_sections_friendly_names. The old static
     * Breadcrumb is named after the fixed trail it shows, so it isn't mistaken
     * for the editable one. A section the admin already renamed is left alone.
     */
    public const NAMES = [
        'sitemap-v1-section'    => ['Sitemap – Categorized Directory with Quick-Jump Tabs', 'Sitemap – All Pages Directory with Category Tabs (Sitemap)'],
        'breadcrumb-v1-section' => ['Breadcrumb – Navigation Trail with Schema', 'Breadcrumb – Editable Trail: Home › Current Page'],
        'cta-banner-v1-section' => ['CTA – Banner with Background Image', 'CTA – Image Banner with Free Quote Button (Sitemap)'],
        'breadcrumb'            => ['Breadcrumb', 'Breadcrumb – Fixed Trail: Home › SEO Services › Enterprise SEO (not editable)'],
    ];

    public function up(): void
    {
        foreach (self::NAMES as $slug => [$old, $new]) {
            DB::table('section_templates')->where('slug', $slug)->where('name', $old)->update(['name' => $new]);
        }
    }

    public function down(): void
    {
        foreach (self::NAMES as $slug => [$old, $new]) {
            DB::table('section_templates')->where('slug', $slug)->where('name', $new)->update(['name' => $old]);
        }
    }
};
