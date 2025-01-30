<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers\Concerns;

use App\Calculators\Enums\CalculatorType;
use App\Data\CreditPapers\BusinessData;
use App\Data\CreditPapers\CalculatorData;
use App\Data\CreditPapers\PersonData;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CreditPaper;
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

    public function shouldDisplayEntityStructures(CreditPaper $creditPaper, PartTree $partTree): bool
    {
        return $creditPaper->report_data->structure->treeStructure
            && $partTree->primaryStructure();
    }

    public function shouldDisplayConsolidatedGroup(CreditPaper $creditPaper): bool
    {
        return
            $creditPaper->application->loan?->hasConsolidatedGroup()
            && $this->consolidatedGroupScorecard($creditPaper)?->input
            && (
                $creditPaper->report_data->structure->scorecard
                || $creditPaper->report_data->structure->financialAnalysis
            );
    }

    public function shouldDisplayIntroduction(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->introduction->enabled;
    }

    protected function displayableCalculators(CreditPaper $creditPaper): Collection
    {
        return $creditPaper->report_data->businessFeasibilities->toCollection()
            ->concat($creditPaper->report_data->personFeasibilities)
            ->map(fn ($feasibility) => $feasibility->calculators->toCollection())
            ->flatten()
            ->filter->enabled
            ->unique('id')
            ->map(fn (CalculatorData $data) => $creditPaper->application->calculators->find($data->id))
            ->filter(fn ($calculator) => in_array($calculator?->type, [
                CalculatorType::StatementOfPosition,
                CalculatorType::BusinessActivityStatement,
                CalculatorType::PropertyDevelopmentFundingWorksheet,
                CalculatorType::WeightedAverageLeaseExpiry,
            ]));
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
        return $this->displayableCalculators($creditPaper)->isNotEmpty();
    }

    protected function shouldDisplayPeople(CreditPaper $creditPaper): bool
    {
        return $creditPaper
            ->report_data
            ->personDetails
            ->toCollection()
            ->filter(fn (PersonData $data) => $creditPaper->application->people->find($data->id) &&
                ($data->personalDetails || $data->idInformation || $data->creditInformation || $data->addressHistory || $data->assetsAndLiabilities || $data->incomes || $data->generalExpenses))
            ->isNotEmpty();
    }

    protected function shouldDisplayBusinesses(CreditPaper $creditPaper): bool
    {
        return $creditPaper
            ->report_data
            ->businessDetails
            ->toCollection()
            ->filter->shouldDisplayBusiness()
            ->filter(fn (BusinessData $data) => $creditPaper->application->businesses->find($data->id))
            ->isNotEmpty();
    }

    protected function shouldDisplayProposedFacilities(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->proposedScenario->includeScenario && $this->displayableScenario($creditPaper);
    }

    protected function shouldDisplayFormulasPage(CreditPaper $creditPaper): bool
    {
        return $creditPaper->report_data->structure->includeFormulas;
    }
}
