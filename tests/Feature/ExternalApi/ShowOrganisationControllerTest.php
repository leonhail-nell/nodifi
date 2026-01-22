<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\RequestHeader;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers\ShowOrganisationController;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Crm', 'Salesforce');

describe(ShowOrganisationController::class, function () {
    // === Broad Authentication & Authorization Tests ===

    it('requires authentication', function () {
        $organisation = Organisation::factory()->ownedByBrokerGroup()->create();

        getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]))
            ->assertUnauthorized();
    });

    it('requires authorisation scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        $organisation = Organisation::factory()->ownedByBrokerGroup()->create();

        getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]))
            ->assertForbidden();
    });

    it('requires organisations read scope', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: ['testing']);

        $organisation = Organisation::factory()->ownedByBrokerGroup()->create();

        getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]))
            ->assertForbidden();
    });

    it('prevents access for client-unlinked groups', function () {
        $client = test()->createClient();

        Passport::actingAsClient($client, [ExternalApiScopes::OrganisationsRead->value]);

        $linkedGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
        $unlinkedGroup = Group::factory()->create(['crm' => Crm::NewCRM]);

        $user = User::factory()->active()
            ->for($linkedGroup, 'defaultGroup')
            ->hasAttached($linkedGroup)
            ->create();

        $organisation = Organisation::factory()
            ->for($unlinkedGroup, 'owningBrokerGroup')
            ->create();

        getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]), [
            RequestHeader::NodifiGroupId->value => $unlinkedGroup->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertForbidden()
            ->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));
    });

    it('prevents access for unsupported CRM types', function (?Crm $crm) {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            ExternalApiScopes::OrganisationsRead->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create(['crm' => $crm]);
        $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

        // Use dummy ID for unsupported CRMs
        $organisationId = '999';

        getJson(route('external-api:organisations.show', ['organisation' => $organisationId]), [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'group' => "Organisation retrieval is not available on this endpoint for your group's CRM.",
            ]);
    })->with([
        'MyCRM' => [Crm::MyCRM],
        'PSP' => [Crm::PSP],
        'No CRM' => [null],
    ]);

    // === NewCRM Tests ===

    describe(Crm::NewCRM->value, function () {
        it('shows organisation for authorised client', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();
            $organisation = Organisation::factory()->for($group, 'owningBrokerGroup')->create([
                'kind_id' => Kinds\Business::company(),
                'legal_name' => 'Example Pty Ltd',
                'abn' => '12345678901',
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', $organisation->id)
                        ->where('legalName', 'Example Pty Ltd')
                        ->where('abn', '12345678901')
                        ->etc()
                    )
                );
        });

        it('returns 404 when organisation does not exist', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            getJson(route('external-api:organisations.show', ['organisation' => '99999']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertNotFound();
        });

        it('returns 403 when user cannot view organisation from different broker group', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $userGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $otherGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);

            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();
            $organisation = Organisation::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]), [
                RequestHeader::NodifiGroupId->value => $userGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertForbidden();
        });

        it('allows admin users to view any organisation', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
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
            $organisation = Organisation::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', $organisation->id)->etc())
                );
        });

        it('allows tenant app manager users to view any organisation', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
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
            $organisation = Organisation::factory()->for($otherGroup, 'owningBrokerGroup')->create();

            getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', $organisation->id)->etc())
                );
        });

        it('maps organisation fields correctly in response', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NewCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();
            $organisation = Organisation::factory()->for($group, 'owningBrokerGroup')->create([
                'kind_id' => Kinds\Business::company(),
                'legal_name' => 'Example Pty Ltd',
                'business_name' => 'Example Business',
                'abn' => '12345678901',
                'acn' => '123456789',
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => $organisation->id]), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', $organisation->id)
                        ->where('legalName', 'Example Pty Ltd')
                        ->where('businessName', 'Example Business')
                        ->where('abn', '12345678901')
                        ->where('acn', '123456789')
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
        it('shows organisation for authorised client', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $user->id, 'BrokerGroupId__c' => $group->id],
                    'OwnerBrokerGroup__c' => $group->name,
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => 'Example Business',
                    'ABN__c' => '12345678901',
                    'ACN__c' => null,
                    'Phone' => '0298765432',
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', 'SF123456789')
                        ->where('legalName', 'Example Pty Ltd')
                        ->where('businessName', 'Example Business')
                        ->etc()
                    )
                );
        });

        it('returns 404 when organisation does not exist in Salesforce', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/auth_not_found'),
                GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record_not_found'),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF999999999']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertNotFound();
        });

        it('maps Salesforce account fields correctly in response', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $user->id, 'BrokerGroupId__c' => $group->id],
                    'OwnerBrokerGroup__c' => $group->name,
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => 'Example Business',
                    'ABN__c' => '12345678901',
                    'ACN__c' => '123456789',
                    'Phone' => '0298765432',
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('id', 'SF123456789')
                        ->where('legalName', 'Example Pty Ltd')
                        ->where('businessName', 'Example Business')
                        ->where('abn', '12345678901')
                        ->where('acn', '123456789')
                        ->has('brokerGroup', fn (AssertableJson $json) => $json
                            ->where('id', (string) $group->id)
                            ->where('name', $group->name)
                        )
                        ->where('createdAt', null)
                        ->where('updatedAt', null)
                        ->etc()
                    )
                );
        });

        it('returns 403 when user cannot view account from different owner and group', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $userGroup = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();

            $otherUser = User::factory()->create();
            $otherGroup = Group::factory()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => null,
                    'ABN__c' => null,
                    'ACN__c' => null,
                    'Phone' => null,
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $userGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertForbidden();
        });

        it('allows access when user is the account owner', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $user->id, 'BrokerGroupId__c' => null],
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => null,
                    'ABN__c' => null,
                    'ACN__c' => null,
                    'Phone' => null,
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('allows access when user default group matches account broker group', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => null, 'BrokerGroupId__c' => $group->id],
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => null,
                    'ABN__c' => null,
                    'ACN__c' => null,
                    'Phone' => null,
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('allows admin users to view any Salesforce account', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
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
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => null,
                    'ABN__c' => null,
                    'ACN__c' => null,
                    'Phone' => null,
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('allows tenant app manager users to view any Salesforce account', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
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
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => null,
                    'ABN__c' => null,
                    'ACN__c' => null,
                    'Phone' => null,
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertOk()
                ->assertJson(fn (AssertableJson $json) => $json
                    ->has('data', fn (AssertableJson $json) => $json->where('id', 'SF123456789')->etc())
                );
        });

        it('returns 403 when account has no owner configured', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => null, 'BrokerGroupId__c' => null],
                    'EntityType__c' => 'Company',
                    'AccountName__c' => 'Example Pty Ltd',
                    'BusinessName__c' => null,
                    'ABN__c' => null,
                    'ACN__c' => null,
                    'Phone' => null,
                    'Email__c' => null,
                    'MyCRM_ID__c' => null,
                ]),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertForbidden();
        });

        it('handles Salesforce API errors gracefully', function () {
            Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
                ExternalApiScopes::OrganisationsRead->value,
            ]);

            $group = Group::factory()->hasAttached($client)->create(['crm' => Crm::NodifiCRM]);
            $user = User::factory()->active()->for($group, 'defaultGroup')->hasAttached($group)->create();

            // Simulate Salesforce API error by returning a 404 response
            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
                GetRecord::class => MockResponse::make([], 404),
            ]);

            getJson(route('external-api:organisations.show', ['organisation' => 'SF123456789']), [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
                ->assertNotFound();
        });
    });
});
