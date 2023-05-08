<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StoreKeys
{
    private $keys;

    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        $this->keys = $request->input('key');

        setMiddlewareData(self::class, $this->keys, 'keys');

        $guids = $this->keys['guid'] ?? null;

        setMiddlewareData(self::class, array_filter(explode(',', $guids)), 'keys.guids');

        return $next($request);
    }
}
