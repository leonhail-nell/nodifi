<?php

namespace App\Http\Middleware;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;
use App\Permission;
use Closure;
use Illuminate\Support\Facades\Auth;

class GuestAppValidation
{
    static $isGUID = false;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        list($resourceType, $id) = parseUrl($request);

        if ($this->userHasPermissions($request, $resourceType, $id)) return $next($request);

        $resource = Resources::getClass($resourceType);

        if (strtolower($request->method()) == 'post') {
            $this->checkRelatedApplication($request);
            // $this->checkRelatedResources($request);
        }
        else {

            setMiddlewareData(self::class, [-1]);

            if (($resource = $resource::find($id)) && $resource->exists()) {

                if ($resourceType == 'applications') {
                    $app = $resource;
                }
                else if ($resource = $resource->application) {
                    $app = $resource;
                }

                if (isset($app)) {
                    $this->validateAppGuid($app, $request, $resourceType);
                }

                if (strtolower($request->method()) == 'patch') {
                    $this->checkRelatedApplication($request);
                }
            }
            else if (is_null($id) && $request->has('key')) {
                $this->getGuid($request);
            }
        }

        return $next($request);
    }

    private function checkRelatedApplication($request) {

        $data = json_decode($request->getContent(), true)['data'];
        $noRelationships = !array_key_exists('relationships', $data);

        if ( $noRelationships || !array_key_exists('application', $data['relationships']) ) return;

        $applicationId = $data['relationships']['application']['data']['id'];
        $application = Resources::getClass('applications')::find($applicationId);

        if ($application) $this->validateAppGuid($application, $request);
    }

    // * Supposed to be used to check related resource (that isn't an application). But can't relate a resource already related to an app
    // private function checkRelatedResources($request) {

    //     $data = json_decode($request->getContent(), true)['data'];
    //     $noRelationships = !array_key_exists('relationships', $data);

    //     if ( $noRelationships ) return;

    //     $relationships = $data['relationships'];

    //     foreach($relationships as $name => $relationship) {

    //         if ($name == 'application') continue;

    //         $relationship = $relationship['data'];

    //         if (array_key_exists('type', $relationship)) {
    //             $relationship = [
    //                 [
    //                     'type' => $relationship['type'],
    //                     'id' => $relationship['id'],
    //                 ],
    //             ];
    //         }

    //         foreach($relationship as $data) {

    //             $resourceType = $data['type'];
    //             $resourceId   = $data['id'];

    //             $resource = Resources::getClass($resourceType);

    //             if ( !in_array('application', array_keys(Resources::getRelatedAliases($resourceType))) ) continue;

    //             $resource = $resource::find($resourceId);
    //             $relatedApplication = $resource->application;

    //             $this->validateAppGuid($relatedApplication, $request);
    //         }
    //     }
    // }

    private function userHasPermissions($request, $resourceType, $id) {

        try
        {
            (new BaseAuthorizer)->authenticate();

            $user = Auth::user();
            $method = strtolower($request->method());
            $action = Permission::HTTP_METHOD_ACTIONS[$method] ?? null;

            if (is_null($action)) abort(400, "Undefined HTTP Method [$action]");

            $resource = Resources::getClass($resourceType)::find($id);

            $_getApp = function() use ($resource) {
                return $resource && method_exists($resource, 'application') ? $resource->application : null;
            };

            $app = ($resourceType == 'applications') ? $resource : $_getApp();

            if ( is_null($app) ) return true;

            if ($user->hasPermission($action, $resourceType, 'all')) return true;

            if ($user->hasPermission($action, $resourceType, 'organisation')) {

                $appGroup = $app->group()->first();

                if ( $appGroup->organisation && ($appGroup->organisation->id === $user->organisation->id) ) {
                    return true;
                }
            }

            if ($user->hasPermission($action, $resourceType, 'group')) {

                $appGroup = $app->group()->first();

                if ( $user->groups()->where('id', $appGroup->id)->exists() ) {
                    return true;
                }
            }
        }
        catch (\Throwable $th) {
            //throw $th;
        }
    }

    private function validateAppGuid($app, $request)
    {
        if ($app->exists() && $app->isGuest())
        {
            if ($request->missing('key')) {
                abort(403, 'Key is required for access.');
            }

            $guid = $this->getGuid($request);

            if ($app->guid !== $guid) {
                abort(403, "Key is incorrect for this/related application.");
            }
        }
    }

    private function getGuid($request)
    {
        $data = $request->input('key');
        $guid = $data['guid'] ?? null;

        if (is_null($guid)) abort(400, 'Key needs to have GUID property.');

        setMiddlewareData(self::class, explode(',', $guid));

        return $guid;
    }
}
