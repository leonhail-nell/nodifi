<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers\Concerns;

use App\Calculators\Enums\CalculatorType;
use App\Data\CreditPapers\BusinessData;
use App\Data\CreditPapers\BusinessStructureTreeNodeData;
use App\Data\CreditPapers\CalculatorData;
use App\Data\CreditPapers\FeasibilityPdfData;
use App\Data\CreditPapers\PersonData;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CreditPaper;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Support\Collection;

trait InteractsWithCreditPaperReports
{
    public function consolidatedGroupScorecard(CreditPaper $creditPaper): ?Calculator
    {
        return Calculator::query()
            ->financialScorecards()
            ->forConsolidatedGroup()
            ->forApplication($creditPaper->application)
            ->first();
    }

    public function shouldDisplayEntityStructures(CreditPaper $creditPaper): bool
    {
        return (bool) $creditPaper->application->loan?->primaryStructure()
            && $creditPaper->report_data->sections->businessStructureTree?->enabled;
    }

    public function shouldDisplayConsolidatedGroup(CreditPaper $creditPaper): bool
    {
        return
            $creditPaper->application->loan?->hasConsolidatedGroup()
            && $this->consolidatedGroupScorecard($creditPaper)?->input
            && $creditPaper->report_data->sections->consolidatedGroup?->enabled;
    }

    public function shouldDisplayIntroduction(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->introduction->enabled;
    }

    protected function displayableCalculators(CreditPaper $creditPaper): Collection
    {
        return collect($creditPaper->report_data->businessFeasibilities->toCollection())
            ->concat($creditPaper->report_data->personFeasibilities)
            ->map(fn ($feasibility) => new FeasibilityPdfData(
                id: $feasibility->id,
                calculators: $feasibility->calculators->toCollection()
                    ->flatten()
                    ->filter->enabled
                    ->unique('id')
                    ->map(fn (CalculatorData $data) => $creditPaper->application->calculators->find($data->id))
                    ->filter(fn ($calculator) => in_array($calculator?->type, [
                        CalculatorType::StatementOfPosition,
                        CalculatorType::BusinessActivityStatement,
                        CalculatorType::PropertyDevelopmentFundingWorksheet,
                        CalculatorType::WeightedAverageLeaseExpiry,
                    ])),
                pageBreak: $feasibility->pageBreak,
            ));
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Data\CreditPapers\BusinessData>
     */
    protected function displayableDetails(CreditPaper $creditPaper): Collection
    {
        return collect($creditPaper->report_data->businessDetails->toCollection())
            ->concat(collect($creditPaper->report_data->spvDetails)->map(BusinessData::fromArray(...)))
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Person|\App\Models\Application\Business>
     */
    protected function entitiesWithScorecards(CreditPaper $creditPaper): Collection
    {
        $spvPeople = $creditPaper
            ->application
            ->loanOrFail()
            ->peopleRoots();

        return PartTree::make($creditPaper->application)->businesses()
            ->concat($spvPeople)
            ->sortBy(fn (Business|Person $entity) => [
                (($entity instanceof Business && $entity->isPrimaryBusiness()) || ($entity instanceof Person && $entity->isPrimaryApplicant())) ? 0 : 1,
                $entity->display_name,
            ])
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Part>
     */
    protected function primaryPartStructures(CreditPaper $creditPaper): Collection
    {
        $businessStructure = $creditPaper
            ->report_data
            ->businessStructureTree
            ->structures
            ?->toCollection() ?: collect();

        return Part::findMany($businessStructure->concat(
            $creditPaper
                ->report_data
                ->peopleStructureTree
                ->structures
                ?->toCollection()
                ?: collect()
        )
            ->filter(fn (BusinessStructureTreeNodeData $part) => $part->enabled)
            ->pluck('id')
            ->all() ?: []
        );
    }

    protected function displayableScenario(CreditPaper $creditPaper): ?CommercialScenario
    {
        /** @var \App\Models\Application\CommercialScenario|null $scenario */
        $scenario = $creditPaper->application->commercialScenarios->find(
            $creditPaper->report_data->proposedScenario->id
        );

        return $scenario;
    }

    protected function shouldDisplayCalculators(CreditPaper $creditPaper): bool
    {
        return $this->displayableCalculators($creditPaper)->isNotEmpty()
            && $creditPaper->report_data->sections->feasibility?->enabled;
    }

    protected function shouldDisplayPeople(CreditPaper $creditPaper): bool
    {
        return collect($creditPaper->report_data->personDetails->toCollection())
            ->filter(fn (PersonData $data) => $creditPaper->application->people->find($data->id) &&
                ($data->personalDetails || $data->idInformation || $data->creditInformation || $data->addressHistory || $data->assetsAndLiabilities || $data->incomes || $data->generalExpenses))
            ->isNotEmpty() && $creditPaper->report_data->sections->peopleDetails?->enabled;
    }

    protected function shouldDisplayDetails(CreditPaper $creditPaper): bool
    {
        return $this->displayableDetails($creditPaper)
            ->filter->shouldDisplayData()
            ->filter(fn (BusinessData $data) => filled($creditPaper->application->businesses->find($data->id)))
            ->isNotEmpty() && $creditPaper->report_data->sections->businessDetails?->enabled;
    }

    protected function shouldDisplayProposedFacilities(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->proposedScenario->includeScenario
            && $this->displayableScenario($creditPaper)
            && $creditPaper->report_data->sections->proposedScenario?->enabled;
    }

    protected function shouldDisplayFormulasPage(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->sections->formulas->enabled ?? true;
    }

    protected function shouldDisplayAnnexures(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->sections->peopleDetails?->enabled
            || $creditPaper->report_data->sections->feasibility?->enabled;
    }
}
