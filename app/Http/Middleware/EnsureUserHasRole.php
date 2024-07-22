<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response|RedirectResponse
    {
        if (! $request->user()->hasRole($role)) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
