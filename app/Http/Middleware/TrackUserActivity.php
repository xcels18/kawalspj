<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    public const CACHE_KEY_PREFIX = 'user_last_seen_';
    public const ONLINE_THRESHOLD_MINUTES = 5;

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $userId = Auth::id();
            $cacheKey = self::CACHE_KEY_PREFIX . $userId;

            if (! Cache::has($cacheKey)) {
                DB::table('users')
                    ->where('id', $userId)
                    ->update(['last_seen_at' => now()]);

                Cache::put($cacheKey, true, now()->addMinute());
            }
        }

        return $next($request);
    }
}
