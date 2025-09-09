<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Application\Group;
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
        if ($domain = PlatformDomain::with('platform')->firstWhere('domain', $request->host())) {
            if ($domain->platform->isNodifi() && ! nodifiPortalLottery() && ! app()->runningUnitTests()) {
                return $next($request);
            }

            Context::add('platform', $domain->platform);
            Context::add('platform-domain', $domain);

            if ($domain->group_id) {
                Context::add('platform-group', Group::find($domain->group_id));
            }
        }

        return $next($request);
    }
}
