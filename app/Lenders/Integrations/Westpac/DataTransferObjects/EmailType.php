<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class EmailType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $emailAddress;

    public ?Enum\YesNo $preferredContactMethod;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
