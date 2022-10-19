<?php

namespace App\Http\Middleware;

use Closure;

class InternalOnly
{
    const IP_WHITELIST = [

        // pga - edwardstown office

        '203.220.101.30',

        // Nodifi - Netley
        '27.33.118.226',

        // Manila devs (dynamic)

        '110.54.240.106', 	// paul
        '119.94.140.77', 	// pao
        '152.32.111.144', 	// joy
        '103.91.143.97',	// ralph
        '112.206.142.67',	// karl

        // dave Hallets (dynamic)

        '182.239.145.208',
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
