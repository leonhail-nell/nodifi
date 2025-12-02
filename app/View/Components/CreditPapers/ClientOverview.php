<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class ClientOverview extends Component
{
    public function __construct(
        private readonly CreditPaper $creditPaper,
        private readonly PartTree $partTree,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.client-overview', [
            'shouldDisplayPrimaryBorrower' => $this->creditPaper->report_data->clientOverview->showPrimaryBorrowerDetails ?? true,
            'primaryBorrower' => $this->creditPaper->application->primaryApplicant() ?: $this->creditPaper->application->primaryBusiness(),
            'keyContacts' => $this->partTree->keyContacts(),
            'shouldDisplayBusinessBackground' => $this->creditPaper->report_data->businessBackground->enabled,
            'businessBackground' => Str::of($this->creditPaper->report_data->businessBackground->text)->toHtmlString(),
            'shouldDisplayBusinessStrategy' => $this->creditPaper->report_data->businessStrategy?->enabled,
            'businessStrategy' => Str::of($this->creditPaper->report_data->businessStrategy->text ?? '')->toHtmlString(),
            'shouldDisplayManagementExperience' => $this->creditPaper->report_data->managementExperience->enabled,
            'managementExperience' => Str::of($this->creditPaper->report_data->managementExperience->text)->toHtmlString(),
            'enquiry' => $this->creditPaper->application->commercialEnquiry,
        ]);
    }
}
