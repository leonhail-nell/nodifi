<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\Data\FinancialAnalysisData;
use App\Models\Application;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FinancialAnalysis extends Component
{
    public function __construct(
        private Application\FinancialAnalysis $financialAnalysis,
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.financial-analysis', [
            'scorecard' => $this->financialAnalysis->calculator,
            'analysis' => $this->financialAnalysis,
            'data' => FinancialAnalysisData::from($this->financialAnalysis),
            'chartKey' => uniqid(),
        ]);
    }
}
