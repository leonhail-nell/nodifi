<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->application = Application::factory()
        ->owned($this->broker)
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Thomas',
            'middle_name' => 'James',
            'preferred_name' => null,
            'last_name' => 'Miller',
            'phone' => AustralianPhoneNumber::make('0400 123 456'),
            'email' => 'thomas.miller@individual.test',
            'introducer_primary_email' => 'thomas.miller@introducer.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => null,
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0400 789 101'),
            'email' => 'john.smith@individual.test',
            'introducer_secondary_email' => 'john.smith@introducer.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Geraldine',
            'middle_name' => 'Tracy',
            'preferred_name' => null,
            'last_name' => 'Willow',
            'phone' => AustralianPhoneNumber::make('0400 112 131'),
            'email' => 'geraldine.willow@individual.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create([
            'first_name' => 'Alice',
            'middle_name' => 'Denise',
            'preferred_name' => null,
            'last_name' => 'Harper',
            'phone' => AustralianPhoneNumber::make('0400 415 161'),
            'email' => 'alice.harper@individual.test',
        ]);

    actingAs($this->broker);
});

it('gets a list of individuals', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Geraldine Tracy Willow')
                ->where('phone', '0400112131')
                ->where('email', 'geraldine.willow@individual.test')
                ->where('keyContactOf', [])
            )
            ->has('data.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'John King Smith')
                ->where('phone', '0400789101')
                ->where('email', 'john.smith@individual.test')
                ->where('keyContactOf', [])
            )
            ->has('data.2', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Thomas James Miller')
                ->where('phone', '0400123456')
                ->where('email', 'thomas.miller@individual.test')
                ->where('keyContactOf', [])
            )
            ->etc()
        );
});

it('does not list archived individuals', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Thomas James Miller')
            ->etc()
        );
});

it('can search by first name', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
            'search' => 'Thomas',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Thomas James Miller')
            ->etc()
        );
});

it('can search by last name', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
            'search' => 'Willow',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->etc()
        );
});

it('can search by phone number', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
            'search' => '456',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Thomas James Miller')
            ->etc()
        );
});

it('can search by individual email address', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
            'search' => 'john.smith',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'John King Smith')
            ->etc()
        );
});

it('can search by introducer email addresses', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
            'search' => '@introducer.test',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'John King Smith')
            ->where('data.1.name', 'Thomas James Miller')
            ->etc()
        );
});

it('does not show a result for individuals that have already been added as a related contact', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create([
            'first_name' => 'Related',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Contact',
            'phone' => AustralianPhoneNumber::make('0400 789 202'),
            'email' => 'related.contact@individual.test',
        ]);

    RelatedContact::create([
        'application_id' => $this->application->id,
        'individual_id' => $individual->id,
    ]);

    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Thomas James Miller')
            ->etc()
        );
});

it('includes the organisations that an individual is a key contact of', function () {
    $brokerGroup = $this->broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'KeyContact',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Person',
            'phone' => AustralianPhoneNumber::make('0400 999 888'),
            'email' => 'keycontact.person@individual.test',
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->company()
        ->create([
            'legal_name' => 'Acme Corp Pty Ltd',
            'abn' => '99999999999',
            'acn' => '999999999',
        ]);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    getJson(
        uri: route('api.v2.deals.related-contacts.search.individuals', [
            'application' => $this->application->guid,
            'search' => 'KeyContact',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->has('data.0', fn (AssertableJson $json) => $json
                ->where('name', 'KeyContact Person')
                ->has('keyContactOf', 1)
                ->has('keyContactOf.0', fn (AssertableJson $json) => $json
                    ->where('id', $organisation->id)
                    ->where('name', 'Acme Corp Pty Ltd')
                    ->has('type')
                    ->where('abn', '99999999999')
                    ->where('acn', '999999999')
                )
                ->etc()
            )
            ->etc()
        );
});
