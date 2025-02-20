<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\Incomes\Data\Responses\IncomeData;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicantData extends Data
{
    public function __construct(
        public string $id,
        public PersonDetailsData $personDetails,
        /** @var \App\ApplicationForms\Incomes\Data\Responses\IncomeData[] $currentIncomes */
        public array $currentIncomes,
        /** @var \App\ApplicationForms\Incomes\Data\Responses\IncomeData[] $previousIncomes */
        public array $previousIncomes,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            personDetails: PersonDetailsData::fromPerson($person),
            currentIncomes: $person->incomes
                ->filter(fn ($income) => $income->isCurrent() || $income->isSecondary())
                ->values()
                ->map(fn ($income) => IncomeData::fromIncomeAndPerson($income, $person))
                ->all(),
            previousIncomes: $person->incomes->filter->isPrevious()->values()->map(fn ($income) => IncomeData::fromIncomeAndPerson($income, $person))->all(),
        );
    }
}
