<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\SelfEmployment as BaseSelfEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\SelfEmployment\Entity;
use App\Models\Application\Income;

final class SelfEmployment extends BaseSelfEmployment
{
    public static function fromIncome(Income $income): self
    {
        return new self([
            'duration' => $income->duration_in_months,
            'endDate' => $income->end_date,
            'occupation' => $income->nature_of_business,
            'entity' => Entity::fromIncome($income),
        ]);
    }
}
