<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Data;

use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\Calculators\Data\CalculatorData;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonCalculatorData extends Data
{
    public function __construct(
        public PersonEntityData $person,
        #[DataCollectionOf(CalculatorData::class)]
        public DataCollection $calculators,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new static(
            person: PersonEntityData::from($person),
            calculators: CalculatorData::collect($person
                ->calculators
                ->reject->isFinancialScorecard()
                ->reject->isAmortisationCalculator()
                ->values(),
                DataCollection::class
            ),
        );
    }
}
