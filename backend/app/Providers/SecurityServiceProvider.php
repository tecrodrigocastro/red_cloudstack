<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class SecurityServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for(
            'cloudstack-write',
            fn (Request $request) => Limit::perMinute((int) config('cloudstack.rate_limit_write'))
                ->by($request->user()?->getAuthIdentifier() ?? $request->ip()),
        );
    }
}
