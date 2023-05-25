<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class PersonNameType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\PersonName\Title $title;

    public ?string $otherTitle;

    public ?string $firstName;

    public ?string $middleName;

    public ?string $surname;

    public ?string $otherName;

    public ?string $alsoKnownAs;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
