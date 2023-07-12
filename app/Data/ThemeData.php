<?php

declare(strict_types=1);

namespace App\Data;

use App\Tenant;
use Spatie\LaravelData\Data;

class ThemeData extends Data
{
    public function __construct(
        public string $logo = 'lmg',
        public string $primaryColour = '#327E73',
        public string $secondaryColour = '#416A9F',
        public string $tertiaryColour = '#EA9B7B',
    ) {
    }

    public static function fromTenant(Tenant $tenant): ThemeData
    {
        return new self(
            data_get($tenant, 'theme.logo') ?: 'lmgaf',
            data_get($tenant, 'theme.primary_colour') ?: '#327E73',
            data_get($tenant, 'theme.secondary_colour') ?: '#416A9F',
            data_get($tenant, 'theme.tertiary_color') ?: '#EA9B7B'
        );
    }
}
