<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\StatementsOfPosition\Data\AssetCategory;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Data\LiabilityCategory;
use App\Calculators\StatementsOfPosition\StatementOfPosition as StatementOfPositionCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatementOfPosition extends Component
{
    public function __construct(
        private Input $input,
        private ?string $calculatorName = null,
        private ?string $calculatorId = null,
        private ?string $logoPath = null,
    ) {
    }

    public function render(): View
    {
        return view('components.credit-papers.statement-of-position', [
            'input' => $this->input,
            'output' => (new StatementOfPositionCalculator)->__invoke($this->input),
            'calculatorId' => $this->calculatorId ?: '',
            'calculatorName' => $this->calculatorName ?: 'Calculator',
            'logoPath' => $this->logoPath ?: '',
            'assetCategories' => AssetCategory::cases(),
            'liabilityCategories' => LiabilityCategory::cases(),
        ]);
    }
}
