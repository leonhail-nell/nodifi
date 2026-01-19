<?php

declare(strict_types=1);

namespace App\ExternalApi\Enums;

enum ExternalApiScopes: string
{
    case ApplicationsRead = 'applications:read';

    case IndividualsCreate = 'individuals:create';

    case IndividualsRead = 'individuals:read';

    case PartnersCreate = 'partners:create';

    public function description(): string
    {
        return match ($this) {
            self::ApplicationsRead => 'Read application details',
            self::IndividualsCreate => 'Create individual contacts',
            self::IndividualsRead => 'Read individual contacts',
            self::PartnersCreate => 'Create partner organisations',
        };
    }
}
