<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class EmailType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $emailAddress;

    public ?YesNo $preferredContactMethod;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
