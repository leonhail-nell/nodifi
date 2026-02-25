<?php

declare(strict_types=1);

namespace App\Cors;

use App\Models\Application\PlatformDomain;
use Fruitcake\Cors\CorsService;
use Illuminate\Support\Uri;
use Symfony\Component\HttpFoundation\Request;

final class NodifiCorsService extends CorsService
{
    public function isOriginAllowed(Request $request): bool
    {
        $origin = Uri::of((string) $request->headers->get('Origin'))->host();

        return ! is_null($origin) && PlatformDomain::where('domain', $origin)->exists();
    }
}
