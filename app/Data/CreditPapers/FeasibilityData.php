<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class FeasibilityData extends Data
{
    public function __construct(
        public string $id,
        #[DataCollectionOf(CalculatorData::class)]
        public DataCollection $calculators,
        public bool $pageBreak = false,
    ) {}

    public function calculatorsForModel(Business|Person $model): DataCollection
    {
        return $this
            ->calculators
            ->filter(fn ($calculatorData) => $model
                ->calculators
                ->find($calculatorData->id)
            );
    }
}
