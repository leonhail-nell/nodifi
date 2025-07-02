<?php

declare(strict_types=1);

namespace App\Http\Middleware\Pages;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AuthoriseScenarios
{
    public function handle(Request $request, Closure $next): Response
    {
        Gate::allowIf((bool) $request->user()?->userSetting?->can_select_scenario);

        return $next($request);
    }
}
