<?php


namespace App\Http\Controllers;

use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use Illuminate\Support\Facades\Config;

class JsonApiController extends JAC
{
    public function __construct()
    {
        $origin = request()->headers->get('origin');
        $method = request()->method();
        //
        $routeName = request()->route()->getName();
        $noauths = Config::get('business.authscope.api.noauth');

        if(isset($noauths[$origin])) {
            $accessibleRoutes = $noauths[$origin][$method];
            if(!in_array($routeName, $accessibleRoutes)) {
                $this->authenticate();
            }
        } else {
            $middleware = Config::get('business.authscope.api.default');
            if(array_key_exists($routeName, $middleware)) {
                $this->middleware($middleware[$routeName]);
            } else {
                $this->authenticate();
            }
        }
    }
}
