<?php

namespace App\Http\Helpers\Business\RuleReader;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

class AuthScope
{

    private $origin;
    private $middlewares;

    public function __construct()
    {
        $this->origin      = request()->headers->get('origin');
        $this->middlewares = $this->setMiddlewares();
    }

    private function haveCustomConfig()
    {
        if($this->origin) {
            $originScope = Config::get('business.authscope.api.' . $this->origin);
            if ($originScope) {
                return true;
            }
        }
        return false;
    }

    private function setMiddlewares()
    {
        if (!request()->headers->get('authorization') && $this->haveCustomConfig()) {
            return $this->getCustomMiddlewares();
        }

        return $this->getDefaultMiddlewares();
    }

    private function getDefaultMiddlewares()
    {
        $route            = Route::currentRouteName();
        $defaultMiddlware = Config::get('business.authscope.api.default.' . explode('*', $route)[0]);

        if ($defaultMiddlware !== null) {
            return $defaultMiddlware;
        }

        return 'auth:api';
    }

    private function getCustomMiddlewares()
    {
        $originScope = Config::get('business.authscope.api.' . $this->origin);
        if (isset($originScope['noauth'])) {
            $noauthRoutes = $originScope['noauth'][strtolower(request()->method())];
            $route        = Route::currentRouteName();
            $routeBase    = explode('-', $route)[0];
            if (in_array($routeBase, $noauthRoutes)) {
                return [];
            }
            return 'auth:api';
        }

        return 'auth:api';
    }

    public function middlewares()
    {
        return $this->middlewares;
    }
}
