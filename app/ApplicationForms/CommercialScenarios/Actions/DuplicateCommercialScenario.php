<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;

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
                $scenario->commercialScenarioEntities->map(
                    fn ($entity) => CommercialScenarioEntity::make($entity->only([
                        'facilities',
                        'securities',
                    ]))->business()->associate($entity->business)
                )
            )
        );
    }

    public function createFromScenario(CommercialScenario $commercialScenario)
    {
        return tap(
            CommercialScenario::make([
                ...$commercialScenario->only([
                    'description',
                    'security_comments',
                    'proposed_credit_conditions',
                    'proposed_pricing',
                    'recommendations',
                ]),
                'name' => trim("{$commercialScenario->name} Duplicate"),
            ]),
            fn ($newScenario) => $newScenario
                ->application()->associate($commercialScenario->application)
                ->save()
        );
    }
}
