<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ExistLoanDetailType extends DataTransferObject
{
    public ?ExistLoansType $existLoans;
}
