<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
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

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('returns no content response', function () {
    $part = AddCrmPart::make($this->brokerGroup)
        ->add(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->to($this->organisation)
        ->as(Kinds\Part::accountant())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertNoContent();
});

it('removes a connected organisation', function () {
    $organisation = Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    $connectedOrganisation = Organisation::firstWhere('legal_name', 'Grapes Co. Pty Ltd');

    $part = $organisation
        ->refresh()
        ->parentParts
        ->filter->hasKind(Kinds\Part::beneficialOwner())
        ->filter(fn ($part) => $part->parent_partable_id === $connectedOrganisation->id)
        ->first();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())->toBeNull();
});

it('removes a related entity', function () {
    $organisation = Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    $connectedIndividual = Individual::firstWhere('first_name', 'George');

    $part = $organisation
        ->refresh()
        ->parentParts
        ->filter->hasKind(Kinds\Part::accountant())
        ->filter(fn ($part) => $part->parent_partable_id === $connectedIndividual->id)
        ->first();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())->toBeNull();
});

it('removes a professional contact', function () {
    $organisation = Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    $connectedOrganisation = Organisation::firstWhere('legal_name', 'Ultimo Law Pty Ltd');

    $part = $organisation
        ->refresh()
        ->childParts
        ->filter->hasKind(Kinds\Part::solicitor())
        ->filter(fn ($part) => $part->child_partable_id === $connectedOrganisation->id)
        ->first();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())->toBeNull();
});

it('removes a key individual on a professional contact', function () {
    $organisation = Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    $professionalContact = Organisation::firstWhere('legal_name', 'Ultimo Law Pty Ltd');

    $keyIndividual = Individual::firstWhere('first_name', 'Olivia');

    $part = $organisation
        ->refresh()
        ->childParts
        ->filter->hasKind(Kinds\Part::solicitor())
        ->filter(fn ($part) => $part->child_partable_id === $professionalContact->id)
        ->first();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $part->id,
                'keyIndividualId' => $keyIndividual->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())
        ->not->toBeNull()
        ->metadata->childKeyIndividuals->toHaveCount(0);
});

it('removes a key individual on a related entity', function () {
    $relatedOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::guarantor())
        ->save();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($this->organisation)
        ->to($relatedOrganisation)
        ->as(Kinds\Part::guarantor())
        ->withParentKeyIndividuals($keyIndividual)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $part->id,
                'keyIndividualId' => $keyIndividual->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())
        ->not->toBeNull()
        ->metadata->parentKeyIndividuals->toHaveCount(0);
});

it('fails if the part is a primary contact', function () {
    $part = AddCrmPart::make($this->brokerGroup)
        ->add(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['partId']);

    expect($part->fresh())
        ->not->toBeNull();
});

it('fails if the part is not a connected organisation, related entity, or professional contact.', function () {
    $part = AddCrmPart::make($this->brokerGroup)
        ->add(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->to(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->as(Kinds\Part::partner())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['partId']);

    expect($part->fresh())
        ->not->toBeNull();
});

it('does nothing if the key individual is not attached to the part', function () {
    $organisation = Organisation::factory()
        ->wineBrothers($this->brokerGroup)
        ->create();

    $professionalContact = Organisation::firstWhere('legal_name', 'Ultimo Law Pty Ltd');

    $part = $organisation
        ->refresh()
        ->childParts
        ->filter->hasKind(Kinds\Part::solicitor())
        ->filter(fn ($part) => $part->child_partable_id === $professionalContact->id)
        ->first();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $part->id,
                'keyIndividualId' => Individual::firstWhere('first_name', 'Tony')->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())
        ->not->toBeNull()
        ->metadata->childKeyIndividuals->toHaveCount(1);
});

it('can delete each relationship type from a part obtained from the GET endpoint', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->wineBrothers($user->defaultGroup)
        ->create();

    $response = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $organisation->id,
            ]),
        )
        ->assertOk();

    // Delete a connected organisation.
    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $response->json('connectedOrganisations.0.edgeId'),
            ],
        )
        ->assertNoContent();

    // Delete a related entity.
    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $response->json('relatedEntities.0.edgeId'),
            ],
        )
        ->assertNoContent();

    // Delete a professional contact.
    actingAs($user)
        ->postJson(
            uri: route('api.v2.organisations.relationships.remove-relationship', [
                'organisation' => $organisation->id,
            ]),
            data: [
                'partId' => $response->json('professionalContacts.0.edgeId'),
            ],
        )
        ->assertNoContent();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.relationships', [
                'organisation' => $organisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->connectedOrganisations->toHaveCount(2)
            ->relatedEntities->toHaveCount(2)
            ->professionalContacts->toHaveCount(1)
        );
});
