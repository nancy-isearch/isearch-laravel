<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Catch-all for every GET URL that has no explicit route:
 *   1. a file in the legacy static site     -> served as-is (old pages always win)
 *   2. an active page in the `pages` table  -> rendered by Laravel (new URLs)
 *   3. otherwise                            -> 404
 */
class SiteController extends Controller
{
    public function handle(Request $request)
    {
        $path = trim(rawurldecode($request->getPathInfo()), '/');
        $hasSlash = $path !== '' && str_ends_with($request->getPathInfo(), '/');

        // Pages saved with a slug ending in "/" (e.g. "industries/") are folder
        // URLs like the static site's: they only open as "/industries/"
        // (a static-site folder of the same name still wins)
        if ($path !== '' && ! $this->isStaticFolder($path) && ($folderPage = $this->findFolderPage($path))) {
            return $hasSlash
                ? app(DynamicPageController::class)->render($folderPage)
                : $this->redirectTo($request, $path . '/');
        }

        // "/about/" -> "/about", except static-site folders whose index.html needs the slash
        if ($hasSlash && ! $this->isStaticFolder($path)) {
            return $this->redirectTo($request, $path);
        }

        // Old HTML pages always win; the database only supplies new URLs
        if ($static = $this->serveStatic($request, $path)) {
            return $static;
        }

        if ($page = $this->findPage($path)) {
            return app(DynamicPageController::class)->render($page);
        }

        return $this->notFound();
    }

    /** Active page whose slug is "$path/" (a folder URL). */
    private function findFolderPage(string $path): ?Page
    {
        return Page::where('slug', $path . '/')->where('is_active', 1)->first();
    }

    /**
     * "seo/link-building.html" matches a slug stored as
     * "seo/link-building.html" or "seo/link-building".
     */
    private function findPage(string $path): ?Page
    {
        if ($path === '') {
            return null;
        }

        $withoutIndex = preg_replace('#/?index\.html?$#i', '', $path);
        $candidates = array_values(array_filter(array_unique([
            $path,
            preg_replace('/\.html?$/i', '', $path),
            $withoutIndex,
        ])));

        // Prefer the most exact match
        return Page::whereIn('slug', $candidates)
            ->where('is_active', 1)
            ->get()
            ->sortBy(fn (Page $page) => array_search($page->slug, $candidates, true))
            ->first();
    }

    private function serveStatic(Request $request, string $path)
    {
        $file = $this->resolveStaticFile($path) ?? $this->resolvePublicAsset($path);

        if ($file === null) {
            return null;
        }

        if (is_dir($file)) {
            $file = $this->resolveStaticFile($path . '/index.html');
            if ($file === null || is_dir($file)) {
                return null;
            }

            // Folder URLs must end in "/" so relative links inside index.html resolve correctly
            if (! str_ends_with($request->getPathInfo(), '/')) {
                return $this->redirectTo($request, $path . '/');
            }
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($extension, config('static_site.page_extensions'), true)) {
            $html = $this->withLocalFonts(file_get_contents($file));
            if (config('static_site.capture_forms', true)) {
                $html = $this->withFormCapture($html);
            }

            return response($html, 200)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        if (in_array($extension, config('static_site.asset_extensions'), true)) {
            // Content-Type from the extension - guessing from content gives
            // text/plain for CSS/JS, which browsers refuse to apply
            $type = (new \League\MimeTypeDetection\ExtensionMimeTypeDetector())->detectMimeTypeFromPath($file);

            return response()->file($file, array_filter([
                'Content-Type' => $type,
                'Cache-Control' => 'public, max-age=604800',
            ]));
        }

        return null;
    }

    /**
     * Old pages load their fonts from the CDN, which browsers block (no CORS
     * header). Font URLs in the page itself point at this site's own copies,
     * and an extra @font-face block overrides the ones in the CDN stylesheet
     * (main-style-V2.min.css): the last @font-face for a weight wins.
     */
    private function withLocalFonts(string $html): string
    {
        $cdn = rtrim((string) config('static_site.font_cdn'), '/') . '/';
        if ($cdn === '/' || stripos($html, $cdn) === false) {
            return $html;
        }

        $local = fn (string $file) => local_asset('assets/frontend/font/' . $file);

        // Only files this site has; anything else keeps its CDN URL
        $html = preg_replace_callback(
            '#' . preg_quote($cdn, '#') . '([\w\-/,.]+\.(?:woff2?|ttf|otf))#i',
            fn ($m) => is_file(public_path('assets/frontend/font/' . $m[1])) ? $local($m[1]) : $m[0],
            $html
        );

        $faces = '';
        foreach ([400 => 'Regular', 600 => 'SemiBold'] as $weight => $name) {
            $faces .= '@font-face{font-family:"Inter";src:url(' . $local("static/Inter_18pt-{$name}.woff2")
                . ') format("woff2");font-weight:' . $weight . ';font-style:normal;font-display:swap}';
        }
        $style = '<style id="local-fonts">' . $faces . '</style>';

        // before </head> so it comes after the page's stylesheets
        $html = preg_replace('#</head>#i', $style . "\n</head>", $html, 1, $count);

        return $count ? $html : $style . "\n" . $html;
    }

    /**
     * Old pages post their forms to the old ASP.NET endpoints. Adding the CSRF
     * token and legacy-form-capture.js also saves a copy of each enquiry in
     * Admin > Enquiries (with the page URL and the visitor's IP).
     */
    private function withFormCapture(string $html): string
    {
        // Rewrite legacy .aspx form actions to Laravel endpoints on the current origin
        $html = preg_replace(
            '#(action\s*=\s*["\'])(?:https?://(?:www\.)?isearchsolution\.com)?/?isearchenquiry\.aspx([^"\']*["\'])#i',
            '$1/enquiry/static$2',
            $html
        );
        $html = preg_replace(
            '#(action\s*=\s*["\'])(?:https?://(?:www\.)?isearchsolution\.com)?/?callback\.aspx([^"\']*["\'])#i',
            '$1/enquiry/callback$2',
            $html
        );

        $meta = '<meta name="csrf-token" content="' . e(csrf_token()) . '" />';
        // ?v= changes whenever the file does, so browsers never keep an old copy
        $captureJs = 'assets/frontend/js/legacy-form-capture.js';
        $script = '<script src="' . e(local_asset($captureJs) . '?v=' . @filemtime(public_path($captureJs))) . '"'
            . ' data-endpoint="' . e(url('/enquiry')) . '" defer></script>';

        if (stripos($html, 'name="csrf-token"') === false) {
            $html = preg_replace('#</head>#i', $meta . "\n</head>", $html, 1, $count);
            if (! $count) {
                $html = $meta . "\n" . $html;
            }
        }

        // before the last </body>, or at the end if the page has none
        $pos = strripos($html, '</body>');

        return $pos === false
            ? $html . "\n" . $script
            : substr($html, 0, $pos) . $script . "\n" . substr($html, $pos);
    }

    /**
     * Laravel's own public/ files (SVG sprites, storage uploads, favicon).
     * Normally the web server serves these itself; this only matters when
     * public/ is not the document root (e.g. Laravel added on to the old
     * IIS site). Asset types only - never PHP or dotfiles.
     */
    private function resolvePublicAsset(string $path): ?string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($extension, config('static_site.asset_extensions'), true)) {
            return null;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '..' || Str::startsWith($segment, '.')) {
                return null;
            }
        }

        $full = realpath(public_path(str_replace('/', DIRECTORY_SEPARATOR, $path)));
        if ($full === false || ! is_file($full)) {
            return null;
        }

        // public/ itself, or storage/app/public behind the public/storage link
        foreach ([public_path(), storage_path('app/public')] as $root) {
            $base = realpath($root);
            if ($base !== false && Str::startsWith($full, $base . DIRECTORY_SEPARATOR)) {
                return $full;
            }
        }

        return null;
    }

    private function isStaticFolder(string $path): bool
    {
        $dir = $this->resolveStaticFile($path);
        $index = $this->resolveStaticFile($path . '/index.html');

        return $dir !== null && is_dir($dir) && $index !== null && is_file($index);
    }

    /**
     * 301 to $path on this site, keeping the query string. Built by hand
     * because url()/redirect() strip a trailing slash.
     */
    private function redirectTo(Request $request, string $path)
    {
        $query = $request->getQueryString();
        $url = $request->getSchemeAndHttpHost() . $request->getBaseUrl() . '/'
            . implode('/', array_map('rawurlencode', explode('/', $path)));

        return redirect()->away($url . ($query ? '?' . $query : ''), 301);
    }

    /**
     * Absolute path of $path inside the static folder, or null if it does
     * not exist or points somewhere it must not (../, dotfiles, blocked dirs).
     */
    private function resolveStaticFile(string $path): ?string
    {
        $base = realpath(config('static_site.path'));
        if ($base === false || $path === '') {
            return null;
        }

        $segments = explode('/', $path);
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '..' || Str::startsWith($segment, '.')) {
                return null;
            }
        }

        $blocked = array_map('strtolower', config('static_site.blocked_dirs'));
        if (in_array(strtolower($segments[0]), $blocked, true)) {
            return null;
        }

        $full = realpath($base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path));
        if ($full === false || ! Str::startsWith($full, $base . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $full;
    }

    private function notFound()
    {
        $page = $this->resolveStaticFile(config('static_site.not_found_page'));

        if ($page !== null && is_file($page)) {
            return response(file_get_contents($page), 404)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        abort(404);
    }
}
