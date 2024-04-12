<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\Models\Application\CommercialScenario;

class DuplicateCommercialScenario
{
    public function __invoke(CommercialScenario $scenario): CommercialScenario
    {
        $scenario->load([
            'application',
            'commercialScenarioEntities.business',
        ]);

        return tap(
            $this->createFromScenario($scenario),
            fn ($newScenario) => $newScenario->commercialScenarioEntities()->saveMany(
                $scenario->commercialScenarioEntities->map->replicate()
            )
        );
    }

    private function createFromScenario(CommercialScenario $scenario)
    {
        return tap($scenario->replicate(), function ($newModel) use ($scenario) {
            $newModel->save();
            $newModel->update([
                'name' => empty(trim($scenario->name)) ? 'Scenario (copy)' : "{$scenario->name} (copy)",
            ]);
        });
    }
}
