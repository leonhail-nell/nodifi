<?php


namespace App\Http\Controllers;

use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use App\Http\Helpers\RouteHelpers;
use App\Nodifi\ValidationEngine\ValidationEngine;

class JsonApiController extends JAC
{
    public function __construct()
    {
        $origin = request()->headers->get('origin');
        $method = request()->method();
        //
        $routeName = Route::currentRouteName();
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
                if (!RouteHelpers::isCLI()) {
                    $this->authenticate();
                }
            }
        }
    }

    // --- HOOKS -------------------------------------------------------------------
    // https://laravel-json-api.readthedocs.io/en/latest/basics/controllers/

    // for both creation and update of resource
    protected function saved($record, $request) {
        $this->runValidations('saved', $record, $request);
    }

    // for fetching of resources
    // protected function searched($results, $request) {
    //     $this->runValidations('searched', $results, $request);
    // }

    // for fetching of specific resource
    protected function didRead($results, $request) {
        $this->runValidations('didRead', $results, $request);
    }

    private function runValidations($type, $data, $request)
    {
        $validate = config('models.validate');
        $resource = config('models.validate.resource');
        $allowedResources = ValidationEngine::getValidatableResources();

        if (!isset($validate) && !in_array($resource, $allowedResources)) return;

        // run non-strict rules

        $resourceId = $data->id;

        if ($resource == 'applications') {
            ValidationEngine::validateApplication($data);
        } else {
            $application = $data->application()->first();
            ValidationEngine::validateResource($application, $resource, $resourceId);
        }
    }
}
