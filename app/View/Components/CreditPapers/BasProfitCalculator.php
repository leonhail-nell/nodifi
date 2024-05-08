<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\BusinessActivityStatements\BusinessActivityStatement;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BasProfitCalculator extends Component
{
    public function __construct(
        private BusinessActivityStatement $calculator,
        private BasCalculatorInput $input,
        private ?string $calculatorName = null,
        private ?string $calculatorId = null,
        private ?string $logoPath = null,
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.bas-profit-calculator', [
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
            'input' => $this->input,
            'output' => $this->calculator->__invoke($this->input),
            'logoPath' => $this->logoPath ?: '',
        ]);
    }
}
