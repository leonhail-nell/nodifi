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

it('creates a related entity that is an individual', function (Kinds\Part $kind) {
    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-individual', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'individualId' => $relatedIndividual->id,
                'throughOrganisationId' => null,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $relatedIndividual->id)
            ->where('parent_partable_type', $relatedIndividual->getMorphClass())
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

it('creates a professional contact from an individual through an organisation', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($relatedIndividual)
        ->to($organisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-individual', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'individualId' => $relatedIndividual->id,
                'throughOrganisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    $part = Part::query()
        ->where('parent_partable_id', $this->individual->id)
        ->where('parent_partable_type', $this->individual->getMorphClass())
        ->where('child_partable_id', $organisation->id)
        ->where('child_partable_type', $organisation->getMorphClass())
        ->where('kind_id', $kind->value)
        ->first();

    expect($part)
        ->not->toBeNull()
        ->metadata->childKeyIndividuals->toEqualCanonicalizing([
            $relatedIndividual->id,
        ]);
})->with([
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('cannot create a related entity for an invalid part kind', function (Kinds\Part $kind) {
    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-individual', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'individualId' => $relatedIndividual->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $relatedIndividual->id)
            ->where('parent_partable_type', $relatedIndividual->getMorphClass())
            ->where('child_partable_id', $this->individual->id)
            ->where('child_partable_type', $this->individual->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeFalse();
})->with([
    'partner' => fn () => Kinds\Part::partner(),
    'beneficial owner' => fn () => Kinds\Part::beneficialOwner(),
    'trustee' => fn () => Kinds\Part::trustee(),
]);

it('cannot create a connected organisation with an individual', function () {
    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-individual', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ConnectedOrganisation,
                'individualId' => $relatedIndividual->id,
                'kind' => Kinds\Part::beneficialOwner(),
            ]
        )
        ->assertUnprocessable();
});

it('does not create a part when one already exists', function () {
    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($relatedIndividual)
        ->as(Kinds\Part::accountant())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-individual', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'individualId' => $relatedIndividual->id,
                'kind' => Kinds\Part::accountant()->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $relatedIndividual->id)
            ->where('parent_partable_type', $relatedIndividual->getMorphClass())
            ->where('child_partable_id', $this->individual->id)
            ->where('child_partable_type', $this->individual->getMorphClass())
            ->where('kind_id', Kinds\Part::accountant()->value)
            ->count()
    )->toBe(1);
});

it('cannot add a professional contact when individual is not a child of the organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Not attached to $organisation as a child.
    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.add-individual', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'individualId' => $relatedIndividual->id,
                'throughOrganisationId' => $organisation->id,
                'kind' => Kinds\Part::accountant()->value,
            ]
        )
        ->assertUnprocessable();
});
