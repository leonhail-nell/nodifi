<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FeatureFlag
{
    public function handle(Request $request, Closure $next, string $feature): \Symfony\Component\HttpFoundation\Response
    {
        abort_unless(
            config("features.{$feature}.enabled") === true,
            Response::HTTP_NOT_FOUND,
            'This feature is not available.'
        );

        return $next($request);
    }
}
