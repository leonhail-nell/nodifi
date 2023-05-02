<?php

namespace App\Data;

use App\Tenant;
use Spatie\LaravelData\Data;

class TenantThemeData extends Data
{
    public function __construct(
        public string $logo = 'nodifi',
        public string $primaryColour = '#009CDE',
        public string $secondaryColour = '#685BC7',
        public string $tertiaryColour = '#201547'
    ) {
    }

    public static function fromTenant(Tenant $tenant): TenantThemeData
    {
        return new self(
            data_get($tenant, 'theme.logo', 'nodifi'),
            data_get($tenant, 'theme.primary_colour', '#009CDE'),
            data_get($tenant, 'theme.secondary_colour', '#685BC7'),
            data_get($tenant, 'theme.tertiary_color', '#201547')
        );
    }
}
