<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResourceLinks
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($hasLinks = $request->has('links')) {
            $links = array_filter(explode(',', $request->links));

            config([
                'json-api-v1.schema.resource.links' => empty($links) ? $hasLinks : in_array('self', $links),
                'json-api-v1.schema.relationships.show_self' => empty($links) ? $hasLinks : in_array('self', $links),
                'json-api-v1.schema.relationships.show_related' => empty($links) ? $hasLinks : in_array('related', $links),
            ]);
        }

        return $next($request);
    }
}
