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
    public function handle($request, Closure $next, $path = 'api')
    {
        if ($user = Auth::user())
        {
            /**
             * note:
             * * uncomment when roles are applied
             */
            // if ($user->roles()->whereIn('id', ['1-1', '7-1'])->exists()) {
                $path = 'api/docs/v1';
            // }

            return redirect($path);
        }

        return $next($request);
    }
}
