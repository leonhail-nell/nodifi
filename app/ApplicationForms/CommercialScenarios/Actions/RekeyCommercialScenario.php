<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use RuntimeException;

final readonly class RekeyCommercialScenario
{
    public function __invoke(CommercialScenario $scenario): CommercialScenario
    {
        $scenario->fresh([
            'commercialScenarioSecurities.facilities',
            'commercialScenarioEntities.commercialScenarioFacilities',
        ]) ?: throw new RuntimeException("Failed to retrieve scenario `{$scenario->id}` from database.");

        CommercialScenarioSecurity::query()
            ->where('commercial_scenario_id', $scenario->id)
            ->update(['key' => '']);

        CommercialScenarioFacility::query()
            ->whereIn('commercial_scenario_entity_id', $scenario->commercialScenarioEntities->pluck('id'))
            ->update(['key' => '']);

        $scenario
            ->commercialScenarioEntities
            ->each(fn (CommercialScenarioEntity $entity) => $entity
                ->commercialScenarioFacilities
                ->sortBy->created_at
                ->values()
                ->each(fn (CommercialScenarioFacility $facility, int $index) => $facility
                    ->update(['key' => sprintf('F%s', $index + 1)])
                )
            );

        $scenario
            ->commercialScenarioSecurities
            ->sortBy->created_at
            ->filter(fn (CommercialScenarioSecurity $security) => $security->facilities->isNotEmpty())
            ->values()
            ->each(fn (CommercialScenarioSecurity $security, int $index) => $security
                ->update(['key' => sprintf('S%s', $index + 1)])
            );

        return $scenario;
    }
}
