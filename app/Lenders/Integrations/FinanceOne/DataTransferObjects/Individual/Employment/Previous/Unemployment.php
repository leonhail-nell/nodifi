<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Unemployment as BaseUnemployment;
use App\Models\Application\Income;

final class Unemployment extends BaseUnemployment
{
    public static function fromIncome(Income $income): self
    {
        return new self([
            'duration' => $income->duration_in_months,
            'endDate' => $income->end_date,
            'notes' => $income->income_kind->label,
        ]);
    }
}
