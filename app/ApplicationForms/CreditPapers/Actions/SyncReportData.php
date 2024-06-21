<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Actions;

use App\Data\CreditPapers as Data;
use App\Data\CreditPapers\CreditPaperReportData;
use App\Models\Application\Business;
use App\Models\Application\CreditPaper;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;

/**
 * A credit paper's data can become "out of sync" with the rest of the application
 * if a user has added or removed businesses, tools, or people since the credit
 * paper was last modified. Here we update the existing report data to represent
 * the current businesses, people, and tools attached to the application.
 */
class SyncReportData
{
    public function __invoke(CreditPaper $creditPaper): CreditPaper
    {
        if ($creditPaper->isPublished()) {
            return $creditPaper;
        }

        $roleTree = PartTree::make($creditPaper->application);

        $businesses = $roleTree->businesses();

        $people = $roleTree->people();

        $creditPaper->load([
            'application.businesses.calculators',
            'application.people.calculators',
            'application.commercialScenarios',
        ]);

        if (is_null($creditPaper->report_data)) {
            $creditPaper->report_data = CreditPaperReportData::fromCommercialEnquiry($creditPaper->application?->commercialEnquiry);
        }

        $creditPaper->update([
            'report_data' => new Data\CreditPaperReportData(
                introduction: $creditPaper->report_data->introduction,
                businessBackground: $creditPaper->report_data->businessBackground,
                managementExperience: $creditPaper->report_data->managementExperience,
                structure: $creditPaper->report_data->structure,
                proposedScenario: $this->syncScenario($creditPaper),
                businessDetails: $this->syncBusinesses($creditPaper, $businesses),
                personDetails: $this->syncPeople($creditPaper, $people),
                businessFeasibilities: $this->syncBusinessFeasibilities($creditPaper, $businesses),
                personFeasibilities: $this->syncPersonFeasibilities($creditPaper, $people)
            ),
        ]);

        return $creditPaper->refresh();
    }

    private function syncBusinesses(CreditPaper $creditPaper, Collection $businesses): DataCollection
    {
        return Data\BusinessData::collection($businesses->map(fn ($business) => $creditPaper
            ->report_data
            ->businessDetails
            ->filter(fn ($b) => $b->id === $business->id)
            ->first() ?: Data\BusinessData::from($business)
        ));
    }

    private function syncPeople(CreditPaper $creditPaper, Collection $people): DataCollection
    {
        return Data\PersonData::collection($people->map(fn ($person) => $creditPaper
            ->report_data
            ->personDetails
            ->filter(fn ($b) => $b->id === $person->id)
            ->first() ?: Data\PersonData::from($person)
        ));
    }

    private function syncCalculators(?Data\FeasibilityData $FeasibilityData, Collection $calculators)
    {
        return Data\CalculatorData::collection($calculators
            ->reject->isFinancialScorecard()
            ->values()
            ->map(fn ($calculator) => $FeasibilityData
                ?->calculators
                ->filter(fn ($b) => $b->id === $calculator->id)
                ->first() ?: Data\CalculatorData::from($calculator)
            ));
    }

    private function syncBusinessFeasibilities(CreditPaper $creditPaper, Collection $businesses): DataCollection
    {
        return Data\FeasibilityData::collection($businesses
            ->map(function (Business $business) use ($creditPaper) {
                $existingData = $creditPaper
                    ->report_data
                    ->businessFeasibilities
                    ->filter(fn ($b) => $b->id === $business->id)
                    ->first();

                return new Data\FeasibilityData(
                    id: $business->id,
                    calculators: $this->syncCalculators($existingData, $business->calculators)
                );
            })
            ->filter(fn (Data\FeasibilityData $feasibility) => filled($feasibility->calculators))
            ->values()
        );
    }

    private function syncPersonFeasibilities(CreditPaper $creditPaper, Collection $people): DataCollection
    {
        return Data\FeasibilityData::collection($people
            ->map(function (Person $person) use ($creditPaper) {
                $existingData = $creditPaper
                    ->report_data
                    ->personFeasibilities
                    ->filter(fn ($b) => $b->id === $person->id)
                    ->first();

                return new Data\FeasibilityData(
                    id: $person->id,
                    calculators: $this->syncCalculators($existingData, $person->calculators)
                );
            })
            ->filter(fn (Data\FeasibilityData $feasibility) => filled($feasibility->calculators))
            ->values()
        );
    }

    private function syncScenario(CreditPaper $creditPaper): Data\ProposedScenarioData
    {
        return $creditPaper->report_data->proposedScenario->forScenario(
            $creditPaper
                ->application
                ->commercialScenarios
                ->find($creditPaper->report_data->proposedScenario->id)
        );
    }
}
