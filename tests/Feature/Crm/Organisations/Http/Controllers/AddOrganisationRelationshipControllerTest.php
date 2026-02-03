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

it('creates a connected organisation', function (
    Kinds\Business $rootKind,
    Kinds\Business $relatedKind,
    Kinds\Part $kind,
) {
    $this->organisation->update([
        'kind_id' => $rootKind->value,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'kind_id' => $relatedKind->value,
        ]);

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ConnectedOrganisation,
                'organisationId' => $organisation->id,
                'keyIndividuals' => [],
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeTrue();
})->with([
    'partner' => fn () => [
        'rootKind' => Kinds\Business::company(),
        'relatedKind' => Kinds\Business::partnership(),
        'kind' => Kinds\Part::partner(),
    ],
    'beneficial owner' => fn () => [
        'rootKind' => Kinds\Business::company(),
        'relatedKind' => Kinds\Business::company(),
        'kind' => Kinds\Part::beneficialOwner(),
    ],
    'trustee' => fn () => [
        'rootKind' => Kinds\Business::company(),
        'relatedKind' => Kinds\Business::trust(),
        'kind' => Kinds\Part::trustee(),
    ],
]);

it('creates a related entity that is an organisation without key individuals', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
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

it('creates a related entity that is an organisation with key individuals', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual3 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual1)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual2)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual3)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'keyIndividualIds' => [
                    $keyIndividual1->id,
                    $keyIndividual2->id,
                    $keyIndividual3->id,
                ],
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    $part = Part::query()
        ->where('parent_partable_id', $organisation->id)
        ->where('parent_partable_type', $organisation->getMorphClass())
        ->where('child_partable_id', $this->organisation->id)
        ->where('child_partable_type', $this->organisation->getMorphClass())
        ->where('kind_id', $kind->value)
        ->first();

    expect($part)
        ->not->toBeNull()
        ->metadata->parentKeyIndividuals->toEqualCanonicalizing([
            $keyIndividual1->id,
            $keyIndividual2->id,
            $keyIndividual3->id,
        ]);
})->with([
    'guarantor' => fn () => Kinds\Part::guarantor(),
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('creates a professional contact that is an organisation without key individuals', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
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
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $this->organisation->id)
            ->where('parent_partable_type', $this->organisation->getMorphClass())
            ->where('child_partable_id', $organisation->id)
            ->where('child_partable_type', $organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeTrue();
})->with([
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('creates a professional contact that is an organisation with key individuals', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual3 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual1)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual2)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual3)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'organisationId' => $organisation->id,
                'keyIndividualIds' => [
                    $keyIndividual1->id,
                    $keyIndividual2->id,
                    $keyIndividual3->id,
                ],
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
            $keyIndividual1->id,
            $keyIndividual2->id,
            $keyIndividual3->id,
        ]);
})->with([
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('cannot create a connected organisation for an invalid part kind', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ConnectedOrganisation,
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->exists()
    )->toBeFalse();
})->with([
    'director' => fn () => Kinds\Part::director(),
    'gurantor' => fn () => Kinds\Part::guarantor(),
    'solicitor' => fn () => Kinds\Part::solicitor(),
    'accountant' => fn () => Kinds\Part::accountant(),
]);

it('cannot create a related entity for an invalid part kind', function (Kinds\Part $kind) {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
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
    $organisation = Organisation::factory()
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
                'organisationId' => $organisation->id,
                'kind' => $kind->value,
            ]
        )
        ->assertUnprocessable();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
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

it('does not create a part when one already exists', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'kind_id' => Kinds\Business::company(),
        ]);

    AddCrmPart::make($this->brokerGroup)
        ->add($this->organisation)
        ->to($organisation)
        ->as(Kinds\Part::accountant())
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ConnectedOrganisation,
                'organisationId' => $organisation->id,
                'kind' => Kinds\Part::beneficialOwner()->value,
            ]
        )
        ->assertNoContent();

    expect(
        Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $this->organisation->id)
            ->where('child_partable_type', $this->organisation->getMorphClass())
            ->where('kind_id', Kinds\Part::beneficialOwner()->value)
            ->count()
    )->toBe(1);
});

it('updates a related entity part when one already exists', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual3 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual1)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual2)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual3)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    // Part is existing.
    $part = AddCrmPart::make($this->brokerGroup)
        ->add($this->organisation)
        ->to($organisation)
        ->as(Kinds\Part::accountant())
        ->withParentKeyIndividuals($keyIndividual2, $keyIndividual3)
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'keyIndividualIds' => [
                    $keyIndividual1->id,
                    $keyIndividual3->id,
                ],
                'kind' => Kinds\Part::accountant(),
            ]
        )
        ->assertNoContent();

    expect($part->refresh()->metadata->parentKeyIndividuals)->toEqualCanonicalizing([
        $keyIndividual1->id,
        $keyIndividual2->id,
        $keyIndividual3->id,
    ]);
});

it('updates a professional contact part when one already exists', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual3 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual1)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual2)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual3)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    // Part is existing.
    $part = AddCrmPart::make($this->brokerGroup)
        ->add($organisation)
        ->to($this->organisation)
        ->as(Kinds\Part::accountant())
        ->withChildKeyIndividuals($keyIndividual2, $keyIndividual3)
        ->save();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::ProfessionalContact,
                'organisationId' => $organisation->id,
                'keyIndividualIds' => [
                    $keyIndividual1->id,
                    $keyIndividual3->id,
                ],
                'kind' => Kinds\Part::accountant(),
            ]
        )
        ->assertNoContent();

    expect($part->refresh()->metadata->childKeyIndividuals)->toEqualCanonicalizing([
        $keyIndividual1->id,
        $keyIndividual2->id,
        $keyIndividual3->id,
    ]);
});

it('cannot add a related entity key individual that is not a child of the organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Not attached to $organisation as a child.
    $keyIndividual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'keyIndividualIds' => [
                    $keyIndividual1->id,
                ],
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

it('cannot add a related entity key individual that is a child but not a key contact of the organisation', function () {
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

    test()
        ->actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.add-organisation', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'relationshipType' => RelationshipType::RelatedEntity,
                'organisationId' => $organisation->id,
                'keyIndividualIds' => [
                    $keyIndividual->id,
                ],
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
