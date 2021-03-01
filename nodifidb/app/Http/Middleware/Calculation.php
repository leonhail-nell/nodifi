<?php

namespace App\Http\Middleware;

use Closure;

class Calculation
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
        $this->checkForCalculation($request);

        return $next($request);
    }

    private function checkForCalculation($request)
    {
        $isAllowedMethod = in_array($request->method(), ['POST', 'PATCH', 'GET']);
        $isCalculate = $request->has('calculate');

        if ($isAllowedMethod && $isCalculate) {
            config([
                'models.calculate' => 1 // # sets type of calculate. Currently, we only have for the whole application
            ]);
        }

        return;
    }
}
