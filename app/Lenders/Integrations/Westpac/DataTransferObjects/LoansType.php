<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class LoansType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\LoanType[]|null */
    public ?array $loan;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
