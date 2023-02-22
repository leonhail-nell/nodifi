<?php

namespace App\Http\Middleware;

use Closure;

class InternalOnly
{
    const IP_WHITELIST = [
        // Nodifi - Netley
        '27.33.118.226',
        // Lisa
        '101.186.129.123',
        // LMG Melbourne Office
        '103.12.130.163',
    ];

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! \App::environment(['local']) && ! in_array($request->ip(), self::IP_WHITELIST)) {
            return abort(403, 'Forbidden. Internal Access Only. Please speak to your Manager.');
        }

        return $next($request);
    }
}
