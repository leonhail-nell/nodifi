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
        $method = $request->method();

        $isAllowedMethod = in_array($method, ['GET']);
        $isCalculate = $request->has('calculate');

        if (!$isAllowedMethod && $isCalculate) {
            abort(400, "Calculate query is not allowed for $method requests");
        }

        if ($isAllowedMethod && $isCalculate) {
            config([
                'models.calculate' => 1
            ]);
        }
    }
}
