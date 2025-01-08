<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Enums\CommercialLending\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CommercialScenario::class, function () {
    it('creates relationships correctly', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        expect($scenario)
            ->id->toBeString()
            ->application_id->toBeString()
            ->commercialScenarioEntities->toHaveCount(1)
            ->commercialScenarioEntities->first()->id->toBeString()
            ->commercialScenarioEntities->first()->commercial_scenario_id->toBeString()
            ->commercialScenarioEntities->first()->business_id->toBeString();
    });

    it('casts data correctly', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        $entity = $scenario->commercialScenarioEntities->first();

        $entity->commercialScenarioFacilities()->delete();
        $entity->commercialScenarioSecurities()->delete();

        expect($entity->refresh())
            ->securities->toHaveCount(0)
            ->facilities->toHaveCount(0);

        $securities = $entity->commercialScenarioSecurities()->saveMany([
            CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $entity->commercial_scenario_id,
                'business_id' => $entity->business_id,
                'key' => 'S1',
                'description' => 'My Security 1',
            ]),
            CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $entity->commercial_scenario_id,
                'business_id' => $entity->business_id,
                'key' => 'S2',
                'description' => 'My Security 2',
            ]),
        ]);

        $facility1 = $entity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F1',
            'product' => Product::Overdraft,
            'lender' => 'ANZ',
            'existing_loan_amount' => Money::make(100000),
            'existing_loan_repayment' => Money::make(200000),
            'proposed_loan_amount' => Money::make(300000),
            'proposed_loan_repayment' => Money::make(400000),
        ]));
        $facility1->commercialScenarioSecurities()->sync(collect($securities)->map->id);

        $facility2 = $entity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F2',
            'product' => Product::CommercialTermLoan,
            'lender' => 'Westpac',
            'existing_loan_amount' => Money::make(400000),
            'existing_loan_repayment' => Money::make(300000),
            'proposed_loan_amount' => Money::make(200000),
            'proposed_loan_repayment' => Money::make(100000),
        ]));
        $facility2->commercialScenarioSecurities()->sync([$securities[1]->id]);

        expect($scenario->commercialScenarioEntities->first()->refresh())
            ->securities->toHaveCount(2)
            ->securities->toArray()->toEqualCanonicalizing([
                ['key' => 'S1', 'description' => 'My Security 1'],
                ['key' => 'S2', 'description' => 'My Security 2'],
            ])
            ->facilities->toHaveCount(2)
            ->facilities->toArray()->toEqualCanonicalizing([
                [
                    'key' => 'F1',
                    'product' => 'Overdraft',
                    'lender' => 'ANZ',
                    'existingLoan' => [
                        'value' => '100000.00',
                        'currency' => '$100,000.00',
                    ],
                    'existingRepayment' => [
                        'value' => '200000.00',
                        'currency' => '$200,000.00',
                    ],
                    'proposedLoan' => [
                        'value' => '300000.00',
                        'currency' => '$300,000.00',
                    ],
                    'proposedRepayment' => [
                        'value' => '400000.00',
                        'currency' => '$400,000.00',
                    ],
                    'securedBy' => ['S1', 'S2'],
                ],
                [
                    'key' => 'F2',
                    'product' => 'Commercial Term Loan',
                    'lender' => 'Westpac',
                    'existingLoan' => [
                        'value' => '400000.00',
                        'currency' => '$400,000.00',
                    ],
                    'existingRepayment' => [
                        'value' => '300000.00',
                        'currency' => '$300,000.00',
                    ],
                    'proposedLoan' => [
                        'value' => '200000.00',
                        'currency' => '$200,000.00',
                    ],
                    'proposedRepayment' => [
                        'value' => '100000.00',
                        'currency' => '$100,000.00',
                    ],
                    'securedBy' => ['S2'],
                ],
            ]);
    });

    it('removes entity data when a business is deleted', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        expect($scenario)->commercialScenarioEntities->toHaveCount(1);

        CommercialScenarioEntity::first()->business()->delete();

        expect($scenario->refresh())->commercialScenarioEntities->toHaveCount(0);
    });

    it('doesnt remove a business when entity is deleted', function () {
        $scenario = CommercialScenario::factory()
            ->for(Application::factory()->create())
            ->withEntity()
            ->create();

        $scenario->commercialScenarioEntities->first()->forceDelete();

        expect(Business::count())->toBeOne();
        expect(CommercialScenario::count())->toBeOne();
    });

    it('only shows scenarios entities for businesses in the part tree', function () {
        $scenario = CommercialScenario::factory()
            ->for($application = Application::factory()->withLoan()->create())
            ->withEntity()
            ->create();

        expect($scenario->commercialScenarioEntities->filter->isInPartTree())->toHaveCount(0);

        AddApplicationPart::make($application)
            ->add($scenario->commercialScenarioEntities->first()->business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        expect($scenario->refresh()->commercialScenarioEntities->filter->isInPartTree())->toHaveCount(1);
    });

    it('rekeys facilities and securities', function () {
        $entity = CommercialScenarioEntity::factory()
            ->for(CommercialScenario::factory()->for(Application::factory()))
            ->for(Business::factory())
            ->create();

        $entity->commercialScenarioSecurities()->saveMany([
            $security1 = CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $entity->commercial_scenario_id,
                'business_id' => $entity->business_id,
                'key' => 'RUBBISH',
            ]),
            $security2 = CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $entity->commercial_scenario_id,
                'business_id' => $entity->business_id,
                'key' => 'ALSO RUBBISH',
            ]),
        ]);

        $facility1 = $entity->commercialScenarioSecurities()->save(CommercialScenarioFacility::make([
            'key' => 'F1',
        ]));
        $facility1->commercialScenarioSecurities()->sync([$security1->id, $security2->id]);

        $facility2 = $entity->commercialScenarioSecurities()->save(CommercialScenarioFacility::make([
            'key' => 'F2',
        ]));
        $facility2->commercialScenarioSecurities()->sync([$security2->id]);

        $facility3 = $entity->commercialScenarioSecurities()->save(CommercialScenarioFacility::make([
            'key' => 'F3',
        ]));
        $facility3->commercialScenarioSecurities()->sync([$security1->id]);

        expect($entity->securitiesWithPrettyKeys()->map->key->toArray())->toBe([
            'S1',
            'S2',
        ]);

        expect($entity->facilitiesWithPrettyKeys()->map->key->toArray())->toBe([
            'F1',
            'F2',
            'F3',
        ]);

        expect($entity->facilitiesWithPrettyKeys()->map->securedBy->toArray())->toBe([
            ['S1', 'S2'],
            ['S2'],
            ['S1'],
        ]);
    });
});
