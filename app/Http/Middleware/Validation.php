<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Validation
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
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
                'models.validate' => $request->input('validate'), // # sets type of validate (app/whole application or this/record)
            ]);
        }
    }
}
