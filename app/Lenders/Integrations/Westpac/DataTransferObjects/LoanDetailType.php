<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class LoanDetailType extends DataTransferObject
{
    public string $UniqueID;

    public ?LoansType $loans;

    public ?RepresentationType $representation;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
