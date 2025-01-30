<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AnnexuresTitle extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private CreditPaper $creditPaper,
    ) {}

    public function render(): View|Closure|string
    {
        if (! (
            $this->shouldDisplayCalculators($this->creditPaper)
            || $this->shouldDisplayPeople($this->creditPaper)
            || $this->shouldDisplayFormulasPage($this->creditPaper)
        )) {
            return '';
        }

        return view('components.credit-papers.annexures-title');
    }
}
