<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\WaleCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class WeightedAverageLeaseExpiry extends Component
{
    public function __construct(
        private WaleCalculator $calculator,
        private Input $input,
        private ?string $calculatorName = null,
        private ?string $calculatorId = null,
        private ?string $logoPath = null,
    ) {
    }

    public function render(): View
    {
        return view('components.credit-papers.weighted-average-lease-expiry', [
            'input' => $this->input,
            'output' => $this->calculator->__invoke($this->input),
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
            'logoPath' => $this->logoPath ?: '',
        ]);
    }
}
