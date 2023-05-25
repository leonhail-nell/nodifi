<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class LenderType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\Application\LenderName $lenderName;

    public ?string $lenderFullName;

    public ?Enum\YesNo $existingCustomer;

    public ?AccountType $account;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
