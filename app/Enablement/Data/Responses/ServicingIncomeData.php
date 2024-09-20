<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ServicingIncomeData extends Data
{
    public function __construct(
        public string $id,
        public Money $monthlyAmount,
    ) {}

    public static function fromIncomeAndPerson(Income $income, Person $person): self
    {
        return new self(
            id: $person->id,
            monthlyAmount: match (true) {
                IncomeSplit::make($income)->isSplit() && $person->isPrimaryApplicant() => IncomeSplit::make($income)->primarySplitMonthlyAmount(),
                IncomeSplit::make($income)->isSplit() && $person->isSecondaryPerson() => IncomeSplit::make($income)->secondarySplitMonthlyAmount(),
                default => Money::make($income->total_monthly_amount),
            },
        );
    }
}
