<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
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
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        $creditPaper->load([
            'application.businesses.calculators',
            'application.people.calculators',
        ]);

        $roleTree = PartTree::make($creditPaper->application);

        $businesses = $creditPaper->application->businesses;

        $people = $creditPaper->application->people;

        /** @var \App\Data\CreditPapers\StructureData */
        $structure = $creditPaper->report_data->structure;

        /** @var \Illuminate\Support\Collection<int, \App\Data\CreditPapers\BusinessData> */
        $businessDetails = $creditPaper->report_data->businessDetails
            ->toCollection()
            ->filter(fn ($details) => $businesses->find($details->id));

        /** @var \Illuminate\Support\Collection<int, \App\Data\CreditPapers\PersonData> */
        $personDetails = $creditPaper->report_data->personDetails
            ->toCollection()
            ->filter(fn ($details) => $people->find($details->id));

        /** @var \Illuminate\Support\Collection<int, \App\Data\CreditPapers\FeasibilityData> */
        $businessFeasibilities = $creditPaper->report_data->businessFeasibilities
            ->toCollection()
            ->filter(fn ($details) => $businesses->find($details->id));

        /** @var \Illuminate\Support\Collection<int, \App\Data\CreditPapers\FeasibilityData> */
        $personFeasibilities = $creditPaper->report_data->personFeasibilities
            ->toCollection()
            ->filter(fn ($details) => $people->find($details->id));

        return new static(
            introduction: TextData::from($creditPaper->report_data->introduction),
            businessBackground: TextData::from($creditPaper->report_data->businessBackground),
            managementExperience: TextData::from($creditPaper->report_data->managementExperience),
            structure: new StructureData(
                hasConsolidatedGroup: $roleTree->hasConsolidatedGroup(),
                scorecard: $structure->scorecard,
                annualisedDataComments: $structure->annualisedDataComments,
                financialAnalysis: $structure->financialAnalysis,
                treeStructure: $structure->treeStructure,
                includeFormulas: $structure->includeFormulas,
            ),
            proposedScenario: ProposedScenarioData::from($creditPaper->report_data->proposedScenario),
            businessDetails: BusinessData::collection(
                $businessDetails->map(
                    fn (CreditPapers\BusinessData $businessData) => BusinessData::from(
                        $businesses->find($businessData->id),
                        $businessData
                    )
                )
            ),
            personDetails: PersonData::collection(
                $personDetails->map(
                    fn (CreditPapers\PersonData $personData) => PersonData::from(
                        $people->find($personData->id),
                        $personData
                    )
                )
            ),
            businessFeasibilities: FeasibilityData::collection(
                $businessFeasibilities->map(
                    fn (CreditPapers\FeasibilityData $FeasibilityData) => FeasibilityData::from(
                        $businesses->find($FeasibilityData->id),
                        $FeasibilityData,
                    )
                )
            ),
            personFeasibilities: FeasibilityData::collection(
                $personFeasibilities->map(
                    fn (CreditPapers\FeasibilityData $FeasibilityData) => FeasibilityData::from(
                        $people->find($FeasibilityData->id),
                        $FeasibilityData,
                    )
                )
            )
        );
    }
}
