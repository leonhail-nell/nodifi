<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class EFContractType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $accountNumber;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
