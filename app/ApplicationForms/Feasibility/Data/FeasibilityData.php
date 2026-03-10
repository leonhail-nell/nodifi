<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Data;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeasibilityData extends Data
{
    public function __construct(
        #[DataCollectionOf(BusinessCalculatorData::class)]
        public DataCollection $businesses,
        #[DataCollectionOf(PersonCalculatorData::class)]
        public DataCollection $people,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new static(
            businesses: BusinessCalculatorData::collect(
                $application->businesses
                    ->filter(fn (Business $business) => $business->calculators()->exists())
                    ->values(),
                DataCollection::class
            ),
            people: PersonCalculatorData::collect(
                $application->people
                    ->filter(fn (Person $person) => $person->calculators()->exists())
                    ->values(),
                DataCollection::class
            ),
        );
    }
}
