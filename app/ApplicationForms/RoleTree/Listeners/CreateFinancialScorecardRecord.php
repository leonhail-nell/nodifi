<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Listeners;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Models\Application\Calculator;

class CreateFinancialScorecardRecord
{
    public function handle(BusinessAddedToRoleTree $event): void
    {
        $this->findOrCreateScorecard($event)->analysis()->firstOrCreate();
    }

    private function findOrCreateScorecard(BusinessAddedToRoleTree $event): Calculator
    {
        if ($scorecard = $event->business->calculators()
            ->forApplication($event->application)
            ->financialScorecards()
            ->first()
        ) {
            return $scorecard;
        }

        return $event->business->calculators()->create([
            'application_id' => $event->application->id,
            'type' => CalculatorType::FinancialScorecard,
            'input' => Scorecard::blank()->forBusiness($event->business),
        ]);
    }
}
