<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($user = Auth::user())
        {
            if ($this->isCentral($request)) {
                $redirectTo = 'tenant-admin';
            }
            else {
                /**
                 * note:
                 * * uncomment when roles are applied
                 */
                // if ($user && $user->roles()->whereIn('id', ['1-1', '7-1'])->exists()) {
                    $redirectTo = 'api/docs/v1';
                // }
            }

            return redirect($redirectTo);
        }

        return $next($request);
    }

    private function isCentral($request) {
        return $request->getHost() == config('tenancy.central_domain');
    }
}