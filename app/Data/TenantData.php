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
        public string $nodifiDataUrl,
        public ThemeData $theme,
        public FeatureData $features,
    ) {
    }

    public static function fromTenant(Tenant $tenant): TenantData
    {
        return new self(
            $tenant->id,
            $tenant->name,
            Str::of($tenant->domains->pluck('domain')->first() ?: '')->before('.'),
            getNodifiCloudUrl(),
            getNodifiDataUrl(),
            ThemeData::from($tenant),
            FeatureData::fromConfig(),
        );
    }
}
