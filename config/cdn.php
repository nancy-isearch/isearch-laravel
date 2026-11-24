<?php

/*
|--------------------------------------------------------------------------
| CDN (AWS S3 bucket) sync
|--------------------------------------------------------------------------
|
| asset() URLs point at ASSET_URL (e.g. https://bucket.s3.ap-south-1.amazonaws.com/v1).
| `php artisan cdn:sync` copies the files below from public/ into the bucket
| under the same path prefix ("v1/assets/..."). Bump v1 -> v2 in ASSET_URL
| and re-sync to bust browser/CDN caches after changing CSS/JS.
|
*/

return [

    'enabled' => (bool) env('ASSET_URL') && (bool) env('AWS_BUCKET'),

    'disk' => 's3',

    // Key prefix inside the bucket = path part of ASSET_URL ("v1")
    'prefix' => trim((string) parse_url((string) env('ASSET_URL'), PHP_URL_PATH), '/'),

    // Folders / files inside public/ that are served through asset()
    'paths' => ['assets', 'admin', 'storage', 'uploads', 'favicon.ico'],

    // Only these file types are uploaded
    'extensions' => [
        'css', 'js', 'map', 'json',
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg', 'ico', 'bmp',
        'woff', 'woff2', 'ttf', 'otf', 'eot',
        'pdf', 'mp4', 'webm', 'mp3',
    ],

    'cache_control' => 'public, max-age=604800',

    // Remembers what was already uploaded so re-runs only push changed files
    'manifest' => storage_path('app/cdn-manifest.json'),

];
