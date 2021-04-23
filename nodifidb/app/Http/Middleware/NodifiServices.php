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

        $services = Service::list();

        $method = $request->method();
        foreach($services as $service) {

            if ($service->cannotRun()) continue;

            if ($service->isMethodForbidden($method)) {

                $forbiddenMethods = strtoupper(implode(',', $service->forbiddenHttpMethods()));
                abort(400, "Query service '{$service->name()}' failed. Services cannot be run on $forbiddenMethods request(s).");
            }
        }

        return $next($request);
    }
}
