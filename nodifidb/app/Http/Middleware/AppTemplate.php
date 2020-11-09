<?php

namespace App\Http\Middleware;

use Closure;

class AppTemplate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $this->storeTemplate($request);

        return $next($request);
    }

    private function storeTemplate($request)
    {
        if (!$request->has('template')) return;

        $this->checkMethod($request);

        config([
            'app.template' => $request->input('template')
        ]);
    }

    private function checkMethod($request)
    {
        $method = $request->method();
        $isAllowedMethod = in_array($method, ['POST', 'PATCH']);

        if (!$isAllowedMethod) {
            abort(400, "Template query is not allowed for $method requests");
        }
    }
}
