<?php

namespace App\Http\Middleware;

use App\Http\Helpers\JsonApi\Resources;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class WildcardInclude
{
    /**
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        [$resourceType, $id, $fullUrl] = parseUrl($request);

        if (! Str::contains($fullUrl, '%2A')) { // %2A is the encoded value of *
            return $next($request);
        }

        // retrieves the list of all relationships of the resource
        $relationships = Resources::getRelatedAliases($resourceType);

        $relationships = array_keys(Resources::getRelatedAliases($resourceType));
        $includeStr = implode(',', $relationships);

        // this code updates the request passed before it is processed
        $request->query->set('include', $includeStr);
        $request->server->set('REQUEST_URI', '/api/v1/'.$resourceType."?include={$includeStr}");
        $request->server->set('REDIRECT_QUERY_STRING', "include={$includeStr}");
        $request->server->set('QUERY_STRING', "include={$includeStr}");

        return $next($request);
    }
}
