<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Listeners;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Calculator;

class CreateFinancialScorecardRecord
{
    public function handle(BusinessAddedToRoleTree $event): void
    {
        tap($event->business->calculators()->firstOrCreate([
            'application_id' => $event->application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]), function (Calculator $calculator) {
            $calculator->analysis()->firstOrCreate();
        });
    }
}
