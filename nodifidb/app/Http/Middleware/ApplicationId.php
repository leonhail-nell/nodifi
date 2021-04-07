<?php

namespace App\Http\Middleware;

use App\Http\Helpers\JsonApi\Resources;
use Closure;

class ApplicationId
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

        list($resourceType, $id, $requestUrl) = parseUrl($request);

        $resource = Resources::getClass($resourceType);

        // * Check if GUID is passed to an applications request
        if ($resourceType == 'applications')
        {
            if (is_numeric($id) && $resource::where('id', $id)->exists())
            {
                return $next($request);
            }
            else if (($app = $resource::where('guid', $id)) && $app->exists())
            {
                $url = preg_replace('/\b'. $resourceType .'\/'. $id .'\b/', "$resourceType/{$app->first()->id}", $requestUrl);

                return redirect($url);
            }
            else {
                abort(404, "Application not found with ID / GUID: $id");
            }
        }

        return $next($request);
    }
}
