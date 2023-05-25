<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class NonStdAddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $nonStdAddressDetail;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
