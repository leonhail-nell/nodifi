<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class PoBoxAddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\PoBoxType $poBoxType;

    public ?string $poBoxNumber;

    public ?string $poExchange;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
