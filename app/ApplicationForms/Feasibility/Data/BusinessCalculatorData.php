<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Data;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Calculators\Data\CalculatorData;
use App\Data\Data;
use App\Models\Application\Business;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessCalculatorData extends Data
{
    public function __construct(
        public BusinessData $business,
        #[DataCollectionOf(CalculatorData::class)]
        public DataCollection $calculators,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new static(
            business: BusinessData::from($business),
            calculators: CalculatorData::collect($business
                ->calculators
                ->reject->isFinancialScorecard()
                ->reject->isAmortisationCalculator()
                ->values(),
                DataCollection::class
            ),
        );
    }
}
