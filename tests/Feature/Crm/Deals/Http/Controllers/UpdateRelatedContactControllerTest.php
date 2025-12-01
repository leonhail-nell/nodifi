<?php

declare(strict_types=1);

use App\Crm\Deals\Enum\DealRole;
use App\Crm\Deals\Enum\RelatedContactType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

it('fails to update the related contact when the related individual is not owned by the brokers group', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
        'roles' => collect([DealRole::Accountant]),
    ]);

    patchJson(
        uri: route('api.v2.deals.related-contacts.update', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ]),
        data: [
            'dealRoles' => [DealRole::Solicitor],
        ]
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the individual or business to update the related contact.');
});

it('fails to update the related contact when the related organisation is not owned by the brokers group', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'organisation_id' => $organisation->id,
        'roles' => collect([DealRole::Accountant]),
    ]);

    patchJson(
        uri: route('api.v2.deals.related-contacts.update', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ]),
        data: [
            'dealRoles' => [DealRole::Solicitor],
        ]
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the individual or business to update the related contact.');
});

it('fails to update the related contact when the related application is not owned by the brokers group', function () {
    $application = Application::factory()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
        'roles' => collect([DealRole::Accountant]),
    ]);

    patchJson(
        uri: route('api.v2.deals.related-contacts.update', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ]),
        data: [
            'dealRoles' => [DealRole::Solicitor],
        ]
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the application to update the related contact.');
});

it('updates a related contacts deal roles', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => null,
            'last_name' => 'Smith',
            'email' => 'john.smith@individual.test',
            'phone' => AustralianPhoneNumber::make('0400 789 101'),
        ]);

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
        'roles' => collect([DealRole::Accountant]),
    ]);

    patchJson(
        uri: route('api.v2.deals.related-contacts.update', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ]),
        data: [
            'dealRoles' => [DealRole::Solicitor],
        ]
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('id', $relatedContact->id)
            ->where('relatedContactId', $individual->id)
            ->where('relatedContactType', RelatedContactType::Individual->value)
            ->has('relatedContact', fn (AssertableJson $json) => $json
                ->where('id', $individual->id)
                ->where('name', 'John King Smith')
                ->where('phone', '0400 789 101')
                ->where('email', 'john.smith@individual.test')
                ->where('roles', [])
                ->where('relatedOrganisations', [])
            )
            ->where('dealRoles', [DealRole::Solicitor->value])
        );
});

it('can remove all deal roles from a related contact', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => null,
            'last_name' => 'Smith',
            'email' => 'john.smith@individual.test',
            'phone' => AustralianPhoneNumber::make('0400 789 101'),
        ]);

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
        'roles' => collect([DealRole::Accountant]),
    ]);

    patchJson(
        uri: route('api.v2.deals.related-contacts.update', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ]),
        data: [
            'dealRoles' => [],
        ]
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('id', $relatedContact->id)
            ->where('relatedContactId', $individual->id)
            ->where('relatedContactType', RelatedContactType::Individual->value)
            ->where('dealRoles', [])
            ->etc()
        );
});
