<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;

/**
 * note:
 * * solution source: https://stackoverflow.com/questions/44145080/laravel-passport-get-client-id-by-access-token
 * * Update if Passport package gets a breaking change
 */
class Debug
{
    /**
     * env.not.prod - Prevents access when on production environment (use this middleware for test routes and local development tools)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ((config('app.debug') || config('app.env') == 'local') && $request->has('debug'))
        {
            config([
                'debug.code' => $request->debug
            ]);
        }

        return $next($request);
    }
}
