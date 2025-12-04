<?php

declare(strict_types=1);

namespace App\Calculators\Controllers;

use App\Calculators\Data\CalculatorApplicantsData;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;

class CalculatorApplicantsController
{
    public function __invoke(
        Application $application,
        CalculatorType $calculatorType,
    ) {
        return CalculatorApplicantsData::from(
            $application,
            PartTree::make($application),
            $calculatorType,
        );
    }
}
