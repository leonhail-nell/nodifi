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

        $creditPaper->load([
            'application.group.users',
            'application.businesses.calculators',
            'application.people.calculators',
            'application.commercialScenarios',
            'application.loan.childParts',
        ]);

        $roleTree = PartTree::make($creditPaper->application);

        $businesses = $roleTree->businesses()
            ->sortBy(fn (Business $business) => [
                $business->isPrimaryBusiness() ? 0 : 1,
                $business->display_name,
            ])
            ->values();

        $people = $roleTree->people()
            ->sortBy(fn (Person $person) => [
                $person->isPrimaryApplicant() ? 0 : 1,
                $person->display_name,
            ])
            ->values();

        $spvPeople = $creditPaper
            ->application
            ->loanOrFail()
            ->peopleRoots();

        if (is_null($creditPaper->getRawOriginal('report_data'))) {
            $creditPaper->report_data = CreditPaperReportData::fromCommercialEnquiry($creditPaper->application->commercialEnquiry);
        }
        $creditPaper->update([
            'report_data' => new CreditPaperReportData(
                introduction: $creditPaper->report_data->introduction,
                businessBackground: $creditPaper->report_data->businessBackground,
                businessStrategy: $creditPaper->report_data->businessStrategy,
                managementExperience: $creditPaper->report_data->managementExperience,
                structure: $creditPaper->report_data->structure,
                proposedScenario: $this->syncScenario($creditPaper),
                businessDetails: $this->syncBusinesses($creditPaper, $businesses),
                spvDetails: $this->syncSpv($creditPaper, $spvPeople),
                personDetails: $this->syncPeople($creditPaper, $people),
                businessFeasibilities: $this->syncBusinessFeasibilities($creditPaper, $businesses),
                personFeasibilities: $this->syncPersonFeasibilities($creditPaper, $people),
                sections: $creditPaper->report_data->sections,
                coverPage: $creditPaper->report_data->coverPage,
                clientOverview: $creditPaper->report_data->clientOverview,
                brokerContactDetails: $this->syncBrokerContactDetails($creditPaper),
                consolidatedGroup: $creditPaper->report_data->consolidatedGroup,
                businessStructureTree: $this->syncBusinessStructureTrees($creditPaper),
                peopleStructureTree: $this->syncIndividualStructureTrees($creditPaper),
            ),
        ]);

        return $creditPaper->refresh();
    }

    private function syncBusinesses(CreditPaper $creditPaper, Collection $businesses): DataCollection
    {
        return Data\BusinessData::collect($businesses->map(
            fn ($business) => $creditPaper
                ->report_data
                ->businessDetails
                ->filter(fn ($b) => $b->id === $business->id)
                ->first() ?: Data\BusinessData::fromBusiness($business)
        ), DataCollection::class);
    }

    private function syncSpv(CreditPaper $creditPaper, Collection $spvPeople): array
    {
        return $spvPeople
            ->sortBy(fn (Person $person) => [
                $person->isPrimaryApplicant() ? 0 : 1,
                $person->display_name,
            ])
            ->map(
                fn ($person) => $creditPaper
                    ->report_data
                    ->businessDetails
                    ->filter(fn ($b) => $b->id === $person->id)
                    ->values()
                    ->first() ?: Data\BusinessData::fromPerson($person)
            )->all();
    }

    private function syncPeople(CreditPaper $creditPaper, Collection $people): DataCollection
    {
        return Data\PersonData::collect($people->map(
            fn ($person) => $creditPaper
                ->report_data
                ->personDetails
                ->filter(fn ($b) => $b->id === $person->id)
                ->first() ?: Data\PersonData::from($person)
        ), DataCollection::class);
    }

    private function syncCalculators(?Data\FeasibilityData $feasibilityData, Collection $calculators): DataCollection
    {
        return Data\CalculatorData::collect($calculators
            ->reject->isFinancialScorecard()
            ->values()
            ->map(
                fn ($calculator) => $feasibilityData
                    ?->calculators
                    ->filter(fn ($c) => $c->id === $calculator->id)
                    ->first() ?: Data\CalculatorData::from($calculator)
            ), DataCollection::class);
    }

    private function syncBusinessFeasibilities(CreditPaper $creditPaper, Collection $businesses): DataCollection
    {
        return Data\FeasibilityData::collect(
            $businesses
                ->map(function (Business $business) use ($creditPaper) {
                    $existingData = $creditPaper
                        ->report_data
                        ->businessFeasibilities
                        ->filter(fn ($b) => $b->id === $business->id)
                        ->first();

                    return new Data\FeasibilityData(
                        id: $business->id,
                        calculators: $this->syncCalculators($existingData, $business->calculators),
                        pageBreak: $existingData->pageBreak ?? false,
                    );
                })
                ->filter(fn (Data\FeasibilityData $feasibility) => filled($feasibility->calculators))
                ->values(),
            DataCollection::class
        );
    }

    private function syncPersonFeasibilities(CreditPaper $creditPaper, Collection $people): DataCollection
    {
        return Data\FeasibilityData::collect(
            $people
                ->map(function (Person $person) use ($creditPaper) {
                    $existingData = $creditPaper
                        ->report_data
                        ->personFeasibilities
                        ->filter(fn ($b) => $b->id === $person->id)
                        ->first();

                    return new Data\FeasibilityData(
                        id: $person->id,
                        calculators: $this->syncCalculators($existingData, $person->calculators),
                        pageBreak: $existingData->pageBreak ?? false,
                    );
                })
                ->filter(fn (Data\FeasibilityData $feasibility) => filled($feasibility->calculators))
                ->values(),
            DataCollection::class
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

    private function syncBrokerContactDetails(CreditPaper $creditPaper): Data\BrokerContactDetailsData
    {
        $userIds = $creditPaper
            ->application
            ->group
            ?->users
            ->pluck('id')
            ->all() ?: [];

        return new Data\BrokerContactDetailsData(
            group: $creditPaper->application->group?->id,
            users: collect($creditPaper->report_data->brokerContactDetails->users ?? [])
                ->filter(fn (string $id) => in_array($id, $userIds))
                ->values()
                ->all(),
        );
    }

    private function syncBusinessStructureTrees(
        CreditPaper $creditPaper,
    ): Data\BusinessStructureTreeData {
        $parts = collect()
            ->pushWhen(filled($primary = $creditPaper->application->loan?->primaryStructure()) && $primary->isBusiness(), $primary)
            ->push(...($creditPaper->application->loan?->specialPurposeVehicles()->filter->isBusiness()->values() ?: []));

        $structures = collect($creditPaper->report_data->businessStructureTree->structures?->toCollection() ?? []);

        return new Data\BusinessStructureTreeData(
            structures: Data\BusinessStructureTreeNodeData::collect(
                $parts
                    ->map(fn ($part) => new Data\BusinessStructureTreeNodeData(
                        id: $part->id,
                        enabled: $structures->first(fn ($data) => $data->id === $part->id)->enabled ?? true,
                    ))
                    ->all(),
                DataCollection::class
            )
        );
    }

    private function syncIndividualStructureTrees(
        CreditPaper $creditPaper,
    ): Data\BusinessStructureTreeData {
        $parts = collect()
            ->pushWhen(filled($primary = $creditPaper->application->loan?->primaryStructure()) && $primary->isPeople(), $primary)
            ->push(...($creditPaper->application->loan?->specialPurposeVehicles()->filter->isPeople()->values() ?: []));

        $structures = collect($creditPaper->report_data->peopleStructureTree->structures?->toCollection() ?? []);

        return new Data\BusinessStructureTreeData(
            structures: Data\BusinessStructureTreeNodeData::collect(
                $parts
                    ->map(fn ($part) => new Data\BusinessStructureTreeNodeData(
                        id: $part->id,
                        enabled: $structures->first(fn ($data) => $data->id === $part->id)->enabled ?? true,
                    ))
                    ->all(),
                DataCollection::class
            )
        );
    }
}
