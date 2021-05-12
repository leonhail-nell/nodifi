<?php

namespace App\Http\Middleware;

use App\Nodifi\Service;
use Closure;

class NodifiServices
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        Service::$queryParams = $request->query();
        
        return $next($request);
    }
}
