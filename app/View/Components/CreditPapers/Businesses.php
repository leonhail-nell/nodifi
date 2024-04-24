<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Businesses extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private CreditPaper $creditPaper,
    ) {
    }

    public function render(): View|Closure|string
    {
        if (! $this->shouldDisplayBusinesses($this->creditPaper)) {
            return '';
        }

        return view('components.credit-papers.businesses', [
            'businessDetails' => $this->creditPaper->report_data->businessDetails,
            'businesses' => $this->creditPaper->application->businesses,
        ]);
    }
}
