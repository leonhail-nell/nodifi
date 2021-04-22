<?php

namespace App\Http\Middleware;

use App\Nodifi\Service;
use App\Nodifi\Services\MappingService;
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
        
        $mappinggService = new MappingService($request->route('record'));
        $mappinggService->run();

        return $next($request);
    }
}
