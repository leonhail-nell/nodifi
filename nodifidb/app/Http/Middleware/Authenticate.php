<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Auth;
use Illuminate\Auth\AuthenticationException;

class Authenticate extends Auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return mixed
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    public function handle($request, Closure $next, ...$guards)
    {
        if (config('app.env') != 'local' || in_array('api', $guards))
        {
            if ($request->getHost() == config('tenancy.central_domain')) {
                config(['database.default' => 'central']);
            }

            $this->authenticate($request, $guards);
        }

        return $next($request);
    }
    
    /**
     * * OVERWRITTEN to allow guest token
     * Determine if the user is logged in to any of the given guards.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array  $guards
     * @return void
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function authenticate($request, array $guards)
    {
        if (empty($guards)) {
            $guards = [null];
        }

        foreach ($guards as $guard)
        {
            $authGuard = $this->auth->guard($guard);

            if ($authGuard->check()) {
                return $this->auth->shouldUse($guard);
            }
            else if ($authGuard->guest() && config('auth.token.active')) {
                return;
            }
            else if (config('auth.token.invalid')) {
                throw new AuthenticationException('Invalid Token.', $guards);
            }
        }

        $this->unauthenticated($request, $guards);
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
