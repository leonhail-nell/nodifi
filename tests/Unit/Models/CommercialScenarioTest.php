<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Data\CommercialScenarios\FacilityData;
use App\Data\CommercialScenarios\SecurityData;
use App\Enums\CommercialLending\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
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

        $scenario->commercialScenarioEntities->first()->update([
            'securities' => null,
            'facilities' => null,
        ]);

        expect($scenario->commercialScenarioEntities->first()->refresh())
            ->securities->toHaveCount(0)
            ->facilities->toHaveCount(0);

        $scenario->commercialScenarioEntities->first()->update([
            'securities' => [
                new SecurityData(key: 'S1', description: 'My Security 1'),
                new SecurityData(key: 'S2', description: 'My Security 2'),
            ],
            'facilities' => [
                FacilityData::from([
                    'key' => 'F1',
                    'product' => Product::Overdraft,
                    'lender' => 'ANZ',
                    'existingLoan' => Money::make(100000),
                    'existingRepayment' => Money::make(200000),
                    'proposedLoan' => Money::make(300000),
                    'proposedRepayment' => Money::make(400000),
                    'securedBy' => ['S1', 'S2'],
                ]),
                new FacilityData(
                    key: 'F2',
                    product: Product::CommercialTermLoan,
                    lender: 'Westpac',
                    existingLoan: Money::make(400000),
                    existingRepayment: Money::make(300000),
                    proposedLoan: Money::make(200000),
                    proposedRepayment: Money::make(100000),
                    securedBy: ['S2'],
                ),
            ],
        ]);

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
            ->create([
                'securities' => [
                    new SecurityData(key: 'RUBBISH', description: 'Test Security 1'),
                    new SecurityData(key: 'ALSO RUBBISH', description: 'Test Security 2'),
                ],
                'facilities' => [
                    new FacilityData(
                        key: 'GARBAGE',
                        product: Product::Overdraft,
                        lender: 'ANZ',
                        existingLoan: Money::make(100000),
                        existingRepayment: Money::make(200000),
                        proposedLoan: Money::make(300000),
                        proposedRepayment: Money::make(400000),
                        securedBy: ['RUBBISH', 'ALSO RUBBISH'],
                    ),
                    new FacilityData(
                        key: 'ITS ALL GARBAGE',
                        product: Product::CommercialTermLoan,
                        lender: 'Westpac',
                        existingLoan: Money::make(500000),
                        existingRepayment: Money::make(600000),
                        proposedLoan: Money::make(700000),
                        proposedRepayment: Money::make(800000),
                        securedBy: ['ALSO RUBBISH'],
                    ),
                    new FacilityData(
                        key: 'F3',
                        product: Product::CommercialTermLoan,
                        lender: 'Westpac',
                        existingLoan: Money::make(500000),
                        existingRepayment: Money::make(600000),
                        proposedLoan: Money::make(700000),
                        proposedRepayment: Money::make(800000),
                        securedBy: ['RUBBISH'],
                    ),
                ],
            ]);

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
