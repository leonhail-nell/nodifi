<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ConsolidatedGroup extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private CreditPaper $creditPaper,
        private PartTree $partTree,
    ) {
    }

    public function render(): View|Closure|string
    {
        if (! $this->shouldDisplayConsolidatedGroup($this->creditPaper)) {
            return '';
        }

        $scorecard = $this->consolidatedGroupScorecard($this->creditPaper);

        return view('components.credit-papers.consolidated-group', [
            'name' => $this->partTree->consolidatedGroupName() ?: 'Consolidated Group',
            'shouldDisplayScorecard' => $this->creditPaper->report_data->structure->scorecard,
            'scorecard' => $scorecard->input,
            'analysis' => $scorecard->analysis,
            'shouldDisplayAnalysis' => $this->creditPaper->report_data->structure->financialAnalysis,
        ]);
    }
}
