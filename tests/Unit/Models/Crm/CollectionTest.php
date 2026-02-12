<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($individual1)
        ->won()
        ->create();

    Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($individual1)
        ->lost()
        ->create();

    Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($individual1)
        ->won()
        ->create();

    Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($individual2)
        ->won()
        ->create();

    Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($individual2)
        ->lost()
        ->create();

    $this->collection = Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->hasIndividual($individual1)
        ->hasIndividual($individual2)
        ->create();
});

it('can archive a collection', function () {
    $this->collection->archive();

    expect($this->collection->is_archived)->toBeTrue();
});

it('can unarchive a collection', function () {
    $this->collection->update([
        'archived_at' => Date::now(),
    ]);

    $this->collection->unarchive();

    expect($this->collection->is_archived)->toBeFalse();
});

it('does not overwrite an existing archived timestamp', function () {
    Date::setTestNow(Date::create(2025));

    $this->collection->update([
        'archived_at' => Date::create(2024, 7, 14),
    ]);

    $this->collection->archive();

    expect($this->collection)
        ->is_archived->toBeTrue()
        ->archived_at->toEqual(Date::create(2024, 7, 14));
});

it('can calculate the total number of won loans for the collection', function () {
    expect($this->collection->refresh()->totalWonLoans())->toBe(3);
});
