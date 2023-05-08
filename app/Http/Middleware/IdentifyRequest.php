<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class IdentifyRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (is_null($uuid = $request->headers->get('X-Request-ID'))) {
            $uuid = (string) Str::uuid();

            $request->headers->set('X-Request-ID', $uuid);
        }

        return tap($next($request), function ($response) use ($uuid) {
            $response->headers->set('X-Request-ID', $uuid);
        });
    }
}
