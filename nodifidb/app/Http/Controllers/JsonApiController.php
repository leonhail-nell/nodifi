<?php


namespace App\Http\Controllers;

use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use App\Http\Helpers\RouteHelpers;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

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

    // runs this before the record is created
    protected function creating($request)
    {
        $errBag = ValidationEngine::validateRequest($request);

        if ($errBag)
        {
            $content = $errBag;
            $status = 400;
            $headers = [
                'Accept' => 'application/vnd.api+json',
                'Content-Type' => 'application/vnd.api+json'
            ];

            return new JsonResponse($content, $status, $headers);
        }
    }

    // runs this after the record is created
    protected function created($record, $request) {
        $this->runValidations($record);
    }

    // runs this before the record is updated
    protected function updating($record, $request) {
        $this->runValidations($record);
    }

    // for fetching of specific resource
    protected function reading($record, $request) {
        $this->runValidations($record);
    }

    private function runValidations($record)
    {
        $validate = config('models.validate');
        $resource = config('models.validate.resource');
        $allowedResources = ValidationEngine::getValidatableResources();

        if (!isset($validate) && !in_array($resource, $allowedResources)) return;

        // run non-strict rules

        $resourceId = $record->id;

        if ($resource == 'applications') {
            ValidationEngine::validateApplication($record);
        } else {
            $application = $record->application()->first();
            ValidationEngine::validateResource($application, $resource, $resourceId);
        }
    }
}
