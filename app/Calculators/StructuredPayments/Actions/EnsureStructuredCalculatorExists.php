<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Actions;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;

class EnsureStructuredCalculatorExists
{
    public function __construct(
        private StoreCalculatorAction $storeCalculatorAction,
    ) {}

    public function __invoke(Application $application, ?array $input = []): Calculator
    {
        if ($calculator = $application->calculators()->amortisationSchedule()->forLoan()->first()) {
            return $calculator;
        }

        return $this->storeCalculatorAction->__invoke(CalculatorType::AmortisationCalculator, $application, $input);
    }
}
