<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AuthoriseIntegrations
{
    public function handle(Request $request, Closure $next): Response
    {
        Gate::allowIf((bool) $request->user()?->userSetting?->can_select_integrations);

        return $next($request);
    }
}
