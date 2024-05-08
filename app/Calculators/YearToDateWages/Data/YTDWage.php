<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Data;

use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Calculators\YearToDateWages\Enums\Type;
use App\Calculators\YearToDateWages\Requests\YTDWageCalculatorRequest;
use App\Nodifi\Money\Money;
use DateTime;
use Spatie\LaravelData\Data;

class YTDWage extends Data
{
    public function __construct(
        public DateTime $financialYearStart,
        public DateTime $paidToDate,
        public Frequency $frequency,
        public Type $type,
        public Money $income,
    ) {
    }

    public static function fromRequest(YTDWageCalculatorRequest $request): self
    {
        return new static(
            financialYearStart: new DateTime("{$request->financial_year_start}-06-30"),
            paidToDate: new DateTime($request->paid_to_date),
            frequency: Frequency::from($request->frequency),
            type: Type::from($request->type),
            income: Money::make($request->income),
        );
    }
}
