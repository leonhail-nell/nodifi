<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BankAccountType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $BSB;

    public ?string $account;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
