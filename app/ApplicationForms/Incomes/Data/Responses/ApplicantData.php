<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Part;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use RuntimeException;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicantData extends Data
{
    private const REQUIRED_EMPLOYMENT_YEARS = 3;

    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly KindData $kind,
        public readonly string $totalEmploymentHistory,
        public readonly bool $hasSufficientEmploymentHistory,
        public readonly Money $totalMonthlyIncome,
        #[DataCollectionOf(IncomeData::class)]
        public readonly DataCollection $currentIncomes,
        #[DataCollectionOf(IncomeData::class)]
        public readonly DataCollection $previousIncomes,
    ) {
    }

    public static function fromPersonPart(Part $part): self
    {
        throw_unless(
            $part->isPeople(),
            new RuntimeException(sprintf(
                'Cannot create applicant data as part `%s` must be for a person.',
                $part->id
            ))
        );

        $person = $part->child;

        return new static(
            id: $person->id,
            name: $person->display_name,
            kind: KindData::from($part->kind),
            totalEmploymentHistory: $person->total_employment_history->forHumans([
                'parts' => 2,
                'join' => ', ',
                'minimumUnit' => 'month',
                'options' => CarbonInterface::ROUND,
            ]),
            hasSufficientEmploymentHistory: $person->total_employment_history->y >= static::REQUIRED_EMPLOYMENT_YEARS,
            totalMonthlyIncome: $person->total_monthly_income,
            currentIncomes: IncomeData::collection($person->incomes->filter->isCurrent()->values()),
            previousIncomes: IncomeData::collection($person->incomes->filter->isPrevious()->values())
        );
    }
}
