<?php

namespace App\Data;

use App\Tenant;
use Spatie\LaravelData\Data;

class TenantData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $domain,
        public TenantThemeData $theme = new TenantThemeData()
    ) {
    }

    public static function fromTenant(Tenant $tenant): TenantData
    {
        return new self(
            $tenant->id,
            $tenant->name,
            $tenant->domains->pluck('domain')->first(),
            TenantThemeData::fromTenant($tenant)
        );
    }
}
