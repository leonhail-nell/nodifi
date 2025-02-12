<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;

class DuplicateCommercialScenario
{
    public function __invoke(CommercialScenario $scenario): CommercialScenario
    {
        $duplicated = $this->duplicateScenario($scenario);

        $duplicated->commercialScenarioSecurities()->saveMany(
            $scenario->commercialScenarioSecurities->map->replicate()
        );

        $duplicatedEntities = $scenario->commercialScenarioEntities->map(fn ($entity) => $this->duplicateEntity(
            $duplicated,
            $entity
        ));

        $duplicated->commercialScenarioEntities()->saveMany($duplicatedEntities);

        return $duplicated;
    }

    private function duplicateEntity(
        CommercialScenario $newScenario,
        CommercialScenarioEntity $entity,
    ): CommercialScenarioEntity {
        $duplicated = $entity->replicate();

        $duplicated->save();

        $duplicated->commercialScenarioFacilities()->saveMany(
            $entity->commercialScenarioFacilities->map->replicate()
        );

        $duplicated->commercialScenarioFacilities->each(function ($facility) use ($entity, $newScenario) {
            $keysOfSecuritiesToAttach = $entity
                ->commercialScenarioFacilities
                ->firstWhere('key', $facility->key)
                ?->commercialScenarioSecurities
                ->map->key ?: collect();

            $securities = $newScenario
                ->commercialScenarioSecurities
                ->whereIn('key', $keysOfSecuritiesToAttach)
                ->map->id;

            $facility->commercialScenarioSecurities()->sync($securities);
        });

        return $duplicated;
    }

    private function duplicateScenario(CommercialScenario $scenario): CommercialScenario
    {
        $duplicated = $scenario->replicate();

        $duplicated->save();

        $duplicated->update([
            'name' => empty(trim($scenario->name)) ? 'Scenario (copy)' : "{$scenario->name} (copy)",
        ]);

        return $duplicated;
    }
}
