<?php

namespace App\Http\Middleware;

use Closure;

class EnvNotProd
{
    /**
     * env.not.prod - Prevents access when on production environment (use this middleware for test routes and local development tools)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (\App::environment(['prod', 'production'])) {
        	return abort(404);
        }
        return $next($request);
    }
}
