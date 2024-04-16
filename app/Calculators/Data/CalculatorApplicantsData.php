<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\Calculators\Enums\CalculatorType;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class CalculatorApplicantsData extends Data
{
    public function __construct(
        public string $applicationId,
        public CalculatorType $type,
        #[DataCollectionOf(BusinessEntityData::class)]
        public DataCollection $businesses,
        #[DataCollectionOf(PersonEntityData::class)]
        public DataCollection $people,
    ) {
    }

    public static function fromApplicationCalculator(PartTree $tree, CalculatorType $calculatorType): static
    {
        $applicants = $tree->applicants($calculatorType->applicantTypes());

        return new static(
            applicationId: $tree->application->id,
            type: $calculatorType,
            businesses: BusinessEntityData::collection($applicants->whereInstanceOf(Business::class)),
            people: PersonEntityData::collection($applicants->whereInstanceOf(Person::class)),
        );
    }
}
