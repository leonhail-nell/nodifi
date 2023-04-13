<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class InternalOnly
{
    public const IP_WHITELIST = [
        // Nodifi - Netley
        '27.33.118.226',
        // Lisa
        '101.186.129.123',
        // LMG Melbourne Office
        '103.12.130.163',
    ];

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! App::isLocal() && ! in_array($request->ip(), static::IP_WHITELIST)) {
            abort(403, 'Forbidden. Internal Access Only. Please speak to your Manager.');
        }

        return $next($request);
    }
}
