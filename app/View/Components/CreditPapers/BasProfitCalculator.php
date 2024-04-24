<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\BasCalculator;
use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Data\Bas\BasCalculatorOutput;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BasProfitCalculator extends Component
{
    private BasCalculatorOutput $output;

    public function __construct(
        private BasCalculatorInput $input,
        private ?string $calculatorName = null,
        private ?string $calculatorId = null,
    ) {
        $this->output = (new BasCalculator)->__invoke($input);
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.bas-profit-calculator', [
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
            'input' => $this->input,
            'output' => $this->output,
        ]);
    }
}
