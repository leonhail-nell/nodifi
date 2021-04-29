<?php

namespace App\Http\Middleware;

use Closure;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\DataHelpers as helper;
use App\Http\Helpers\DatApi\DatApiWrapper;
use Illuminate\Support\Str;


class WildcardInclude
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $namespace = config('json-api-v1.url.namespace');
        $requestFullUrl = $request->fullUrl();
        $resourceUrl = Str::after($requestFullUrl, $namespace);

        if (helper::contains('include=%2A', $resourceUrl)) { // %2A is the encoded value of *

            switch (strtolower($request->method())) {
                case 'post' :
                    list($resourceType) = array_pad(explode('?', $resourceUrl), 1, null);
                break;
                case 'delete' :
                case 'patch' :
                    list($resourceAndId) = array_pad(explode('?', $resourceUrl), 1, null);
                    list($resourceType, $resourceId) = array_pad(explode('/', $resourceAndId), 2, null);
                break;
                case 'get' :
                    list($resource) = array_pad(explode('?', $resourceUrl), 1, null);
                    if (str_contains($resource, '/')) {
                        list($resourceType, $resourceId) = array_pad(explode('/', $resource), 2, null);
                    } else {
                        $resourceType = $resource;
                    }
                break;
            }

            // retrieves the list of all relationships of the resource
            $relationships = Resources::getRelatedAliases($resourceType);

            $includeStr = '';

            foreach ($relationships as $key => $value) {
                if ($key === end($relationships)) {
                    $includeStr .= $key;
                } else  {
                    $includeStr .= $key.',';
                }
            }

            // this code updates the request passed before it is processed
            $request->query->set('include',$includeStr);
            $request->server->set('REQUEST_URI',"/api/v1/applications?include=$includeStr");
            $request->server->set('REDIRECT_QUERY_STRING',"include=$includeStr");
            $request->server->set('QUERY_STRING',"include=$includeStr");

        }
        return $next($request);
    }
}
