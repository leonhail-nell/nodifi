<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Middleware\Authenticate as Auth;
use Illuminate\Http\Request;

class AuthenticateWithGuest extends Auth
{
    /**
     * * OVERWRITTEN to allow guest token
     * Determine if the user is logged in to any of the given guards.
     *
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function authenticate($request, array $guards)
    {
        if (empty($guards)) {
            $guards = [null];
        }

        foreach ($guards as $guard) {
            $authGuard = $this->auth->guard($guard);

            if ($authGuard->check()) {
                return $this->auth->shouldUse($guard);
            }

            if ($authGuard->guest() && config('auth.token.active')) {
                return;
            } elseif (config('auth.token.invalid')) {
                throw new AuthenticationException('Invalid Token.', $guards);
            }
        }

        parent::authenticate($request, $guards);
    }

    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }
}
