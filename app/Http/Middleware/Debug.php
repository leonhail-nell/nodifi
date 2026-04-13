<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * note:
 * * solution source: https://stackoverflow.com/questions/44145080/laravel-passport-get-client-id-by-access-token
 * * Update if Passport package gets a breaking change.
 */
class Debug
{
    /**
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ((config('app.debug') || config('app.env') == 'local') && $request->has('debug')) {
            config([
                'debug.code' => $request->input('debug'),
            ]);
        }

        return $next($request);
    }
}
