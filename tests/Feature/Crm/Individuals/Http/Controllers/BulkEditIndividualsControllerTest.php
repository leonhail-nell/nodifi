<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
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

it('validates that individuals must belong to the users group', function () {
    $otherGroup = Group::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create();

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => [$individual->id],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['individuals.0']);
});

it('validates that addMarketingTags must contain valid tag ids', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => [$individual->id],
        'addMarketingTags' => ['non-existent-id'],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['addMarketingTags.0']);
});

it('validates that removeMarketingTags must contain valid tag ids', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => [$individual->id],
        'removeMarketingTags' => ['non-existent-id'],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['removeMarketingTags.0']);
});

it('validates that marketing tags must belong to the users group', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $otherGroup = Group::factory()->newcrm()->create();
    $tag = MarketingTag::factory()->ownedByBrokerGroup($otherGroup)->create();

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => [$individual->id],
        'addMarketingTags' => [$tag->id],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['addMarketingTags.0']);
});

it('attaches marketing tags to individuals', function () {
    $individuals = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(2)
        ->create();

    $tag = MarketingTag::factory()->ownedByBrokerGroup($this->brokerGroup)->create();

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => $individuals->pluck('id')->toArray(),
        'addMarketingTags' => [$tag->id],
    ])
        ->assertCreated()
        ->assertJson(['affected' => 2]);

    $individuals->each(fn (Individual $individual) => expect($individual->fresh()->marketingTags->pluck('id'))->toContain($tag->id));
});

it('detaches marketing tags from individuals', function () {
    $individuals = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(2)
        ->create();

    $tag = MarketingTag::factory()->ownedByBrokerGroup($this->brokerGroup)->create();

    $individuals->each(fn (Individual $individual) => $individual->marketingTags()->attach($tag));

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => $individuals->pluck('id')->toArray(),
        'removeMarketingTags' => [$tag->id],
    ])
        ->assertCreated()
        ->assertJson(['affected' => 2]);

    $individuals->each(fn (Individual $individual) => expect($individual->fresh()->marketingTags)->toBeEmpty());
});

it('returns the correct affected count', function () {
    $individuals = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->count(3)
        ->create();

    $tag = MarketingTag::factory()->ownedByBrokerGroup($this->brokerGroup)->create();

    postJson(route('api.v2.individuals.bulk.edit'), [
        'individuals' => $individuals->pluck('id')->toArray(),
        'addMarketingTags' => [$tag->id],
    ])
        ->assertCreated()
        ->assertJson(['affected' => 3]);
});
