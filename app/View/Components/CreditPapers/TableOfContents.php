<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TableOfContents extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private CreditPaper $creditPaper,
        private PartTree $partTree,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.table-of-contents', [
            // flags
            'hasBrokerContactDetails' => $this->creditPaper->report_data->sections?->brokerContactDetails?->enabled ?? true,
            'hasIntroduction' => $this->shouldDisplayIntroduction($this->creditPaper),
            'hasClientOverview' => $this->creditPaper->report_data->sections?->clientOverview?->enabled ?? true,
            'hasConsolidatedGroup' => $this->shouldDisplayConsolidatedGroup($this->creditPaper),
            'hasEntityStructures' => $this->shouldDisplayEntityStructures($this->partTree, $this->creditPaper),
            'hasBusinesses' => $this->shouldDisplayBusinesses($this->creditPaper),
            'hasProposedFacilities' => $this->shouldDisplayProposedFacilities($this->creditPaper),
            'hasAnnexures' => $this->shouldDisplayCalculators($this->creditPaper)
                || $this->shouldDisplayPeople($this->creditPaper)
                || $this->shouldDisplayFormulasPage($this->creditPaper),
            'hasCalculators' => $this->shouldDisplayCalculators($this->creditPaper),
            'hasPeople' => $this->shouldDisplayPeople($this->creditPaper),
            'hasFormulas' => $this->shouldDisplayFormulasPage($this->creditPaper),
            // data
            'consolidatedGroupName' => $this->creditPaper->application->loan->consolidated_group_name ?: 'Consolidated Group',
            'businessDetails' => $this->creditPaper->report_data->businessDetails,
            'businesses' => $this->creditPaper->application->businesses,
            'calculators' => $this->displayableCalculators($this->creditPaper),
        ]);
    }
}
