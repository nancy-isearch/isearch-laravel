<?php

/*
|--------------------------------------------------------------------------
| Legacy static HTML site
|--------------------------------------------------------------------------
|
| Any URL that is not a Laravel route and not an active page in the
| `pages` table falls back to the old static site stored in this folder
| (see SiteController). Only whitelisted file types are ever served, so
| leftover .aspx / .cs / web.config files from the old IIS site stay private.
|
*/

return [

    // Absolute path, or relative to the Laravel folder (".." = Laravel sits
    // inside the HTML site's folder, as on the IIS server)
    'path' => (function () {
        $path = env('STATIC_SITE_PATH');
        if (! $path) {
            return public_path('static-site');
        }

        return preg_match('#^([a-zA-Z]:)?[\\\\/]#', $path) ? $path : base_path($path);
    })(),

    // The old pages load the Inter fonts from this CDN folder, which sends no
    // CORS header, so browsers block them. They are served from
    // public/assets/frontend/font/ on this site instead (see SiteController).
    'font_cdn' => env('STATIC_SITE_FONT_CDN', 'https://assets.isearchsolution.com/src/font/'),

    // Served as HTML pages
    'page_extensions' => ['html', 'htm'],

    // Also save the old pages' enquiry forms in Admin > Enquiries (the forms
    // still post to the old endpoints too) - see legacy-form-capture.js
    'capture_forms' => env('STATIC_SITE_CAPTURE_FORMS', true),

    // Served as plain files (css, js, images, fonts, docs)
    'asset_extensions' => [
        'css', 'js', 'map', 'json', 'xml', 'txt',
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg', 'ico', 'bmp',
        'woff', 'woff2', 'ttf', 'otf', 'eot',
        'pdf', 'mp4', 'webm', 'mp3',
    ],

    // Top-level folders of the old site that must never be served
    'blocked_dirs' => [
        'admin', 'admin.isearchsolution.com', 'qms.isearchsolution.com', 'qms_old',
        'anon_ftp', 'logs', 'mail', 'tmp', 'error_docs', 'webconfig', 'New folder',
        // ASP.NET private folders and the Laravel code itself (IIS add-on setup)
        'App_Code', 'App_Data', 'bin', 'obj', 'aspnet_client', 'laravel-app',
    ],

    // Shown (with a 404 status) when nothing matches
    'not_found_page' => 'page-not-found.html',

];
