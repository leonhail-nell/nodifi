<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Data;

use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Calculators\YearToDateWages\Enums\Type;
use App\Calculators\YearToDateWages\Requests\YTDWageCalculatorRequest;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Data;

class YTDWage extends Data
{
    public function __construct(
        public CarbonInterface $financialYearStart,
        public CarbonInterface $paidToDate,
        public Frequency $frequency,
        public Type $type,
        public Money $income,
        public ?CarbonInterface $midYearStartDate,
    ) {}

    public static function fromRequest(YTDWageCalculatorRequest $request): self
    {
        return new static(
            financialYearStart: Date::parse("{$request->input('financial_year_start')}-07-01"),
            paidToDate: Date::parse($request->input('paid_to_date')),
            frequency: Frequency::from($request->input('frequency')),
            type: Type::from($request->input('type')),
            income: Money::make($request->input('income')),
            midYearStartDate: $request->input('mid_year_start_date') ? Date::parse($request->input('mid_year_start_date')) : null,
        );
    }
}
