<?php

declare(strict_types=1);

namespace App;

use Illuminate\Foundation\Vite as BaseVite;

class Vite extends BaseVite
{
    protected function assetPath($path, $secure = null)
    {
        // Vite assets should be accessed globally as we do not compile them
        // per-tenant.
        // https://tenancyforlaravel.com/docs/v3/tenancy-bootstrappers/#assets
        return global_asset($path, $secure);
    }
}
