<?php

if (! function_exists('local_asset')) {
    /**
     * Like asset(), but always on the site's own domain - never the CDN
     * (ASSET_URL). Needed for SVG sprites: browsers refuse cross-origin
     * <use href="https://cdn.../icons.svg#id">, even with CORS headers.
     */
    function local_asset(string $path): string
    {
        // SVG sprites get ?v=<file time>, so browsers fetch the new sprite as soon
        // as it is uploaded (new icons would otherwise show up empty until the
        // cached copy expires). "#icon-id" stays at the end.
        [$file, $fragment] = array_pad(explode('#', $path, 2), 2, null);
        if (str_ends_with(strtolower($file), '.svg') && is_file($full = public_path(ltrim($file, '/')))) {
            $file .= '?v=' . filemtime($full);
        }

        return app('url')->to($file) . ($fragment !== null ? '#' . $fragment : '');
    }
}

if (! function_exists('section_image')) {
    /**
     * URL of an image field from the page builder: an admin upload
     * ("sections/x.webp" in storage), an "assets/..." path, or a full URL.
     * Empty falls back to $default (an "assets/..." path).
     */
    function section_image(?string $raw, string $default = ''): string
    {
        $value = trim(strip_tags((string) $raw));
        if ($value === '') {
            return $default === '' ? '' : asset($default);
        }
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }
        if (preg_match('#^/?(assets|storage)/#', $value)) {
            return asset(ltrim($value, '/'));
        }

        return asset('storage/' . ltrim($value, '/'));
    }
}

if (! function_exists('icon_id')) {
    /**
     * Turns whatever the admin typed into an Icon field into a symbol id that
     * exists in public/assets/frontend/icons.svg, e.g.
     *   "search-01-stroke-rounded", "search-01", "#search-01-stroke-rounded",
     *   "Search01Icon", "cc--icon Search01Icon"  ->  "search-01-stroke-rounded"
     * Unknown icons fall back to $fallback instead of rendering an empty circle.
     */
    function icon_id(?string $raw, string $fallback = 'check-round-stroke-rounded'): string
    {
        static $ids = null;
        if ($ids === null) {
            $sprite = @file_get_contents(public_path('assets/frontend/icons.svg')) ?: '';
            preg_match_all('/<symbol[^>]*\sid="([^"]+)"/', $sprite, $m);
            $ids = array_flip($m[1]);
        }

        $value = trim(strip_tags((string) $raw));
        $value = preg_replace('/^.*#/', '', $value);                // full URL / "#id"
        $value = trim(preg_replace('/\bcc--icon\b/i', '', $value));  // CSS class prefix
        $value = (string) collect(preg_split('/\s+/', $value))->last();

        if ($value === '') {
            return $fallback;
        }
        if (isset($ids[$value])) {
            return $value;
        }

        // Hugeicons component names: "PencilEdit02Icon" -> "pencil-edit-02"
        $kebab = preg_replace('/Icon$/', '', $value);
        $kebab = strtolower(preg_replace('/(?<=[a-z])(?=[A-Z0-9])|(?<=[0-9])(?=[A-Za-z])|(?<=[A-Z])(?=[A-Z][a-z])/', '-', $kebab));
        $kebab = trim(preg_replace('/[^a-z0-9]+/', '-', $kebab), '-');

        foreach ([$kebab, $kebab . '-stroke-rounded', $kebab . '-icon'] as $candidate) {
            if ($candidate !== '' && isset($ids[$candidate])) {
                return $candidate;
            }
        }

        return $fallback;
    }
}

if (! function_exists('render_icon')) {
    /**
     * Renders either a Lucide icon (`<i data-lucide="...">`) or, for legacy
     * values present in icons.svg (`*-stroke-rounded`), an SVG <use> tag.
     */
    function render_icon(?string $raw, string $class = '', string $fallback = 'check-circle-2'): string
    {
        $value = trim(strip_tags((string) $raw));
        if ($value === '') {
            $value = $fallback;
        }

        // Legacy Hugeicons sprite compatibility
        if (str_ends_with($value, '-stroke-rounded') || str_starts_with($value, '#')) {
            $symbol = icon_id($value);
            $cls = trim('cc--icon ' . $class);
            return '<svg class="' . e($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="' . e(local_asset('assets/frontend/icons.svg') . '#' . $symbol) . '"></use></svg>';
        }

        $name = preg_replace('/[^a-z0-9\-]/i', '', strtolower($value)) ?: $fallback;
        $clsAttr = $class !== '' ? ' class="' . e($class) . '"' : '';
        return '<i data-lucide="' . e($name) . '"' . $clsAttr . ' aria-hidden="true"></i>';
    }
}

if (! function_exists('clean_html')) {
    /**
     * Tidies rendered page HTML for view-source: drops the blank lines and
     * indentation that Blade directives (@if, @php, @foreach ...) leave behind.
     * <pre>, <textarea> and <script> blocks are kept exactly as they are,
     * because whitespace inside them can matter.
     */
    function clean_html(string $html): string
    {
        $kept = [];
        $protected = preg_replace_callback('#<(pre|textarea|script)\b[^>]*>.*?</\1>#is', function ($m) use (&$kept) {
            $kept[] = $m[0];

            return '<!--clean-html-keep-' . (count($kept) - 1) . '-->';
        }, $html);

        // Regex limit hit on a huge page: send it untouched rather than broken
        if ($protected === null) {
            return $html;
        }

        $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $protected)), fn ($line) => $line !== '');
        $html = implode("\n", $lines) . "\n";

        return preg_replace_callback('#<!--clean-html-keep-(\d+)-->#', fn ($m) => $kept[(int) $m[1]], $html);
    }
}
