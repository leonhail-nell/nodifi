<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;

class FeatureFlag
{
    public function handle($request, Closure $next, string $feature)
    {
        dump(tenant()->features);

        abort_unless(
            config("features.{$feature}.enabled") === true,
            Response::HTTP_NOT_FOUND,
            'This feature is not available.'
        );

        return $next($request);
    }
}
