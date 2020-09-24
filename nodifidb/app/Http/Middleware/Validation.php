<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;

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
        $isValidate = $request->has('validate') && $request->input('validate') == 1;

        if ($isAllowedMethod && $isValidate)
        {
            config([
                'models.validate' => true,
                'models.validate.resource' => $this->getResourceFromUrl(),
            ]);
        }

        return;
    }

    private function getResourceFromUrl() {
        $namespace = config('json-api-v1.url.namespace');
        $resource = explode($namespace, url()->current())[1];
        $resource = explode('/', $resource)[0];

        return $resource;
    }
}
