<?php

declare(strict_types=1);

namespace App\Equifax\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AuthoriseEquifax
{
    public function handle(Request $request, Closure $next): Response
    {
        Gate::allowIf((bool) $request->user()?->defaultGroup?->isEquifaxEnabled());

        return $next($request);
    }
}
