<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Kinds;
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

    Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->company()
        ->create([
            'legal_name' => 'Company Org',
            'abn' => '11111111111',
            'acn' => '111111111',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->trust()
        ->create([
            'legal_name' => 'Trust Org',
            'abn' => '22222222222',
            'acn' => '222222222',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->partnership()
        ->create([
            'legal_name' => 'Partnership Org',
            'abn' => '33333333333',
            'acn' => '333333333',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->company()
        ->archived()
        ->create([
            'legal_name' => 'Archived Org',
            'abn' => '44444444444',
            'acn' => '444444444',
        ]);

    actingAs($this->broker);
});

it('gets a list of organisations', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.organisations', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Company Org')
                ->where('type', Kinds\Business::company()->value)
                ->where('abn', '11111111111')
                ->where('acn', '111111111')
                ->where('roles', [])
                ->where('relatedOrganisations', [])
            )
            ->has('data.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Partnership Org')
                ->where('type', Kinds\Business::partnership()->value)
                ->where('abn', '33333333333')
                ->where('acn', '333333333')
                ->where('roles', [])
                ->where('relatedOrganisations', [])
            )
            ->has('data.2', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Trust Org')
                ->where('type', Kinds\Business::trust()->value)
                ->where('abn', '22222222222')
                ->where('acn', '222222222')
                ->where('roles', [])
                ->where('relatedOrganisations', [])
            )
            ->etc()
        );
});

it('does not list archived organisations', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.organisations', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Company Org')
            ->where('data.1.name', 'Partnership Org')
            ->where('data.2.name', 'Trust Org')
            ->etc()
        );
});

it('can search by name', function () {
    getJson(
        uri: route('api.v2.deals.related-contacts.search.organisations', [
            'application' => $this->application->guid,
            'search' => 'Trust',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Trust Org')
            ->etc()
        );
});

it('does not show a result for organisations that have already been added as a related contact', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->company()
        ->create([
            'legal_name' => 'Related Contact',
            'abn' => '55555555555',
            'acn' => '555555555',
        ]);

    RelatedContact::create([
        'application_id' => $this->application->id,
        'organisation_id' => $organisation->id,
    ]);

    getJson(
        uri: route('api.v2.deals.related-contacts.search.organisations', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Company Org')
            ->where('data.1.name', 'Partnership Org')
            ->where('data.2.name', 'Trust Org')
            ->etc()
        );
});
