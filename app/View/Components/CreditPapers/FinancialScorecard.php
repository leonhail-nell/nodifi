<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\FinancialScorecards\Data\Scorecard;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FinancialScorecard extends Component
{
    public function __construct(
        private Scorecard $scorecard,
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.financial-scorecard', [
            'scorecard' => $this->scorecard,
        ]);
    }
}
