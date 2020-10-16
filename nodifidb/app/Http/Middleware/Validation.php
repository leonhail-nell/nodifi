<?php

namespace App\Http\Middleware;

use Closure;

class Validation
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
        $this->checkForValidation($request);

        return $next($request);
    }

    private function checkForValidation($request)
    {
        $isAllowedMethod = in_array($request->method(), ['POST', 'PATCH', 'GET']);
        $isValidate = $request->has('validate') && ($request->input('validate') == 'app' || $request->input('validate') == 'this');

        if ($isAllowedMethod && $isValidate) {
            config([
                'models.validate' => $request->input('validate') // # sets type of validate (app/whole application or this/record)
            ]);
        }

        return;
    }
}
