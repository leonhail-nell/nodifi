<?php

namespace App\Http\Middleware;

use App\Enums\RequestHeader;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class IdentifyRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (is_null($uuid = $request->headers->get(RequestHeader::RequestId->value))) {
            $uuid = (string) Str::uuid7();

            $request->headers->set(RequestHeader::RequestId->value, $uuid);
        }

        return tap($next($request), function ($response) use ($uuid) {
            $response->headers->set(RequestHeader::RequestId->value, $uuid);
        });
    }
}
