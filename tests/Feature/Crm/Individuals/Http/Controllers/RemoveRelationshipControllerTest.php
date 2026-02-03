<?php

declare(strict_types=1);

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

it('returns no content response', function () {
    $part = AddCrmPart::make($this->brokerGroup)
        ->add(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->to($this->individual)
        ->as(Kinds\Part::accountant())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertNoContent();
});

it('removes a related entity individual', function () {
    $relatedIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($relatedIndividual)
        ->as(Kinds\Part::accountant())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'partId' => $part->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())->toBeNull();
});

it('removes a related entity organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($organisation)
        ->as(Kinds\Part::accountant())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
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
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($organisation)
        ->to($this->individual)
        ->as(Kinds\Part::solicitor())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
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
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($organisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($organisation)
        ->to($this->individual)
        ->as(Kinds\Part::solicitor())
        ->withChildKeyIndividuals($keyIndividual)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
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
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($organisation)
        ->as(Kinds\Part::guarantor())
        ->save();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($this->individual)
        ->to($organisation)
        ->as(Kinds\Part::guarantor())
        ->withParentKeyIndividuals($keyIndividual)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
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

it('fails if the part is not a direct relationship with the individual', function () {
    $part = AddCrmPart::make($this->brokerGroup)
        ->add(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->to(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->as(Kinds\Part::partner())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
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
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $otherIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    AddCrmPart::make($this->brokerGroup)
        ->add($keyIndividual)
        ->to($organisation)
        ->as(Kinds\Part::solicitor())
        ->save();

    $part = AddCrmPart::make($this->brokerGroup)
        ->add($organisation)
        ->to($this->individual)
        ->as(Kinds\Part::solicitor())
        ->withChildKeyIndividuals($keyIndividual)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
            ]),
            data: [
                'partId' => $part->id,
                'keyIndividualId' => $otherIndividual->id,
            ],
        )
        ->assertNoContent();

    expect($part->fresh())
        ->not->toBeNull()
        ->metadata->childKeyIndividuals->toHaveCount(1);
});

it('fails if the part is a primary contact', function () {
    $part = AddCrmPart::make($this->brokerGroup)
        ->add(Organisation::factory()->ownedByBrokerGroup($this->brokerGroup)->create())
        ->to($this->individual)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.individuals.relationships.remove-relationship', [
                'individual' => $this->individual->id,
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
