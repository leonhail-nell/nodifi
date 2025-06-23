<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveInvestmentPropertyRequest;
use App\ApplicationForms\People\Requests\UpdatePersonRequest;
use App\Data\Data;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

class UpdateIncomeData extends Data
{
    public function __construct(
        public Optional|string|null $kind_id,
        public Optional|string|null $start_date,
        public Optional|string|null $employment_job_status,
        public Optional|string|null $investment_income,
        public Optional|string|null $income_period,
        public Optional|int $primary_income_split,
    ) {}

    public static function fromUpdatePersonRequest(UpdatePersonRequest $request): self
    {
        return static::defaultOptional([
            'kind_id' => $request->optional('personalDetails.employmentType'),
            'start_date' => $request->optional(
                'personalDetails.employmentStartDate',
                fn () => $request->localDate('personalDetails.employmentStartDate'),
            ),
            'employment_job_status' => $request->optional('personalDetails.employmentJobStatus'),
        ]);
    }

    public static function fromSaveInvestmentPropertyRequest(SaveInvestmentPropertyRequest $request): self
    {
        return static::defaultOptional([
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'start_date' => $request->optional(
                'income.start',
                fn () => $request->localDate('income.start'),
            ),
            'investment_income' => $request->optional(
                'income.amount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'income_period' => $request->optional('income.frequency'),
            'primary_income_split' => match (true) {
                $request->isForPrimaryPerson() => 100,
                $request->isForSecondaryPerson() => 0,
                default => $request->optional('income.split.primary.percentage') ?: 100,
            },
        ]);
    }

    public static function fromSaveInvestmentPropertyRequestForCommercialAsset(SaveInvestmentPropertyRequest $request): self
    {
        return static::defaultOptional([
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'start_date' => $request->optional(
                'income.start',
                fn () => $request->localDate('income.start'),
            ),
            'investment_income' => $request->optional(
                'income.amount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'income_period' => $request->optional('income.frequency'),
        ]);
    }
}
