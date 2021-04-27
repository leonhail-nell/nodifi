<?php

namespace App\Http\Middleware;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;
use App\Permission;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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

        if (strtolower($request->method()) == 'post' || $this->userHasPermissions($request, $resourceType)) return $next($request);

        $resource = Resources::getClass($resourceType);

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
        }
        else if (is_null($id) && $request->has('key')) {
            $this->getGuid($request);
        }

        return $next($request);
    }

    private function userHasPermissions($request, $resourceType) {

        try
        {
            (new BaseAuthorizer)->authenticate();

            $user = Auth::user();
            $method = strtolower($request->method());
            $action = Permission::HTTP_METHOD_ACTIONS[$method] ?? null;

            if (is_null($action)) abort(400, "Undefined HTTP Method [$action]");

            if ($user->hasPermission($action, $resourceType, 'all')) return true;
        }
        catch (\Throwable $th) {
            //throw $th;
        }
    }

    private function validateAppGuid($app, $request, $resourceType)
    {
        if ($app->exists() && $app->isGuest())
        {
            if ($request->missing('key')) {
                abort(403, 'Key is required for access.');
            }

            $guid = $this->getGuid($request);

            if ($app->guid !== $guid) {
                abort(403, "Key is incorrect for this record.");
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
