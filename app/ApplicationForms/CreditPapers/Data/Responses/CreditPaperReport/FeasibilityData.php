<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class FeasibilityData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        #[DataCollectionOf(CalculatorData::class)]
        public DataCollection $calculators,
    ) {
    }

    public static function fromBusinessAndCreditPaperData(
        Business $business,
        CreditPapers\FeasibilityData $FeasibilityData,
    ): self {
        return new static(
            id: $business->id,
            name: $business->name ?: 'Business',
            calculators: CalculatorData::collection(
                $FeasibilityData->calculatorsForModel($business)->map(
                    fn (CreditPapers\CalculatorData $calculatorData) => CalculatorData::from(
                        $business->calculators->find($calculatorData->id),
                        $calculatorData
                    )
                )
            )
        );
    }

    public static function fromPersonAndCreditPaperData(
        Person $person,
        CreditPapers\FeasibilityData $FeasibilityData,
    ): self {
        return new static(
            id: $person->id,
            name: $person->fullname() ?: 'Person',
            calculators: CalculatorData::collection(
                $FeasibilityData->calculatorsForModel($person)->map(
                    fn (CreditPapers\CalculatorData $calculatorData) => CalculatorData::from(
                        $person->calculators->find($calculatorData->id),
                        $calculatorData
                    )
                )
            )
        );
    }
}
