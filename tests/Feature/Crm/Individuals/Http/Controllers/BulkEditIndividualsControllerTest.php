<?php

declare(strict_types=1);

use App\Crm\Enums\TaggedRole;
use App\Crm\Individuals\Http\Controllers\BulkEditIndividualsController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);

    actingAs($this->broker);
});

describe(BulkEditIndividualsController::class, function () {
    it('validates that individuals are required', function () {
        postJson(route('api.v2.individuals.bulk.edit'))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals']);
    });

    it('validates that individuals must be an array', function () {
        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => 'not-an-array',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals']);
    });

    it('validates that individuals must exist', function () {
        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => ['non-existent-id'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals.0']);
    });

    it('validates that at least one individual is required', function () {
        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => [],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals']);
    });

    it('validates that add_roles must contain valid roles', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();

        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => [$individual->id],
            'addRoles' => ['InvalidRole'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['addRoles.0']);
    });

    it('validates that remove_roles must contain valid roles', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();

        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => [$individual->id],
            'removeRoles' => ['InvalidRole'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['removeRoles.0']);
    });

    it('authorises that the user can update each individual', function () {
        $otherGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($otherGroup)
            ->create();

        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => [$individual->id],
            'addRoles' => [TaggedRole::Client->value],
        ])
            ->assertForbidden();
    });

    it('accepts valid role values', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();

        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => [$individual->id],
            'addRoles' => [TaggedRole::Client->value],
            'removeRoles' => [TaggedRole::Introducer->value],
        ])
            ->assertCreated()
            ->assertJson(['affected' => 0]);
    });

    it('returns zero affected as role editing is not yet implemented', function () {
        $individuals = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->count(3)
            ->create();

        postJson(route('api.v2.individuals.bulk.edit'), [
            'individuals' => $individuals->pluck('id')->toArray(),
            'addRoles' => [TaggedRole::Client->value],
        ])
            ->assertCreated()
            ->assertJson(['affected' => 0]);
    });
});
