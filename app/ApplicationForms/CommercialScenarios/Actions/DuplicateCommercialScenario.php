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

        $duplicatedEntities = $scenario->commercialScenarioEntities->map($this->duplicateEntity(...));

        $duplicated->commercialScenarioEntities()->saveMany($duplicatedEntities);

        return $duplicated;
    }

    private function duplicateEntity(CommercialScenarioEntity $entity): CommercialScenarioEntity
    {
        $duplicated = $entity->replicate();

        $duplicated->save();

        $duplicated->commercialScenarioFacilities()->saveMany(
            $entity->commercialScenarioFacilities->map->replicate()
        );

        $duplicated->commercialScenarioSecurities()->saveMany(
            $entity->commercialScenarioSecurities->map->replicate()
        );

        $duplicated->commercialScenarioFacilities->each(function ($facility) use ($entity, $duplicated) {
            $keysOfSecuritiesToAttach = $entity
                ->commercialScenarioFacilities
                ->firstWhere('key', $facility->key)
                ?->commercialScenarioSecurities
                ->map->key ?: collect();

            $securities = $duplicated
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
