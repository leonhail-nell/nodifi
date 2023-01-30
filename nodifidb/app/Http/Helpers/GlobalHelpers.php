<?php

use App\Nodifi\Enum\Values\Assister;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

/*
 * note:.
 *
 * * Add functions here that can be accessed globally. An example of this is the laravel config() function.
 */
if (! function_exists('debug')) {
    /**
     * Output data from request by using debug=name in the query parameter.
     *
     * @param  string  $name
     * @param  mixed  $data
     * @return \HttpException|\NotFoundHttpException
     */
    function debug($name, $data)
    {
        // note: from Debug middelware
        if ($name == config('debug.code')) {
            abort(response($data, 418));
        }
    }
}

if (! function_exists('parseUrl')) {
    function parseUrl($request)
    {
        $namespace = config('json-api-v1.url.namespace');
        $resourceUrl = \Illuminate\Support\Str::after($request->url(), $namespace);

        [$resourceType, $id] = array_pad(explode('/', $resourceUrl), 2, null);

        return [$resourceType, $id, $request->fullUrl()];
    }
}

if (! function_exists('setMiddlewareData')) {
    function setMiddlewareData($class, $data, $property = 'data')
    {
        $middleware = \Illuminate\Support\Str::afterLast($class, '\\');

        config([
            "middleware.$middleware.$property" => $data,
        ]);
    }
}

if (! function_exists('getMiddlewareData')) {
    function getMiddlewareData($middleware, $property = 'data')
    {
        return config("middleware.$middleware.$property");
    }
}

if (! function_exists('getCurrentTenant')) {
    function getCurrentTenant()
    {
        return tenant()->data['name'] ?? 'Nodifi';
    }
}

if (! function_exists('getCurrentTenantSubDomain')) {
    function getCurrentTenantSubDomain()
    {
        $domain = Arr::first(tenant()->domains);

        return Arr::first(explode('.', $domain));
    }
}

if (! function_exists('getNodifiCloudUrl')) {
    function getNodifiCloudUrl(string $path = null, array $queryParams = [])
    {
        $protocol = config('app.nodifi_cloud_protocol');
        $cloudDomain = getNodifiCloudDomain();
        $path = ltrim($path, '/');

        // We trim trailing characters in the event we have no path, no query params, or neither.
        return rtrim("{$protocol}://{$cloudDomain}/{$path}?".http_build_query($queryParams), '?/');
    }
}

if (! function_exists('getNodifiDataUrl')) {
    function getNodifiDataUrl()
    {
        $protocol = config('app.nodifi_cloud_protocol');
        $subDomain = getCurrentTenantSubDomain();
        $domain = config('tenancy.central_domain');

        return "$protocol://$subDomain.$domain";
    }
}

if (! function_exists('getNodifiCloudDomain')) {
    function getNodifiCloudDomain(): string
    {
        return vsprintf('%s.%s', [
            getCurrentTenantSubDomain(),
            config('app.nodifi_cloud_domain'),
        ]);
    }
}

if (! function_exists('getTokenisedUrl')) {
    function getTokenisedUrl(?string $url, string $token): ?string
    {
        if (blank($url)) {
            return null;
        }

        $queryParams = tap([], fn (&$query) => parse_str(parse_url($url, PHP_URL_QUERY), $query));

        return Utils::uriFor($url)->withQuery(http_build_query(array_merge($queryParams, [
            'token' => $token,
        ])))->__toString();
    }
}

if (! function_exists('array_is_multidimensional')) {
    function array_is_multidimensional(array $array): bool
    {
        return count($array) !== count($array, COUNT_RECURSIVE);
    }
}

if (! function_exists('array_of_arrays')) {
    function array_of_arrays(?array $array = []): array
    {
        if (empty($array)) {
            return [];
        }

        if (! array_is_multidimensional($array)) {
            $array = [$array];
        }

        return $array;
    }
}

if (! function_exists('array_of')) {
    /**
     * Take an array, or array of arrays, and convert to an array of $type instances.
     *
     * @template TValue
     *
     * @param  class-string<TValue>  $type
     * @return TValue[]|null
     */
    function array_of(string $type, ?array $array = []): array
    {
        return array_map(fn ($value) => new $type($value), array_of_arrays($array));
    }
}

if (! function_exists('getGroupSlug')) {
    function getGroupSlug($mixedData = []): ?string
    {
        /** @var \App\Models\Application\Application|null */
        $application = data_get($mixedData, 'application');

        if ($application) {
            if (! ($application->group->activeEmailTheme->slug ?? null)) {
                Log::debug('Application Group doesnt have an active email theme.');

                return null;
            }

            Log::debug('Application Group Active Email Theme');

            return $application->group->activeEmailTheme->slug;
        }

        if (! auth()->check()) {
            Log::debug('No authenticated user');

            return null;
        }

        $authenticatedUser = auth()->user()->load('groups.activeEmailTheme');

        if ($authenticatedUser->groups->isEmpty()) {
            Log::debug('Authenticated User doesnt have a group.');

            return null;
        }

        if (! $authenticatedUser->groups->first()->activeEmailTheme) {
            Log::debug('Authenticated user doesnt have an active email theme.');

            return null;
        }

        Log::debug('User Active Theme');

        return $authenticatedUser->groups->first()->activeEmailTheme->slug;
    }
}

if (! function_exists('getDefaultAssister')) {
    function getDefaultAssister()
    {
        $tenant = str_replace(' ', '', strtolower(getCurrentTenant()));

        return Assister::tryFrom(config("tenants.$tenant.assisters.default"));
    }
}
