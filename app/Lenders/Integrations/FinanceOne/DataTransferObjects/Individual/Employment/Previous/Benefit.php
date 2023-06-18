<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Benefit as BaseBenefit;
use App\Lenders\Integrations\FinanceOne\Enum\BenefitType;
use App\Models\Application\Income;

final class Benefit extends BaseBenefit
{
    public static function fromIncome(Income $income): self
    {
        return new self([
            'duration' => $income->duration_in_months,
            'endDate' => $income->end_date,
            'benefitType' => BenefitType::fromNodifi($income->income_kind),
        ]);
    }
}
