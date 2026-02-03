<?php

declare(strict_types=1);

use App\Crm\Enums\RelationshipType;
use App\Lodata\Models\Part;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('creates a related entity that is an organisation', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $this->individual->id)
            ->where('child_partable_type', $this->individual->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeTrue();
})->with([
    'guarantor' => fn () => Kinds\Part::guarantor(),
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('creates a professional contact that is an organisation', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $this->individual->id)
            ->where('parent_partable_type', $this->individual->getMorphClass())
            ->where('child_partable_id', $organisation->id)
            ->where('child_partable_type', $organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeTrue();
})->with([
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('creates an organisation relationship with key individuals', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'kind' => Kinds\Part::solicitor()->value,
                'keyIndividualIds' => [$keyIndividual->id],
            ]
        )
        ->assertNoContent();

    $part = Part::query()
        ->where('parent_partable_id', $organisation->id)
        ->where('parent_partable_type', $organisation->getMorphClass())
        ->where('child_partable_id', $this->individual->id)
        ->where('child_partable_type', $this->individual->getMorphClass())
        ->where('kind_id', Kinds\Part::solicitor()->value)
        ->first();

    expect($part)
        ->not->toBeNull()
        ->metadata->parentKeyIndividuals->toEqualCanonicalizing([
            $keyIndividual->id,
        ]);
});

it('cannot create an organisation relationship for an invalid part kind', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();
})->with([
    'partner' => fn () => Kinds\Part::partner(),
    'director' => fn () => Kinds\Part::director(),
]);

it('cannot add key individuals that are not children of the organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Not attached to $organisation as a child.
    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'kind' => Kinds\Part::solicitor()->value,
                'keyIndividualIds' => [$keyIndividual->id],
            ]
        )
        ->assertUnprocessable();
});

it('cannot add key individuals that are children but not key contacts of the organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'kind_id' => Kinds\Business::company(),
        ]);

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Attached as a director (not a key contact kind).
    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($organisation)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'kind' => Kinds\Part::solicitor()->value,
                'keyIndividualIds' => [$keyIndividual->id],
            ]
        )
        ->assertUnprocessable();
});

it('cannot add key individuals to a connected organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'kind_id' => Kinds\Business::company(),
        ]);

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($organisation)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-organisation', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ConnectedOrganisation,
                'organisationId' => $organisation->id,
                'kind' => Kinds\Part::beneficialOwner()->value,
                'keyIndividualIds' => [$keyIndividual->id],
            ]
        )
        ->assertUnprocessable();
});
