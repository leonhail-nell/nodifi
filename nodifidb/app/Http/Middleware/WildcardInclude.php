<?php

namespace App\Http\Middleware;

use Closure;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\DataHelpers as helper;
use CloudCreativity\LaravelJsonApi\Client\GuzzleClient;
use GuzzleHttp\RedirectMiddleware;
use Illuminate\Support\Str;

class WildcardInclude
{
    /**
     * @param  \Illuminate\Http\Reqadadauest  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $namespace = config('json-api-v1.url.namespace');
        $requestFullUrl = $request->fullUrl();
        $resourceUrl = Str::after($requestFullUrl, $namespace);

        if (helper::contains('include=%2A', $resourceUrl)) { // %2A is the encoded value of *

            list($resourceType, $queryString) = array_pad(explode('?', $resourceUrl), 2, null);
            $relationships = Resources::getRelatedAliases($resourceType);
            $includeStr = '';

            foreach ($relationships as $key => $value) {
                if ($key === end($relationships)) {
                    $includeStr .= $key;
                } else  {
                    $includeStr .= $key.',';
                }
            }

            $url = str_replace("include=%2A", "include=$includeStr", $requestFullUrl);
            return redirect($url, 201, ['Accept' => 'application/json']);
        }
        return $next($request);
    }
}
