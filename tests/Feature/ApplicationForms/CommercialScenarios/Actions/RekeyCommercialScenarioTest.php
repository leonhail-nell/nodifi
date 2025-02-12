<?php

declare(strict_types=1);

use App\ApplicationForms\CommercialScenarios\Actions\RekeyCommercialScenario;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('adds keys to facilities', function () {
    $this->travelTo('2024-01-01');

    $scenario = CommercialScenario::factory()
        ->for($this->application = Application::factory()->withLoan())
        ->create();

    $entity1 = $scenario->commercialScenarioEntities()->save(CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->make());

    $entity2 = $scenario->commercialScenarioEntities()->save(CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->make());

    $this->travelTo('2024-01-03');
    $entity1->commercialScenarioFacilities()->save($facility1 = CommercialScenarioFacility::factory()->make());
    $entity2->commercialScenarioFacilities()->save($facility2 = CommercialScenarioFacility::factory()->make());

    $this->travelTo('2024-01-02');
    $entity1->commercialScenarioFacilities()->save($facility3 = CommercialScenarioFacility::factory()->make());
    $entity2->commercialScenarioFacilities()->save($facility4 = CommercialScenarioFacility::factory()->make());

    app(RekeyCommercialScenario::class)->__invoke($scenario);

    expect($facility1->refresh()->key)->toBe('F2');
    expect($facility2->refresh()->key)->toBe('F2');
    expect($facility3->refresh()->key)->toBe('F1');
    expect($facility4->refresh()->key)->toBe('F1');
});

it('adds keys to securities', function () {
    $this->travelTo('2024-01-01');

    $scenario = CommercialScenario::factory()
        ->for($this->application = Application::factory()->withLoan())
        ->create();

    $entity = $scenario->commercialScenarioEntities()->save(CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->make());

    $entity->commercialScenarioFacilities()->save($facility = CommercialScenarioFacility::factory()->make());

    $this->travelTo('2024-01-03');
    $scenario->commercialScenarioSecurities()->save($security1 = CommercialScenarioSecurity::factory()->make());

    $this->travelTo('2024-01-02');
    $scenario->commercialScenarioSecurities()->save($security2 = CommercialScenarioSecurity::factory()->make());

    $facility->commercialScenarioSecurities()->sync([
        $security1->id,
        $security2->id,
    ]);

    app(RekeyCommercialScenario::class)->__invoke($scenario);

    expect($security1->refresh()->key)->toBe('S2');
    expect($security2->refresh()->key)->toBe('S1');
});

it('skips unused securities', function () {
    $scenario = CommercialScenario::factory()
        ->for($this->application = Application::factory()->withLoan())
        ->create();

    $scenario->commercialScenarioSecurities()->save($security1 = CommercialScenarioSecurity::factory()->make());

    app(RekeyCommercialScenario::class)->__invoke($scenario);

    expect($security1->refresh()->key)->toBe('');
});
