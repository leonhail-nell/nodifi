<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ExistLoansType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ExistLoanType[]|null */
    public ?array $existLoan;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
