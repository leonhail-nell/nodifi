<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Output;
use App\Calculators\PropertyDevelopmentFundingWorksheet\PropertyDevelopmentFundingWorksheet as PropertyDevelopmentFundingWorksheetCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PropertyDevelopmentFundingWorksheet extends Component
{
    private Output $output;

    public function __construct(
        private Input $input,
        private ?string $calculatorName = null,
        private ?string $calculatorId = null,
        private ?string $logoPath = null,
    ) {
        $this->output = (new PropertyDevelopmentFundingWorksheetCalculator)->__invoke($input);
    }

    public function render(): View
    {
        return view('components.credit-papers.property-development-funding-worksheet', [
            'input' => $this->input,
            'output' => $this->output,
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
            'logoPath' => $this->logoPath ?: '',
        ]);
    }
}
