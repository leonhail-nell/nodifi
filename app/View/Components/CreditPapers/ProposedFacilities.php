<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CreditPaper;
use App\Models\Application\Reference;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use App\View\Components\CreditPapers\Data\ProposedFacilities\DetailedFacilityBreakdown;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProposedFacilities extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private CreditPaper $creditPaper,
    ) {}

    public function render(): View|Closure|string
    {
        $scenario = $this->displayableScenario($this->creditPaper);

        if (
            (! $this->shouldDisplayProposedFacilities($this->creditPaper))
            || is_null($scenario)
        ) {
            return '';
        }

        $selectedScorecards = match (true) {
            $scenario->businesses->isNotEmpty() => $scenario->businesses->concat($scenario->people)
                ->map->financialScorecard()
                ->filter()
                ->values(),
            $scenario->people->isNotEmpty() => $scenario->people
                ->map->financialScorecard()
                ->filter()
                ->values(),
            default => PartTree::make($this->creditPaper->application)
                ->entities()
                ->reject(fn ($entity) => $entity instanceof Reference)
                ->map->financialScorecard()
                ->filter()
                ->values(),
        };

        $facilities = $scenario->commercialScenarioEntities
            ->flatMap(fn (CommercialScenarioEntity $entity) => $entity->commercialScenarioFacilities->values())
            ->sort(fn (CommercialScenarioFacility $a, CommercialScenarioFacility $b) => $a->commercialScenarioEntity?->entity?->name <=> $b->commercialScenarioEntity?->entity?->name);

        if ($scenario->debt_servicing_method === DebtServicingMethod::ConsolidatedGroup) {
            $selectedScorecards = Calculator::financialScorecards()
                ->forApplication($this->creditPaper->application)
                ->forConsolidatedGroup()
                ->latest()
                ->take(1)
                ->get();
        }

        $debtServicingRatios = (new CalculateDebtServicingRatios())->__invoke(
            scenario: $scenario,
            scorecards: $selectedScorecards->map->input
        );

        return view('components.credit-papers.proposed-facilities', [
            'scenario' => $this->displayableScenario($this->creditPaper),
            'shouldShowEntitySummary' => $this->creditPaper->report_data->proposedScenario->entitySummary,
            'shouldShowSourceAndUseOfFunds' => $this->creditPaper->report_data->proposedScenario->sourceAndFunds,
            'sourceAndUseOfFunds' => $scenario->sources_of_additional_funds,
            'sourceAndUseOfFundsTotal' => $scenario->total_additional_funds,
            'sourceAndUseOfFundsAmountFinancedTotal' => $scenario->total_amount_financed,
            'totalExistingAmountFinanced' => $scenario->total_existing_amount_financed,
            'totalExistingMonthlyRepayment' => $scenario->total_existing_monthly_repayment,
            'totalProposedAmountFinanced' => $scenario->total_proposed_amount_financed,
            'totalProposedMonthlyRepayment' => $scenario->total_proposed_monthly_repayment,
            'totalFacilityCount' => $scenario->total_facility_count,
            'shouldShowFacilityDetailedBreakdown' => $this->creditPaper->report_data->proposedScenario->facilitiesDetailsBreakdown,
            'facilities' => $facilities->map(DetailedFacilityBreakdown::fromFacility(...)),
            'scorecards' => $selectedScorecards,
            'debtServicingRatios' => $debtServicingRatios,
            'displayServicing' => $this->creditPaper->report_data->proposedScenario->servicing,
            'displayCommentary' => $this->creditPaper->report_data->proposedScenario->commentary && (
                $scenario->security_comments
                || $scenario->proposed_credit_conditions
                || $scenario->proposed_pricing
                || $scenario->recommendations
            ),
        ]);
    }
}
