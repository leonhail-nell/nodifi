<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\StatementOfPosition\Data\Input;
use App\Calculators\StatementOfPosition\Data\Output;
use App\Calculators\StatementOfPosition\StatementOfPosition as StatementOfPositionCalculator;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatementOfPosition extends Component
{
    private Output $output;

    public function __construct(
        private Input $input,
        private ?string $calculatorName = null,
        private ?string $calculatorId = null,
    ) {
        $this->output = (new StatementOfPositionCalculator)->__invoke($input);
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.statement-of-position', [
            'input' => $this->input,
            'output' => $this->output,
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
        ]);
    }
}
