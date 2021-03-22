<?php

namespace App\Http\Middleware;

use App\Http\Helpers\JsonApi\Resources;
use Closure;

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
                $this->validateGuid($app, $request);
            }
        }

        return $next($request);
    }

    private function validateGuid($app, $request)
    {
        if ($app->exists() && $app->isGuest())
        {
            if ($request->missing('guid')) {
                config([
                    'guest.error' => true,
                    'guest.error.message' => 'Cannot access guest resources without App GUID.'
                ]);

                return;
            }

            $guid = $request->input('guid');

            if ($app->guid !== $guid) {
                config([
                    'guest.error' => true,
                    'guest.error.message' => 'GUID does not match Guest App\'s'
                ]);

                return;
            }
        }
    }
}
