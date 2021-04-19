<?php

namespace App\Http\Middleware;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;
use App\Permission;
use Closure;
use Illuminate\Support\Facades\Auth;

class GuestAppValidation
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
        if (strtolower($request->method()) == 'post') return $next($request);

        list($resourceType, $id) = parseUrl($request);

        $resource = Resources::getClass($resourceType);

        if (($resource = $resource::find($id)) && $resource->exists())
        {
            if ($resourceType == 'applications') {
                $app = $resource;
            }
            else if ($resource = $resource->application) {
                $app = $resource;
            }

            if (isset($app)) {
                $this->validateGuid($app, $request, $resourceType);
            }
        }

        return $next($request);
    }

    private function validateGuid($app, $request, $resourceType)
    {
        try
        {
            (new BaseAuthorizer)->authenticate();

            $user = Auth::user();
            $method = strtolower($request->method());
            $action = Permission::HTTP_METHOD_ACTIONS[$method] ?? null;

            if (is_null($action) || $user->hasPermission($action, $resourceType, 'all')) return;
        }
        catch (\Throwable $th) {
            //throw $th;
        }

        if ($app->exists() && $app->isGuest())
        {
            if ($request->missing('key')) {
                abort(403, 'Cannot access guest resources without App GUID.');
            }

            $data = $request->input('key');
            $guid = $data['guid'];

            if ($app->guid !== $guid) {
                abort(403, "GUID does not match Guest App's");
            }
        }
    }
}
