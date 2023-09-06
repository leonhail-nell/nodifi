<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NovaForceTwoFa
{
    private array $except = ['admin/nova-two-factor', '/', 'admin', 'admin/login', 'admin/password/reset', 'admin/password/email', 'admin/logout'];

    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isLocal()) {
            return $next($request);
        }

        if (tenancy()->initialized) {
            return $next($request);
        }

        if (! config('nova-two-factor.enabled') || in_array($request->path(), $this->except) || str_contains($request->url(), 'two-factor')) {
            return $next($request);
        }

        if (! $request->user()?->twoFa?->google2fa_enable) {
            return redirect('/admin/nova-two-factor');
        }

        return $next($request);
    }
}
