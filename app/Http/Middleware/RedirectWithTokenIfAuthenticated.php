<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\HandlesTokenRedirects;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class RedirectWithTokenIfAuthenticated
{
    use HandlesTokenRedirects;

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('login') && Auth::check() && $this->canRedirectWithToken($request)) {
            return Inertia::location($this->buildRedirectUrl(
                $request,
                $request->user()->createToken(''),
            ));
        }

        return $next($request);
    }
}
