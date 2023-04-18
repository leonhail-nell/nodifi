<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Url\Url;

class AuthenticateInertiaRequests
{
    public function handle(Request $request, Closure $next)
    {
        // Redirect to login if not authenticated.
        if (empty($token = $request->header('NODIFI-TOKEN'))) {
            return response()->redirectTo($this->redirectUrl($request));
        }

        ray($token);

        // Authenticate and continue.
        return $next($request);
    }

    private function redirectUrl(Request $request): string
    {
        return Url::fromString('https:/nodifi.test/login')
            ->withQueryParameter('redirect_to', $request->fullUrl())
            ->__toString();
    }
}
