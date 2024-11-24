<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Calculator;
use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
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
            || is_null($this->creditPaper->application)
        ) {
            return '';
        }

        $selectedBusinesses = $scenario->businesses->isNotEmpty()
            ? $scenario->businesses
            : PartTree::make($this->creditPaper->application)->businesses()->pluck('id');

        $scorecards = $scenario->debt_servicing_method === DebtServicingMethod::ConsolidatedGroup
            ? Calculator::financialScorecards()
                ->forApplication($this->creditPaper->application)
                ->forConsolidatedGroup()
                ->latest()
                ->take(1)
                ->get()
            : Calculator::financialScorecards()
                ->forApplication($this->creditPaper->application)
                ->forBusinesses(...$selectedBusinesses)
                ->get()
                ->filter->isForBusiness();

        $debtServicingRatios = (new CalculateDebtServicingRatios())->__invoke(
            scenario: $scenario,
            scorecards: $scorecards->map->input
        );

        return view('components.credit-papers.proposed-facilities', [
            'scenario' => $this->displayableScenario($this->creditPaper),
            'scorecards' => $scorecards,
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
