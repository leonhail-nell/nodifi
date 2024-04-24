<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ClientOverview extends Component
{
    public function __construct(
        private CreditPaper $creditPaper,
        private PartTree $partTree,
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.client-overview', [
            'shouldDisplayBusinessBackground' => $this->creditPaper->report_data->businessBackground->enabled,
            'businessBackground' => $this->creditPaper->report_data->businessBackground->text,
            'shouldDisplayManagementExperience' => $this->creditPaper->report_data->managementExperience->enabled,
            'managementExperience' => $this->creditPaper->report_data->managementExperience->text,
            'primaryBorrower' => $this->partTree->primaryBorrower(),
            'enquiry' => $this->creditPaper->application->commercialEnquiry,
            'keyContacts' => $this->partTree->keyContacts(),
        ]);
    }
}
