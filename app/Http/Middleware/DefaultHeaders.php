<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DefaultHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->hasHeader('Accept')) {
            $request->headers->set('Accept', 'application/json');
        }

        if (! $request->hasHeader('Content-Type')) {
            $request->headers->set('Content-Type', 'application/json');
        }

        return $next($request);
    }
}
