<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields\Person as FinanceOnePerson;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Person as MacquariePerson;

/**
 * @see \App\Models\Application\Person
 */
class Person extends Lender
{
    public FinanceOnePerson $financeOne;

    public MacquariePerson $macquarie;
}
