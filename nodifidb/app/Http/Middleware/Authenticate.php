<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Middleware\Authenticate as Auth;

class Authenticate extends Auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string[]  ...$guards
     * @return mixed
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    public function handle($request, Closure $next, ...$guards)
    {
        if (! app()->isLocal() || in_array('api', $guards)) {
            if (in_array($request->getHost(), config('tenancy.central_domains'))) {
                config(['database.default' => 'central']);
            }
        }

        $this->authenticate($request, $guards);

        return $next($request);
    }

    /**
     * * OVERWRITTEN to allow guest token
     * Determine if the user is logged in to any of the given guards.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function authenticate($request, array $guards)
    {
        if (empty($guards)) {
            $guards = [null];
        }

        foreach ($guards as $guard) {
            ($authGuard = $this->auth->guard($guard))->check();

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
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function redirectTo($request)
    {
        return 'login';
    }
}
