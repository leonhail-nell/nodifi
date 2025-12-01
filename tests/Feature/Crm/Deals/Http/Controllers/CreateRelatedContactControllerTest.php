<?php

declare(strict_types=1);

use App\Crm\Deals\Enum\DealRole;
use App\Crm\Deals\Enum\RelatedContactType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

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

it('must be passed either an individual or organisation', function () {
    $application = Application::factory()->create();

    postJson(
        uri: route('api.v2.deals.related-contacts.store', [
            'application' => $application->guid,
        ]),
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'individualId',
            'organisationId',
            'dealRoles',
        ]);
});

it('must be passed an individual the broker owns', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    postJson(
        uri: route('api.v2.deals.related-contacts.store', [
            'application' => $application->guid,
        ]),
        data: [
            'individualId' => $individual->id,
            'dealRoles' => [],
        ]
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the individual or business to create the related contact.');
});

it('must be passed an organisations the broker owns', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    postJson(
        uri: route('api.v2.deals.related-contacts.store', [
            'application' => $application->guid,
        ]),
        data: [
            'organisationId' => $organisation->id,
            'dealRoles' => [],
        ]
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the individual or business to create the related contact.');
});

it('cannot create a related contact if the broker cannot view the application', function () {
    $application = Application::factory()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    postJson(
        uri: route('api.v2.deals.related-contacts.store', [
            'application' => $application->guid,
        ]),
        data: [
            'individualId' => $individual->id,
            'dealRoles' => [],
        ]
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the application to create the related contact.');
});

it('creates a related contact between an application and an individual', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'Thomas',
            'middle_name' => 'James',
            'preferred_name' => null,
            'last_name' => 'Miller',
            'phone' => AustralianPhoneNumber::make('0400 123 456'),
            'email' => 'thomas.miller@individual.test',
        ]);

    postJson(
        uri: route('api.v2.deals.related-contacts.store', [
            'application' => $application->guid,
        ]),
        data: [
            'individualId' => $individual->id,
            'dealRoles' => [
                DealRole::Solicitor,
                DealRole::Accountant,
            ],
        ]
    )
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('id')
            ->where('relatedContactId', $individual->id)
            ->where('relatedContactType', RelatedContactType::Individual->value)
            ->has('relatedContact', fn (AssertableJson $json) => $json
                ->where('id', $individual->id)
                ->where('name', 'Thomas James Miller')
                ->where('phone', '0400 123 456')
                ->where('email', 'thomas.miller@individual.test')
                ->where('roles', [])
                ->where('relatedOrganisations', [])
            )
            ->where('dealRoles', [
                DealRole::Solicitor->value,
                DealRole::Accountant->value,
            ])
        );
});

it('creates a related contact between an application and an organisation', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->company()
        ->create([
            'legal_name' => 'Company Org',
            'abn' => '11111111111',
            'acn' => '111111111',
        ]);

    postJson(
        uri: route('api.v2.deals.related-contacts.store', [
            'application' => $application->guid,
        ]),
        data: [
            'organisationId' => $organisation->id,
            'dealRoles' => [
                DealRole::Solicitor,
                DealRole::Accountant,
            ],
        ]
    )
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('id')
            ->where('relatedContactId', $organisation->id)
            ->where('relatedContactType', RelatedContactType::Organisation->value)
            ->has('relatedContact', fn (AssertableJson $json) => $json
                ->where('id', $organisation->id)
                ->where('name', 'Company Org')
                ->where('type', Kinds\Business::company()->value)
                ->where('abn', '11111111111')
                ->where('acn', '111111111')
                ->where('roles', [])
                ->where('relatedOrganisations', [])
            )
            ->where('dealRoles', [
                DealRole::Solicitor->value,
                DealRole::Accountant->value,
            ])
        );
});
