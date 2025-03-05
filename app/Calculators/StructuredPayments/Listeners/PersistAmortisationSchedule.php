<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Listeners;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;

class PersistAmortisationSchedule
{
    public function __construct(
        protected CalculateStructuredPayments $calculateStructuredPayments,
    ) {}

    public function handle(ApplicationCalculatorWasCreated|ApplicationCalculatorWasUpdated $event)
    {
        if ($event->calculator->type !== CalculatorType::AmortisationCalculator) {
            return;
        }

        $input = $event->calculator->input->toInput();

        if (
            $event->calculator->isForLoan()
            && $event->calculator->application?->loan?->product_type?->supportsStructuredPayments()
        ) {
            $input = $input->withLoanDetails($event->calculator->application->loan);
        }

        $output = $this->calculateStructuredPayments->__invoke($input);

        // We are replacing the existing schedule, so delete existing records
        $event->calculator->amortisationSchedule()->delete();

        $event->calculator->amortisationSchedule()->saveMany(
            $output->schedule->map->toModel()
        );
    }
}
