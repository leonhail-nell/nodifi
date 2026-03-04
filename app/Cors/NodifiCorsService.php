<?php

declare(strict_types=1);

namespace App\Cors;

use App\Models\Application\PlatformDomain;
use Fruitcake\Cors\CorsService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Uri;
use Symfony\Component\HttpFoundation\Request;

final class NodifiCorsService extends CorsService
{
    public function isOriginAllowed(Request $request): bool
    {
        $origin = Uri::of((string) $request->headers->get('Origin'))->host();

        if (is_null($origin)) {
            return false;
        }

        return $this->isInPlatformDomains($origin) || $this->isExplicitlyAllowedInCorsConfig($origin);
    }

    private function isInPlatformDomains(string $origin): bool
    {
        return PlatformDomain::where('domain', $origin)->exists();
    }

    private function isExplicitlyAllowedInCorsConfig(string $origin): bool
    {
        return in_array($origin, Config::get('cors.allowed_origins'), true);
    }
}
