<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CIGSAccountType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $accountType;

    public ?EFContractType $EFContract;

    public ?BankAccountType $bankAccount;

    public ?string $CIGSStatus;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
