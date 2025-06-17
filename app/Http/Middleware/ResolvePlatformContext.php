<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Application\Platform;
use App\Models\Application\PlatformDomain;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Symfony\Component\HttpFoundation\Response;

class ResolvePlatformContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $domain = PlatformDomain::with('platform')->where([
            'domain' => $request->host(),
        ])->first();

        if ($domain) {
            Context::add('platform', $domain->platform);
            Context::add('platform-domain', $domain);

            app()->singleton(Platform::class, fn () => $domain->platform);
            app()->singleton(PlatformDomain::class, fn () => $domain);
        }

        return $next($request);
    }
}
