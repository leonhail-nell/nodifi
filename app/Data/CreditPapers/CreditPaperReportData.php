<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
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

    public static function fromNothing(): self
    {
        return new static(
            introduction: new TextData(
                text: '',
                enabled: true,
            ),
            businessBackground: new TextData(
                text: '',
                enabled: true,
            ),
            managementExperience: new TextData(
                text: '',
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
