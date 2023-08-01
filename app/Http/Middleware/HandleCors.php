<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\HandleCors as BaseHandleCors;

class HandleCors extends BaseHandleCors
{
    public function handle($request, Closure $next)
    {
        if ($this->inExceptedArray($request)) {
            $response = $next($request);

            $response->headers->set('Access-Control-Allow-Origin', (string) $request->headers->get('Origin'));
            $response->headers->set('Access-Control-Allow-Methods', 'PATCH, GET, POST, PUT, OPTIONS, DELETE');
            $response->headers->set('Access-Control-Allow-Headers', '*,Authorization');

            return $response;
        }

        return parent::handle($request, $next);
    }

    protected function inExceptedArray($request)
    {
        return collect(config('cors.excepted_routes'))
            ->map(fn ($url) => $url !== '/' ? trim($url, '/') : $url)
            ->filter(fn ($url) => $request->fullUrlIs($url) || $request->is($url))
            ->isNotEmpty();
    }
}
