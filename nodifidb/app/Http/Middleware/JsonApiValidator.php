<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class JsonApiValidator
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
        $routeAction = $request->route()->getAction();
        $class = explode('@', $routeAction['uses'])[0];
        $controller = new $class;
        $validations_variable = $request->route()->getActionMethod() . '_validations';
        $validations = $controller->$validations_variable;

        $validator = new \App\Http\Helpers\Validators\JSONApi();

        if(!$validator->validate($request, $validations)) {
            return Response::make($validator->errors(), 400);
        }

        return $next($request);
    }
}
