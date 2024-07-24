<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeSplitData;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InvestmentPropertyIncomeData extends Data
{
    public function __construct(
        public ?CarbonInterface $start,
        public ?Money $amount,
        public ?Frequency $frequency,
        public IncomeSplitData $split,
    ) {}

    public static function fromIncome(Income $income): self
    {
        return new self(
            start: $income->start_date,
            amount: Money::makeWhen($income->investment_income),
            frequency: Frequency::tryFromNull($income->income_period),
            split: IncomeSplitData::fromIncome($income),
        );
    }
}
