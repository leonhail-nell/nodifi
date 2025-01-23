<?php

declare(strict_types=1);

namespace App\Calculators\Listeners;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;

class SyncLoanCalculator
{
    public function handle(ApplicationCalculatorWasCreated|ApplicationCalculatorWasUpdated $event)
    {
        if (
            $event->calculator->type !== CalculatorType::AmortisationCalculator
            || $event->calculator->applicationQuote()->exists()
            || $event->calculator->application === null
        ) {
            return;
        }

        SyncTRODataToNodifiCrm::dispatch($event->calculator->application)->afterCommit();
    }
}
