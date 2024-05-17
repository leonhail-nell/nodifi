<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Listeners;

use App\ApplicationForms\RoleTree\Events\SpvRemovedFromRoleTree;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;

class RemoveFromConsolidatedGroupScorecard
{
    public function handle(SpvRemovedFromRoleTree $event): void
    {
        if (! $parent = $event->calculator?->parent()) {
            return;
        }

        $parent->update([
            'aggregate_children' => array_diff($parent->aggregate_children, [$event->calculator->id]),
        ]);

        ApplicationCalculatorWasUpdated::dispatch($parent);
    }
}
