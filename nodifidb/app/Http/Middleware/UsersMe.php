<?php

namespace App\Http\Middleware;

use App\JsonApi\V1\BaseAuthorizer;
use Closure;
use CloudCreativity\LaravelJsonApi\Document\Error;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Neomerx\JsonApi\Exceptions\JsonApiException;

class UsersMe
{
    /**
     * @param  \Illuminate\Http\Reqadadauest  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $namespace = config('json-api-v1.url.namespace');
        $requestUrl = $request->url();
        $resourceUrl = Str::after($requestUrl, $namespace);
        list($resourceType, $user) = array_pad(explode('/', $resourceUrl), 2, null);

        if ($resourceType != 'users' || $user != 'me') return $next($request);

        (new BaseAuthorizer)->authenticate();

        $user = Auth::user();

        if (is_null($user)) {
            $error = Error::create([
                'title' => "Resource user does not exist.",
                'status' => '404',
            ]);

            throw new JsonApiException($error, 404);
        }

        $url = preg_replace('/\busers\/me\b/', "users/{$user->id}", $requestUrl);

        /**
         * note:
         *
         * * OTHER NOTES
         * api:v1:users.[index,create,read,update,delete]
         * api:v1:users.relationships.[relationship]
         * api:v1:users.relationships.[relationship].[read (GET),add(POST),remove(DELETE),replace(PATCH)]
         *
         * route('api:v1:users.read', ['record' => 1])
         */

        return redirect($url);
    }
}
