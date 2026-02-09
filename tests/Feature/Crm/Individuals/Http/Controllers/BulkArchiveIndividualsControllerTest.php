<?php

declare(strict_types=1);

use App\Crm\Individuals\Http\Controllers\BulkArchiveIndividualsController;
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

describe(BulkArchiveIndividualsController::class, function () {
    it('validates that individuals are required', function () {
        postJson(route('api.v2.individuals.bulk.archive'))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals']);
    });

    it('validates that individuals must be an array', function () {
        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => 'not-an-array',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals']);
    });

    it('validates that individuals must exist', function () {
        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => ['non-existent-id'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals.0']);
    });

    it('validates that at least one individual is required', function () {
        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => [],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individuals']);
    });

    it('authorises that the user can update each individual', function () {
        $otherGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($otherGroup)
            ->create();

        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => [$individual->id],
        ])
            ->assertForbidden();
    });

    it('can bulk archive individuals', function () {
        $individuals = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->count(3)
            ->create();

        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => $individuals->pluck('id')->toArray(),
        ])
            ->assertCreated()
            ->assertJson(['affected' => 3]);

        $individuals->each(
            fn (Individual $individual) => expect($individual->refresh())->is_archived->toBeTrue()
        );
    });

    it('does not count already archived individuals as affected', function () {
        $active = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();

        $archived = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->archived()
            ->create();

        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => [$active->id, $archived->id],
        ])
            ->assertCreated()
            ->assertJson(['affected' => 1]);

        expect($active->refresh())->is_archived->toBeTrue();
    });

    it('does not overwrite existing archived_at timestamps', function () {
        Date::setTestNow(Date::create(2025));

        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create(['archived_at' => Date::create(2024, 7, 14)]);

        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => [$individual->id],
        ])
            ->assertCreated()
            ->assertJson(['affected' => 0]);

        expect($individual->refresh())
            ->archived_at->toEqual(Date::create(2024, 7, 14));
    });

    it('returns zero affected when all individuals are already archived', function () {
        $individuals = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->archived()
            ->count(2)
            ->create();

        postJson(route('api.v2.individuals.bulk.archive'), [
            'individuals' => $individuals->pluck('id')->toArray(),
        ])
            ->assertCreated()
            ->assertJson(['affected' => 0]);
    });
});
