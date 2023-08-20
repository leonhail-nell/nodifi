<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventAccessFromTenantDomains
{
    /**
     * Set this property if you want to customize the on-fail behavior.
     *
     * @var callable(\Illuminate\Http\Request, \Closure)|null
     */
    public static $abortRequest;

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->getHost(), config('tenancy.central_domains')) && ! $request->routeIs('passport.*')) {
            /** @var callable(\Illuminate\Http\Request, \Closure) */
            $abortRequest = static::$abortRequest ?? function ($request, $next) {
                abort(404);
            };

            return $abortRequest($request, $next);
        }

        return $next($request);
    }
}
