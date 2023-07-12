<?php

namespace App\Data;

use App\Tenant;
use Illuminate\Support\Str;
use Spatie\LaravelData\Data;

class TenantData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $subdomain,
        public string $nodifiCloudUrl,
        public ThemeData $theme = new ThemeData
    ) {
    }

    public static function fromTenant(Tenant $tenant): TenantData
    {
        return new self(
            $tenant->id,
            $tenant->name,
            Str::of($tenant->domains->pluck('domain')->first() ?: '')->before('.'),
            getNodifiCloudUrl(),
            ThemeData::fromTenant($tenant)
        );
    }
}
