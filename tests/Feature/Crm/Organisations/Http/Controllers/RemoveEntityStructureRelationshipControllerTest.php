<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);
    $this->broker->save();

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();
});

it('validates required partId parameter', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: []
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'partId',
        ]);
});

it('validates partId must be a string', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => 123,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'partId',
        ]);
});

it('validates partId must exist in parts table', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => 'nonexistent-part-id',
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'partId',
        ]);
});

it('returns validation error when part does not belong to organisation entity structure', function () {
    // Create a part that's not in entity structure (e.g., keyContact)
    $nonEntityStructurePart = Part::factory()
        ->keyContact()
        ->create([
            'parent_partable_type' => Organisation::class,
            'parent_partable_id' => $this->organisation->id,
        ]);

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $nonEntityStructurePart->id,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'partId' => 'This relationship does not belong to the organisation entity structure.',
        ]);
});

it('returns validation error when part belongs to different organisation', function () {
    $anotherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $partFromDifferentOrg = Part::factory()
        ->director()
        ->create([
            'parent_partable_type' => Organisation::class,
            'parent_partable_id' => $anotherOrganisation->id,
        ]);

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $partFromDifferentOrg->id,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'partId' => 'This relationship does not belong to the organisation entity structure.',
        ]);
});

it('successfully removes entity structure relationship', function () {
    $individual = Individual::factory()->ownedByBrokerGroup($this->organisation->owningBrokerGroup)->create();

    $part = AddCrmPart::make($this->organisation->owningBrokerGroup)
        ->add($individual)
        ->to($this->organisation)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ]
        )
        ->assertNoContent();

    expect($part->fresh())->toBeNull();
});

it('validates part must be directly related to the organisation as parent', function () {
    $individual = Individual::factory()->ownedByBrokerGroup($this->organisation->owningBrokerGroup)->create();

    $part = AddCrmPart::make($this->organisation->owningBrokerGroup)
        ->add($this->organisation)
        ->to($individual)
        ->as(Kinds\Part::beneficialOwner())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'partId' => 'This relationship does not belong to the organisation entity structure.',
        ]);
});
