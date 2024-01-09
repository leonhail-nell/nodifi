<?php

declare(strict_types=1);

use App\Data\Applications\RoleData;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct role data from people', function () {
    $application = Application::factory()->commercialEntity()->create();

    $person = $application->people->first();

    $roleTest = RoleData::from($person->parentParts()?->first());

    $this->assertInstanceOf(RoleData::class, $roleTest);
});

it('creates and returns the correct role data from business', function () {
    $application = Application::factory()->commercialEntity()->create();

    $business = $application->businesses->first();

    $roleTest = RoleData::from($business->parentParts()?->first());

    $this->assertInstanceOf(RoleData::class, $roleTest);
});
