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

it('can remove a key contact from an organisation', function () {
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

    // Verify relationship exists
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeTrue();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.remove-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ],
        )
        ->assertNoContent();

    // Verify relationship was deleted
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeFalse();
});

it('does nothing when trying to remove non-existent key contact relationship', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Verify no relationship exists
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeFalse();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.remove-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ],
        )
        ->assertNoContent();

    // Verify still no relationship exists
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeFalse();
});

it('requires individualId parameter', function () {
    $user = User::factory()->newcrm()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.remove-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [],
        )
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('validates individual ID exists', function () {
    $user = User::factory()->newcrm()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.remove-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individualId' => 'non-existent-id',
            ],
        )
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('validates individual belongs to same group as organisation', function () {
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
            uri: route('api.v2.organisations.home.remove-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individualId' => $individualFromOtherGroup->id,
            ],
        )
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('only removes key contact relationships not other relationship types', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create key contact relationship
    AddCrmPart::make($group)
        ->add($individual)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    // Create another type of relationship (using director as an example)
    AddCrmPart::make($group)
        ->add($individual)
        ->to($organisation)
        ->as(Kinds\Part::director())
        ->save();

    // Verify both relationships exist
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeTrue();

    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists())->toBeTrue();

    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.home.remove-key-contact', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ],
        )
        ->assertNoContent();

    // Verify only key contact relationship was deleted
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::keyContact()->value)
        ->exists())->toBeFalse();

    // Verify director relationship still exists
    expect(Part::where('parent_partable_type', $organisation->getMorphClass())
        ->where('parent_partable_id', $organisation->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::director()->value)
        ->exists())->toBeTrue();
});
