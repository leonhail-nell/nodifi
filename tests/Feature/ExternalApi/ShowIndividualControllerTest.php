<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers\ShowIndividualController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Crm', 'Salesforce');

describe(ShowIndividualController::class, function () {
    // === Broad Authentication & Authorization Tests ===

    it('requires authentication', function () {
        $individual = Individual::factory()->ownedByBrokerGroup()->create();

        getJson(route('external-api:individuals.show', ['individual' => $individual->id]))
            ->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        $individual = Individual::factory()->ownedByBrokerGroup()->create();

        getJson(route('external-api:individuals.show', ['individual' => $individual->id]))
            ->assertForbidden();
    });

    it('requires individuals read scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: ['testing']);

        $individual = Individual::factory()->ownedByBrokerGroup()->create();

        getJson(route('external-api:individuals.show', ['individual' => $individual->id]))
            ->assertForbidden();
    });

    it('prevents access for client-unlinked groups', function () {
        $client = test()->createClient();

        Passport::actingAsClient($client, [ExternalApiScopes::IndividualsRead->value]);

        $linkedGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
        $unlinkedGroup = Group::factory()->create(['crm' => Crm::NewCRM]);

        $user = User::factory()->active()
            ->for($linkedGroup, 'defaultGroup')
            ->hasAttached($linkedGroup)
            ->create();

        $individual = Individual::factory()
            ->for($unlinkedGroup, 'owningBrokerGroup')
            ->create();

        getJson(route('external-api:individuals.show', ['individual' => $individual->id]), [
            RequestHeader::NodifiGroupId->value => $unlinkedGroup->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertForbidden()
            ->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));
    });

    it('prevents access for unsupported CRM types', function (?Crm $crm) {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::IndividualsRead->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create(['crm' => $crm]);
        $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

        // Use dummy ID for unsupported CRMs
        $individualId = '999';

        getJson(route('external-api:individuals.show', ['individual' => $individualId]), [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'group' => "Individual retrieval is not available on this endpoint for your group's CRM.",
            ]);
    })->with([
        'MyCRM' => [Crm::MyCRM],
        'PSP' => [Crm::PSP],
        'No CRM' => [null],
    ]);

    // === NewCRM Tests ===

    describe(Crm::NewCRM->value, function () {
        it('shows individual for authorised client', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();
            $individual = Individual::factory()->for($group, 'owningBrokerGroup')->create([
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'email' => 'jane.doe@example.com',
            ]);

            getJson(route('external-api:individuals.show', ['individual' => $individual->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', $individual->id)
                        ->where('firstName', 'Jane')
                        ->where('lastName', 'Doe')
                        ->where('email', 'jane.doe@example.com')
                        ->etc()
                    )
                );
        });

        it('returns 404 when individual does not exist', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            getJson(route('external-api:individuals.show', ['individual' => '99999']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertNotFound();
        });

        it('returns 403 when user cannot view individual from different broker group', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $userGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $otherGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);

            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();
            $individual = Individual::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            getJson(route('external-api:individuals.show', ['individual' => $individual->id]), [
                RequestHeader::NodifiGroupId->value => $userGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertForbidden();
        });

        it('allows admin users to view any individual', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()
                ->active()
                ->for($group, 'defaultGroup')
                ->hasAttached($group)
                ->hasAttached($adminRole)
                ->create();

            $otherGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $individual = Individual::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            getJson(route('external-api:individuals.show', ['individual' => $individual->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', $individual->id)->etc())
                );
        });

        it('allows tenant app manager users to view any individual', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()
                ->active()
                ->for($group, 'defaultGroup')
                ->hasAttached($group)
                ->hasAttached($managerRole)
                ->create();

            $otherGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $individual = Individual::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            getJson(route('external-api:individuals.show', ['individual' => $individual->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', $individual->id)->etc())
                );
        });

        it('maps individual fields correctly in response', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();
            $individual = Individual::factory()->for($group, 'owningBrokerGroup')->create([
                'first_name' => 'John',
                'middle_name' => 'William',
                'preferred_name' => 'Johnny',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => AustralianPhoneNumber::make('0412345678'),
                'is_sole_trader' => true,
            ]);

            getJson(route('external-api:individuals.show', ['individual' => $individual->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', $individual->id)
                        ->where('firstName', 'John')
                        ->where('middleName', 'William')
                        ->where('preferredName', 'Johnny')
                        ->where('lastName', 'Doe')
                        ->where('email', 'john.doe@example.com')
                        ->where('phone', '0412345678')
                        ->where('isSoleTrader', true)
                        ->has('brokerGroup', fn (AssertableJson $json) => $json
                            ->where('id', $group->id)
                            ->where('name', $group->name)
                        )
                        ->etc()
                    )
                );
        });
    });

    // === NodifiCRM Tests ===

    describe(Crm::NodifiCRM->value, function () {
        it('shows individual for authorised client', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $user->id, 'BrokerGroupId__c' => $group->id],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', 'SF123456789')
                        ->where('firstName', 'Jane')
                        ->where('lastName', 'Smith')
                        ->where('email', 'jane.smith@example.com')
                        ->etc()
                    )
                );
        });

        it('returns 404 when individual does not exist in Salesforce', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF999999999']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertNotFound();
        });

        it('maps Salesforce contact fields correctly in response', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $user->id, 'BrokerGroupId__c' => $group->id],
                        'OwnerBrokerGroup__c' => $group->name,
                        'FirstName' => 'John',
                        'MiddleName' => 'William',
                        'LastName' => 'Doe',
                        'Email' => 'john.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => '0298765432',
                        'Birthdate' => '1990-01-15',
                        'Title' => 'Manager',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', 'SF123456789')
                        ->where('firstName', 'John')
                        ->where('middleName', 'William')
                        ->where('lastName', 'Doe')
                        ->where('displayName', 'John William Doe')
                        ->where('email', 'john.doe@example.com')
                        ->where('phone', '0412345678')
                        ->has('brokerGroup', fn (AssertableJson $json) => $json
                            ->where('id', (string) $group->id)
                            ->where('name', $group->name)
                        )
                        ->where('isSoleTrader', false)
                        ->where('createdAt', null)
                        ->where('updatedAt', null)
                        ->etc()
                    )
                );
        });

        it('returns 403 when user cannot view contact from different owner and group', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $userGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();

            $otherUser = User::factory()->create();
            $otherGroup = Group::factory()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $userGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertForbidden();
        });

        it('allows access when user is the contact owner', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $user->id, 'BrokerGroupId__c' => null],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('allows access when user default group matches contact broker group', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => null, 'BrokerGroupId__c' => $group->id],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('allows admin users to view any Salesforce contact', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()
                ->active()
                ->for($group, 'defaultGroup')
                ->hasAttached($group)
                ->hasAttached($adminRole)
                ->create();

            $otherUser = User::factory()->create();
            $otherGroup = Group::factory()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('allows tenant app manager users to view any Salesforce contact', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()
                ->active()
                ->for($group, 'defaultGroup')
                ->hasAttached($group)
                ->hasAttached($managerRole)
                ->create();

            $otherUser = User::factory()->create();
            $otherGroup = Group::factory()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('returns 403 when contact has no owner configured', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => null, 'BrokerGroupId__c' => null],
                        'FirstName' => 'Jane',
                        'MiddleName' => 'Marie',
                        'LastName' => 'Smith',
                        'Email' => 'jane.smith@example.com',
                        'MobilePhone' => '0498765432',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertForbidden();
        });

        it('handles Salesforce API errors gracefully', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::IndividualsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            // Simulate Salesforce API error by returning multiple records (unexpected)
            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'Id' => 'SF123456789',
                            'FirstName' => 'Jane',
                            'LastName' => 'Smith',
                        ],
                        [
                            'Id' => 'SF987654321',
                            'FirstName' => 'John',
                            'LastName' => 'Doe',
                        ],
                    ],
                ]),
            ]);

            getJson(route('external-api:individuals.show', ['individual' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertNotFound();
        });
    });
});
