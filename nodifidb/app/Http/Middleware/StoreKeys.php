<?php

namespace App\Http\Middleware;

use Closure;

class StoreKeys
{
    private $keys;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $this->keys = $request->input('key');

        setMiddlewareData(self::class, $this->keys, 'keys');

        $guids = $this->keys['guid'] ?? null;

        setMiddlewareData(self::class, array_filter(explode(',', $guids)), 'keys.guids');

        return $next($request);
    }
}
