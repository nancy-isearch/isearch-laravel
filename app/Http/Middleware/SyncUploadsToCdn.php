<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Images uploaded from the admin panel land in storage/app/public, but
 * asset('storage/...') points at the CDN bucket. After any admin request
 * that carried files, push the new uploads to the bucket - done after the
 * response is sent so the admin doesn't wait for it.
 */
class SyncUploadsToCdn
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

    public function terminate(Request $request, $response): void
    {
        if (! config('cdn.enabled') || $request->isMethod('GET') || ! $request->allFiles()) {
            return;
        }

        try {
            Artisan::call('cdn:sync', ['--only' => ['storage', 'uploads']]);
        } catch (\Throwable $e) {
            Log::error('CDN upload sync failed: ' . $e->getMessage());
        }
    }
}
