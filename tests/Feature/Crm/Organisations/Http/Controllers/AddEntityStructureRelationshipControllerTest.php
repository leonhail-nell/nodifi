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

    // Create a director relationship to serve as the parent in entity structure
    $this->director = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $this->directorPart = AddCrmPart::make($brokerGroup)
        ->add($this->director)
        ->to($this->organisation)
        ->as(Kinds\Part::director())
        ->save();
});

it('validates parentId parameter is required', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'parentId',
        ]);
});

it('validates parentId must exist', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => 'nonexistent-part-id',
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'parentId',
        ]);
});

it('validates kind parameter is required', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'kind',
        ]);
});

it('validates kind parameter must be valid Part enum', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => 'invalid-kind',
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'kind',
        ]);
});

it('validates kind must be valid entity structure kind', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::keyContact()->value, // Not an entity structure kind
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'kind',
        ]);
});

it('validates either organisationId or individualId must be provided', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'organisationId',
            'individualId',
        ]);
});

it('validates that both organisationId and individualId cannot be provided', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'individualId' => $individual->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'organisationId',
            'individualId',
        ]);
});

it('validates organisationId must exist', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => 'nonexistent-org-id',
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'organisationId',
        ]);
});

it('validates individualId must exist', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'individualId' => 'nonexistent-individual-id',
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('validates parent must belong to organisation entity structure', function () {
    // Create a part that belongs to a different organisation
    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $otherDirector = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $otherPart = AddCrmPart::make($this->broker->defaultGroup)
        ->add($otherDirector)
        ->to($otherOrganisation)
        ->as(Kinds\Part::director())
        ->save();

    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $otherPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'parentId' => 'This relationship does not belong to the organisation entity structure.',
        ]);
});

it('successfully creates relationship with organisation as child of existing part', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertNoContent();

    // Verify the relationship was created with the director as parent
    $newPart = Part::where('parent_partable_type', $this->director->getMorphClass())
        ->where('parent_partable_id', $this->director->id)
        ->where('child_partable_type', $childOrganisation->getMorphClass())
        ->where('child_partable_id', $childOrganisation->id)
        ->where('kind_id', Kinds\Part::trustee()->value)
        ->first();

    expect($newPart)->not->toBeNull();
});

it('successfully creates relationship with root organisation', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->organisation->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertNoContent();

    $newPart = Part::where('parent_partable_type', $this->organisation->getMorphClass())
        ->where('parent_partable_id', $this->organisation->id)
        ->where('child_partable_type', $childOrganisation->getMorphClass())
        ->where('child_partable_id', $childOrganisation->id)
        ->where('kind_id', Kinds\Part::trustee()->value)
        ->first();

    expect($newPart)->not->toBeNull();
});

it('successfully creates relationship with individual as child of existing part', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'individualId' => $individual->id,
                'kind' => Kinds\Part::beneficialOwner()->value,
            ]
        )
        ->assertNoContent();

    // Verify the relationship was created with the director as parent
    $newPart = Part::where('parent_partable_type', $this->director->getMorphClass())
        ->where('parent_partable_id', $this->director->id)
        ->where('child_partable_type', $individual->getMorphClass())
        ->where('child_partable_id', $individual->id)
        ->where('kind_id', Kinds\Part::beneficialOwner()->value)
        ->first();

    expect($newPart)->not->toBeNull();
});

it('returns validation error when relationship already exists', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    // Create the relationship first
    AddCrmPart::make($this->broker->defaultGroup)
        ->add($childOrganisation)
        ->to($this->director)
        ->as(Kinds\Part::trustee())
        ->save();

    // Try to create the same relationship again
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'kind' => 'This relationship already exists for the specified organisation and part kind.',
        ]);
});

it('allows same child with different part kinds under same parent', function () {
    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    // Create first relationship as trustee
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertNoContent();

    // Create second relationship with different kind (this should work since it's different kind)
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $childOrganisation->id,
                'kind' => Kinds\Part::partner()->value,
            ]
        )
        ->assertNoContent();

    $trusteePart = Part::where('child_partable_id', $childOrganisation->id)
        ->where('kind_id', Kinds\Part::trustee()->value)
        ->first();

    $partnerPart = Part::where('child_partable_id', $childOrganisation->id)
        ->where('kind_id', Kinds\Part::partner()->value)
        ->first();

    expect($trusteePart)->not->toBeNull();
    expect($partnerPart)->not->toBeNull();
});

it('returns an error if the organisation is not in the same group', function () {
    $child = Organisation::factory()
        ->ownedByBrokerGroup(Group::factory()->newcrm()->create())
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'organisationId' => $child->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'organisationId',
        ]);
});

it('returns an error if the individual is not in the same group', function () {
    $child = Individual::factory()
        ->ownedByBrokerGroup(Group::factory()->newcrm()->create())
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $this->directorPart->child->id,
                'individualId' => $child->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('returns an error if the part is not in the same group', function () {
    $child = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $parent = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.entity-structure.add-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'parentId' => $parent->id,
                'individualId' => $child->id,
                'kind' => Kinds\Part::trustee()->value,
            ]
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'parentId',
        ]);
});
