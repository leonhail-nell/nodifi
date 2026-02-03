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

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('creates a related entity that is an individual', function (Kinds\Part $kind) {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'individualId' => $individual->id,
                'throughOrganisationId' => null,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $individual->id)
            ->where('parent_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeTrue();
})->with([
    'guarantor' => fn () => Kinds\Part::guarantor(),
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('creates a professional contact from an individual through an organisation', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($individual)
        ->to($organisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'individualId' => $individual->id,
                'throughOrganisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    $part = Part::query()
        ->where('parent_partable_id', $this->organisation->id)
        ->where('parent_partable_type', $this->organisation->getMorphClass())
        ->where('child_partable_id', $organisation->id)
        ->where('child_partable_type', $organisation->getMorphClass())
        ->where('kind_id', $kind->value)
        ->first();

    expect($part)
        ->not->toBeNull()
        ->metadata->childKeyIndividuals->toEqualCanonicalizing([
            $individual->id,
        ]);
})->with([
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('cannot create a related entity for an invalid part kind', function (Kinds\Part $kind) {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'individualId' => $individual->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $individual->id)
            ->where('parent_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeFalse();
})->with([
    'partner' => fn () => Kinds\Part::partner(),
    'beneficial owner' => fn () => Kinds\Part::beneficialOwner(),
    'trustee' => fn () => Kinds\Part::trustee(),
]);

it('cannot create a professional contact for an invalid part kind', function (Kinds\Part $kind) {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'individualId' => $individual->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $individual->id)
            ->where('parent_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeFalse();
})->with([
    'partner' => fn () => Kinds\Part::partner(),
    'beneficial owner' => fn () => Kinds\Part::beneficialOwner(),
    'trustee' => fn () => Kinds\Part::trustee(),
]);

it('cannot create a connected organisation with an individual', function () {
    $this->organisation->update([
        'kind_id' => Kinds\Business::company(),
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ConnectedOrganisation,
                'individualId' => $individual->id,
                'kind' => Kinds\Part::beneficialOwner(),
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $individual->id)
            ->where('parent_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', Kinds\Part::beneficialOwner()->value)
            ->exists()
    )->toBeFalse();
});

it('does not create a part when one already exists', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($this->organisation)
        ->to($individual)
        ->as(Kinds\Part::accountant())
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'individualId' => $individual->id,
                'kind' => Kinds\Part::accountant()->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $individual->id)
            ->where('parent_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', Kinds\Part::accountant()->value)
            ->count()
    )->toBe(1);
});

it('updates a part when one already exists', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($individual1)
        ->to($organisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($individual2)
        ->to($organisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($organisation)
        ->to($this->organisation)
        ->as(Kinds\Part::accountant())
        ->withChildKeyIndividuals($individual1)
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-individual', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'individualId' => $individual2->id,
                'throughOrganisationId' => $organisation->id,
                'kind' => Kinds\Part::accountant()->value,
            ]
        )
        ->assertNoContent();

    expect($part->refresh()->metadata->childKeyIndividuals)->toEqualCanonicalizing([
        $individual1->id,
        $individual2->id,
    ]);
});

it('cannot add a related entity key individual that is not a child of the organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Not attached to $organisation as a child.
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'individualId' => $individual->id,
                'throughOrganisationId' => $organisation->id,
                'kind' => Kinds\Part::accountant(),
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', Kinds\Part::accountant()->value)
            ->exists()
    )->toBeFalse();
});
