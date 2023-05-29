<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class AccountType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $accountType;

    public ?string $bsbNumber;

    public ?string $accountNumber;

    public ?string $accountName;

    public ?BranchType $branch;

    public ?YesNo $existingOverdraft;

    public ?string $productType;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
