<?php

namespace App\Http\Middleware;

use App\Nodifi\Service;
use App\Nodifi\Services\GreetingService;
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
        Service::$request = $request;

        $this->checkMethodForQueryService();

        /**
         * !! DO NOT ADD QUERY SERVICES HERE !!
         *
         * ! SAMPLE ONLY - Place your Query Services in the resource's controller/adapter hooks
         */
        $greetingService = new GreetingService('Nodifi Services - Middleware says: Hello');
        $greetingService->run();

        return $next($request);
    }

    private function checkMethodForQueryService()
    {
        $services = Service::list();

        foreach ($services as $service) {
            $service->cannotRun();
        }
    }
}
