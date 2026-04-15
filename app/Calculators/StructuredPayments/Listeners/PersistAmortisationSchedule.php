<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Listeners;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use Brick\Math\Exception\NumberFormatException;
use Illuminate\Support\Facades\DB;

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

        /** @var AmortisationFormData */
        $input = $event->calculator->input;

        if (! $input->type->supportsStructuredPayments()) {
            return;
        }

        DB::transaction(function () use ($input, $event) {
            try {
                $output = $this->calculateStructuredPayments->__invoke($input->toInput());

                // We are replacing the existing schedule, so delete existing records
                $event->calculator->amortisationSchedule()->delete();

                $event->calculator->amortisationSchedule()->saveMany(
                    $output->schedule->map->toModel()
                );
            } catch (NumberFormatException) {
                //
            }
        });
    }
}
