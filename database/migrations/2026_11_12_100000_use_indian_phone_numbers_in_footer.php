<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The footer showed the UK number (+44 20 3996 2018). It should show the
     * two Indian numbers of the home page. The new defaults are in
     * config/site_layout.php; this fixes a footer the admin has already saved
     * (saved values win over the defaults). Any other number is left alone.
     */
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $setting = SiteSetting::where('group', 'footer')->first();
        $value = $setting?->value;

        if (! is_array($value) || ! str_contains(preg_replace('/\D/', '', (string) ($value['phone'] ?? '')), '2039962018')) {
            return;
        }

        $value['phone'] = '+91 954-031-0091';
        $value['phone_link'] = 'tel:+919540310091';
        if (empty($value['phone_2'])) {
            $value['phone_2'] = '+91 987-131-2382';
            $value['phone_2_link'] = 'tel:+919871312382';
        }

        $setting->update(['value' => $value]);
        Cache::forget('site_layout.footer'); // SiteLayout::CACHE_PREFIX . 'footer'
    }

    public function down(): void
    {
        // Not reverted: the UK number was wrong
    }
};
