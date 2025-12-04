<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Listeners;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;

class CreateFinancialScorecardRecord
{
    public function __construct(
        protected CreateEntityScorecard $createScorecard,
    ) {}

    public function handle(BusinessAddedToRoleTree $event): void
    {
        $this->createScorecard->__invoke($event->business);
    }
}
