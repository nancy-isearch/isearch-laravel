<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AdminFilter
{
    /**
     * Apply DD-MM-YYYY - DD-MM-YYYY date range filter to an Eloquent query.
     */
    public static function applyDateRange(Builder $query, Request $request, string $column = 'created_at'): Builder
    {
        if (!$request->filled('date_range')) {
            return $query;
        }

        $parts = explode(' - ', (string) $request->input('date_range'));
        if (count($parts) !== 2) {
            return $query;
        }

        try {
            $start = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->startOfDay();
            $end = Carbon::createFromFormat('d-m-Y', trim($parts[1]))->endOfDay();
            $query->whereBetween($column, [$start, $end]);
        } catch (\Throwable $e) {
            // Ignore malformed date range strings
        }

        return $query;
    }

    /**
     * Resolve validated per-page size for admin list tables.
     */
    public static function perPage(Request $request, int $default = 20): int
    {
        $perPage = (int) $request->input('per_page', $default);

        return in_array($perPage, [10, 20, 50, 100], true) ? $perPage : $default;
    }
}
