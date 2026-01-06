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

it('can make a key contact primary', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyContactPart = AddCrmPart::make($this->brokerGroup)
        ->add($individual)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ]
        )
        ->assertNoContent();

    expect($keyContactPart->fresh())
        ->priority->toBe(1);
});

it('removes priority from other key contacts when making one primary', function () {
    $primaryIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $otherIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $primaryKeyContactPart = AddCrmPart::make($this->brokerGroup)
        ->add($primaryIndividual)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    $otherKeyContactPart = AddCrmPart::make($this->brokerGroup)
        ->add($otherIndividual)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $primaryIndividual->id,
            ]
        )
        ->assertNoContent();

    expect($primaryKeyContactPart->fresh())
        ->priority->toBe(1);

    expect($otherKeyContactPart->fresh())
        ->priority->toBeNull();
});

it('does nothing if the individual is not a key contact', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ]
        )
        ->assertNoContent();

    expect(Part::where('child_partable_id', $individual->id)->count())->toBe(0);
});

it('validates that individualId is required', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: []
        )
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('validates that individualId must be a valid individual', function () {
    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => 'invalid-id',
            ]
        )
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('validates that individual must be in the same group as the organisation', function () {
    $otherGroup = Group::factory()->newcrm()->create();
    $otherIndividual = Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $otherIndividual->id,
            ]
        )
        ->assertJsonValidationErrors([
            'individualId',
        ]);
});

it('only affects key contacts for the specific organisation', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyContactPart = AddCrmPart::make($this->brokerGroup)
        ->add($individual)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    $otherOrganisationKeyContactPart = AddCrmPart::make($this->brokerGroup)
        ->add($individual)
        ->to($otherOrganisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ]
        )
        ->assertNoContent();

    expect($keyContactPart->fresh())
        ->priority->toBe(1);

    expect($otherOrganisationKeyContactPart->fresh())
        ->priority->toBeNull();
});

it('only affects key contact parts and not other part types', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyContactPart = AddCrmPart::make($this->brokerGroup)
        ->add($individual)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    $directorPart = AddCrmPart::make($this->brokerGroup)
        ->add($individual)
        ->to($this->organisation)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $individual->id,
            ]
        )
        ->assertNoContent();

    expect($keyContactPart->fresh())
        ->priority->toBe(1);

    expect($directorPart->fresh())
        ->priority->toBeNull();
});

it('works with multiple key contacts from different individuals', function () {
    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $keyContactPart1 = AddCrmPart::make($this->brokerGroup)
        ->add($individual1)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    $keyContactPart2 = AddCrmPart::make($this->brokerGroup)
        ->add($individual2)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    $keyContactPart3 = AddCrmPart::make($this->brokerGroup)
        ->add($individual3)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($this->broker)
        ->postJson(
            uri: route('api.v2.organisations.home.make-key-contact-primary', [
                'organisation' => $this->organisation->id,
            ]),
            data: [
                'individualId' => $individual2->id,
            ]
        )
        ->assertNoContent();

    expect($keyContactPart1->fresh())
        ->priority->toBeNull();

    expect($keyContactPart2->fresh())
        ->priority->toBe(1);

    expect($keyContactPart3->fresh())
        ->priority->toBeNull();
});
