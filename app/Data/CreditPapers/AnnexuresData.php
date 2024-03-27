<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class AnnexuresData extends Data
{
    public function __construct(
        #[DataCollectionOf(CalculatorData::class)]
        public DataCollection $calculators,
        #[DataCollectionOf(PersonData::class)]
        public DataCollection $people,
    ) {
    }

    public static function fromDefaults(): self
    {
        return new static(
            calculators: CalculatorData::collection([]),
            people: PersonData::collection([])
        );
    }
}
