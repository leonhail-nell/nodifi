<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('can add key contacts to an organisation', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => [$individual1->id, $individual2->id],
            ],
        )
        ->assertNoContent();

    // Verify relationships were created
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual1->getMorphClass())
        ->where('child_partable_id', $individual1->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeTrue();

    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual2->getMorphClass())
        ->where('child_partable_id', $individual2->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeTrue();
});

it('requires individuals array', function () {
    $user = User::factory()->newcrm()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [],
        )
        ->assertJsonValidationErrors([
            'individuals',
        ]);
});

it('requires non-empty individuals array', function () {
    $user = User::factory()->newcrm()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => [],
            ],
        )
        ->assertJsonValidationErrors([
            'individuals',
        ]);
});

it('validates individual IDs exist', function () {
    $user = User::factory()->newcrm()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => ['non-existent-id'],
            ],
        )
        ->assertJsonValidationErrors([
            'individuals.0',
        ]);
});

it('validates individuals belong to same group as organisation', function () {
    $user = User::factory()->newcrm()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    $otherGroup = Group::factory()->newcrm()->create();
    $individualFromOtherGroup = Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => [$individualFromOtherGroup->id],
            ],
        )
        ->assertJsonValidationErrors([
            'individuals.0',
        ]);
});

it('prevents adding existing key contact relationships', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create existing relationship
    AddCrmPart::make($group)
        ->add($individual)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => [$individual->id],
            ],
        )
        ->assertStatus(422)
        ->tap(fn ($response) => expect($response->json())
            ->errors->individuals->toContain('This individual is already connected as a key contact to the organisation.')
        );
});

it('only processes valid individuals when all are valid', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $validIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $existingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create existing relationship for one individual
    AddCrmPart::make($group)
        ->add($existingIndividual)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => [$validIndividual->id, $existingIndividual->id],
            ],
        )
        ->assertUnprocessable();

    // Verify no new relationships were created due to validation error
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $validIndividual->getMorphClass())
        ->where('child_partable_id', $validIndividual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeFalse();
});

it('can add single key contact', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.add-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individuals' => [$individual->id],
            ],
        )
        ->assertNoContent();

    // Verify relationship was created
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeTrue();
});
