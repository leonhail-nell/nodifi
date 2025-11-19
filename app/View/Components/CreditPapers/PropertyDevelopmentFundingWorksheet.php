<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Output;
use App\Calculators\PropertyDevelopmentFundingWorksheets\PropertyDevelopmentFundingWorksheet as PropertyDevelopmentFundingWorksheetCalculator;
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
        $this->output = (new PropertyDevelopmentFundingWorksheetCalculator())->__invoke($input);
    }

    public function render(): View
    {
        return view('components.credit-papers.property-development-funding-worksheet', [
            'filteredProperties' => $this->input->properties->filter(fn ($property) => filled($property->typeOfProperty) || filled($property->units) || filled($property->unitValue))->values(),
            'input' => $this->input,
            'output' => $this->output,
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
            'logoPath' => $this->logoPath ?: '',
        ]);
    }
}
