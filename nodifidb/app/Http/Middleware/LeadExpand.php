<?php

namespace App\Http\Middleware;

use Closure;

class LeadExpand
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
        $this->expandLead($request);

        return $next($request);
    }

    private function expandLead($request)
    {
        if (!$request->has('run-expand')) return;

        $this->checkMethod($request);

        config([
            'lead.expand' => $request->input('run-expand')
        ]);
    }

    private function checkMethod($request)
    {
        $method = $request->method();
        $isAllowedMethod = in_array($method, ['PATCH']);

        if (!$isAllowedMethod) {
            abort(400, "Run-expand query is not allowed for $method requests");
        }
    }
}
