<?php

use App\Nodifi\Enum\Values\Assister;
use App\Nodifi\Money\Money;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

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
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    function debug($name, $data): void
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
        $resourceUrl = Str::after($request->url(), $namespace);

        [$resourceType, $id] = array_pad(explode('/', $resourceUrl), 2, null);

        return [$resourceType, $id, $request->fullUrl()];
    }
}

if (! function_exists('setMiddlewareData')) {
    function setMiddlewareData($class, $data, $property = 'data')
    {
        $middleware = Str::afterLast($class, '\\');

        config([
            "middleware.{$middleware}.{$property}" => $data,
        ]);
    }
}

if (! function_exists('getMiddlewareData')) {
    function getMiddlewareData($middleware, $property = 'data')
    {
        return config("middleware.{$middleware}.{$property}");
    }
}

if (! function_exists('getCurrentTenant')) {
    function getCurrentTenant(): string
    {
        return tenancy()->tenant->name ?? 'Nodifi';
    }
}

if (! function_exists('getCurrentTenantSubDomain')) {
    function getCurrentTenantSubDomain(): ?string
    {
        return Arr::first(explode('.', tenant()->domains->first()?->domain ?: '')) ?: 'app';
    }
}

if (! function_exists('getNodifiCloudUrl')) {
    function getNodifiCloudUrl(?string $path = null, array $queryParams = [])
    {
        $protocol = config('app.nodifi_cloud_protocol');
        $cloudDomain = getNodifiCloudDomain();
        $path = ltrim($path ?: '', '/');

        // We trim trailing characters in the event we have no path, no query params, or neither.
        return rtrim("{$protocol}://{$cloudDomain}/{$path}?" . http_build_query($queryParams), '?/');
    }
}

if (! function_exists('getNodifiDataUrl')) {
    function getNodifiDataUrl()
    {
        $protocol = config('app.nodifi_cloud_protocol');
        $subDomain = getCurrentTenantSubDomain();
        $domain = Arr::last(config('tenancy.central_domains'));

        return "{$protocol}://{$subDomain}.{$domain}";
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

        $queryParams = tap([], fn(&$query) => parse_str(parse_url($url, PHP_URL_QUERY), $query));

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
        return array_map(fn($value) => new $type($value), array_of_arrays($array));
    }
}

if (! function_exists('array_of_strings')) {
    /**
     * Take an array of inputs, and return an array of their string counterparts.
     *
     * @param  array<array-key, mixed>  $input
     * @param  array<array-key, string>  $only  When specified, only the given keys will be converted to strings
     * @param  array<array-key, string>  $except  When specified, all but the given keys will be converted to strings
     * @return array<array-key, mixed>
     */
    function array_of_strings(?array $input, array $only = [], array $except = []): array
    {
        if (empty($input)) {
            return [];
        }

        return collect($input)
            ->mapWithKeys(fn(mixed $value, string $key): mixed => [$key => match (true) {
                ! empty($only) && ! in_array($key, $only) => $value,
                ! empty($except) && in_array($key, $except) => $value,
                $value instanceof Money => $value->toDecimal(),
                $value instanceof Stringable => (string) $value,
                $value instanceof BackedEnum => $value->value,
                $value instanceof UnitEnum => $value->name,
                is_object($value), is_array($value) => $value,
                default => (string) $value,
            }])
            ->toArray();
    }
}

if (! function_exists('getGroupSlug')) {
    function getGroupSlug($mixedData = []): ?string
    {
        /** @var \App\Models\Application\Application|null */
        $application = data_get($mixedData, 'application');

        if ($application) {
            if (! ($application->group->activeEmailTheme->slug ?? null)) {
                return null;
            }

            return $application->group->activeEmailTheme->slug;
        }

        return auth()->user()
            ?->load('groups.activeEmailTheme')
            ?->groups
            ?->first()
            ?->activeEmailTheme
            ?->slug;
    }
}

if (! function_exists('getDefaultAssister')) {
    function getDefaultAssister()
    {
        $tenant = str_replace(' ', '', strtolower(getCurrentTenant()));

        return Assister::tryFrom(config("tenants.{$tenant}.assisters.default"));
    }
}

if (! function_exists('getCurrentTenantDomain')) {
    function getCurrentTenantDomain(): ?string
    {
        return tenant()->domains->first()?->domain;
    }
}

if (! function_exists('isAfx')) {
    function isAfx(): bool
    {
        return Str::of(request()->header('host'))->contains(config('app.afx_domains'));
    }
}

if (! function_exists('isNodifi')) {
    function isNodifi(): bool
    {
        return ! isAfx();
    }
}

if (! function_exists('isAssetFinanceExchange')) {
    function isAssetFinanceExchange()
    {
        $host = explode('.', request()->getHost())[0];
        /* $domains = config('app.afx_domains', ['']); */
        $domains = ['react'];

        foreach ($domains as $domain) {
            if (str_contains($host, $domain)) {
                return true;
            }
        }

        return false;
    }
}

if (! function_exists('isNodifiPortal')) {
    function isNodifiPortal()
    {
        $host = explode('.', request()->getHost())[0];
        /* $domains = config('app.afx_domains', ['']); */
        $domains = ['nodifiportal'];

        foreach ($domains as $domain) {
            if (str_contains($host, $domain)) {
                return true;
            }
        }

        return false;
    }
}

if (! function_exists('isPartnerPortal')) {
    function isPartnerPortal()
    {
        $host = request()->getHost();
        $domains = config('app.partner_portal_domains', ['']);

        foreach ($domains as $domain) {
            if (! empty($domain) && str_contains($host, $domain)) {
                return true;
            }
        }

        return false;
    }
}

if (! function_exists('isInertia')) {
    function isInertia()
    {
        return ! isAssetFinanceExchange() && ! isPartnerPortal() && ! isNodifiPortal();
    }
}
