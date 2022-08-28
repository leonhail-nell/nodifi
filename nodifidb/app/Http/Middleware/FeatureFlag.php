<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;

class FeatureFlag
{
    public function handle($request, Closure $next, string $feature)
    {
        if (! config("features.{$feature}.enabled")) {
            abort(Response::HTTP_NOT_FOUND, 'This feature is not available.');
        }

        return $next($request);
    }
}
