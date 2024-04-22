<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class InternalOnly
{
    public const IP_WHITELIST = [
        // Nodifi - Netley
        '27.33.118.226',
        // LMG Melbourne Office
        '103.12.130.163',
        // Steve Sadauskas
        '203.121.197.146',
        // Colleen Benzie
        '138.217.125.162',
    ];

    /**
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! App::isLocal() && ! in_array($request->ip(), static::IP_WHITELIST)) {
            abort(403, 'Forbidden. Internal Access Only. Please speak to your Manager.');
        }

        return $next($request);
    }
}
