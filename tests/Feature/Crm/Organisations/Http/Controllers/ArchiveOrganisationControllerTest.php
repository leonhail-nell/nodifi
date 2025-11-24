<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    actingAs($this->broker);
});

it('can archive an existing organisation', function () {
    postJson(
        uri: route('api.v2.organisations.archive', [
            'organisation' => $this->organisation->id,
        ]),
    )->assertNoContent();

    expect($this->organisation->refresh())->isArchived()->toBeTrue();
});

it('does not overwrite an existing archived_at timestamp', function () {
    Date::setTestNow(Date::create(2025));

    $this->organisation->update(['archived_at' => Date::create(2024, 7, 14)]);

    postJson(
        uri: route('api.v2.organisations.archive', [
            'organisation' => $this->organisation->id,
        ]),
    )->assertNoContent();

    expect($this->organisation->refresh())
        ->isArchived()->toBeTrue()
        ->archived_at->toEqual(Date::create(2024, 7, 14));
});
