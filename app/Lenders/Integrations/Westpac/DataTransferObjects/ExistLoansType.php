<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ExistLoansType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ExistLoanType[]|null */
    public ?array $existLoan;
}
