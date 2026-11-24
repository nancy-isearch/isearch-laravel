<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Header like the static pages: the "Book A Call" button becomes "Get a Quote"
     * (links to /corporate/contact.html) and the menu gets the Industries dropdown.
     * New defaults are in config/site_layout.php; this fixes a header the admin
     * has already saved (saved values win over the defaults).
     */
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $setting = SiteSetting::where('group', 'header')->first();
        $value = $setting?->value;

        if (! is_array($value)) {
            return; // never saved: the new defaults already apply
        }

        $value['cta_label'] = 'Get a Quote';
        $value['cta_url'] = '/corporate/contact.html';
        $value['mobile_cta_label'] = 'Get a Quote';
        $value['mobile_cta_url'] = '/corporate/contact.html';

        // Add the Industries dropdown after "AI Solutions", unless the menu already has one
        $nav = is_array($value['nav_items'] ?? null) ? $value['nav_items'] : [];
        $hasIndustries = collect($nav)->contains(fn ($item) => strcasecmp(trim($item['label'] ?? ''), 'Industries') === 0);

        if (! $hasIndustries) {
            $industries = collect(config('site_layout.groups.header.defaults.nav_items'))
                ->first(fn ($item) => ($item['label'] ?? '') === 'Industries');

            if ($industries) {
                $aiIndex = collect($nav)->search(fn ($item) => ($item['type'] ?? '') === 'ai_mega');
                $at = $aiIndex === false ? count($nav) : $aiIndex + 1;
                array_splice($nav, $at, 0, [$industries]);
                $value['nav_items'] = $nav;
            }
        }

        $setting->update(['value' => $value]);
        Cache::forget('site_layout.header'); // SiteLayout::CACHE_PREFIX . 'header'
    }

    public function down(): void
    {
        // Not reverted: content change requested by the client
    }
};
