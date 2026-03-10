<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeasibilityUserData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        #[DataCollectionOf(FeasibilityCalculatorData::class)]
        public DataCollection $tools,
    ) {}

    public static function fromPersonAndCreditPaperData(
        Person $person,
        CreditPapers\FeasibilityData $feasibilityData,
    ): self {
        return new self(
            id: $person->id,
            name: $person->display_name,
            tools: FeasibilityCalculatorData::collect($feasibilityData->calculatorsForModel($person)->map(
                fn ($calculatorData) => FeasibilityCalculatorData::from(
                    $person->calculators->find($calculatorData->id),
                    $calculatorData
                )
            ), DataCollection::class)
        );
    }
}
