<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Unemployment as BaseUnemployment;
use App\Models\Application\Income;

final class Unemployment extends BaseUnemployment
{
    public static function fromIncome(Income $income): self
    {
        return new self([
            'duration' => $income->duration_in_months,
            'notes' => $income->income_kind->label,
            'endDate' => null,
        ]);
    }
}
