<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\CommercialEnquiry;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class CreditPaperReportData extends Data
{
    public function __construct(
        public TextData $introduction,
        public TextData $businessBackground,
        public TextData $managementExperience,
        public StructureData $structure,
        public ProposedScenarioData $proposedScenario,
        #[DataCollectionOf(BusinessData::class)]
        public DataCollection $businessDetails,
        #[DataCollectionOf(PersonData::class)]
        public DataCollection $personDetails,
        #[DataCollectionOf(FeasibilityData::class)]
        public DataCollection $businessFeasibilities,
        #[DataCollectionOf(FeasibilityData::class)]
        public DataCollection $personFeasibilities,
    ) {
    }

    public static function fromCommercialEnquiry(?CommercialEnquiry $commercialEnquiry): self
    {
        return new static(
            introduction: new TextData(
                text: $commercialEnquiry?->initial_requirements ?: '',
                enabled: true,
            ),
            businessBackground: new TextData(
                text: $commercialEnquiry?->customer_background ?: '',
                enabled: true,
            ),
            managementExperience: new TextData(
                text: $commercialEnquiry?->management_experience ?: '',
                enabled: true,
            ),
            structure: StructureData::from(),
            proposedScenario: ProposedScenarioData::from(),
            businessDetails: BusinessData::collection([]),
            personDetails: PersonData::collection([]),
            businessFeasibilities: FeasibilityData::collection([]),
            personFeasibilities: FeasibilityData::collection([])
        );
    }
}
