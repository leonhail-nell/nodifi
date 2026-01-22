<?php

declare(strict_types=1);

use App\ExternalApi\Crm\Exceptions\CrmException;
use App\ExternalApi\Crm\Fetchers\NodifiCRMFetcher;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\Models\Application\Group;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ExternalApi', 'ExternalApi-Crm', 'Salesforce');

describe(NodifiCRMFetcher::class, function () {
    describe('Fetch individual', function () {
        it('fetches an individual from Salesforce', function () {
            $group = Group::factory()->create();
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
                        'FirstName' => 'Jane',
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            $resource = app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');

            expect($resource)
                ->toBeInstanceOf(IndividualResource::class)
                ->and($resource->resource->id)->toBe('SF123456789')
                ->and($resource->resource->first_name)->toBe('Jane')
                ->and($resource->resource->last_name)->toBe('Doe');
        });

        it('throws CrmException when individual not found in Salesforce', function () {
            $user = User::factory()->active()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ]),
            ]);

            app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF999999999');
        })->throws(CrmException::class, 'Individual [SF999999999] not found.');

        it('throws AuthorizationException when user cannot view individual', function () {
            $userGroup = Group::factory()->create();
            $otherUser = User::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => $otherGroup->id],
                        'FirstName' => 'Jane',
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');
        })->throws(AuthorizationException::class, 'You are not authorised to view individual [SF123456789].');

        it('throws AuthorizationException when individual has no owner', function () {
            $user = User::factory()->active()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
                ExecuteQuery::class => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [[
                        'Id' => 'SF123456789',
                        'Owner' => ['NodifiUserId__c' => null, 'BrokerGroupId__c' => null],
                        'FirstName' => 'Jane',
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');
        })->throws(AuthorizationException::class, 'Individual [SF123456789] has no assigned owner.');

        it('allows access when user is the contact owner', function () {
            $group = Group::factory()->create();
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
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            $resource = app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(IndividualResource::class);
        });

        it('allows access when user default group matches contact broker group', function () {
            $group = Group::factory()->create();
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
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            $resource = app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(IndividualResource::class);
        });

        it('allows admin users to view any individual', function () {
            $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
            $group = Group::factory()->create();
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
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            $resource = app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(IndividualResource::class);
        });

        it('allows tenant app manager users to view any individual', function () {
            $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
            $group = Group::factory()->create();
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
                        'LastName' => 'Doe',
                        'Email' => 'jane.doe@example.com',
                        'MobilePhone' => '0412345678',
                        'Phone' => null,
                        'Birthdate' => null,
                        'Title' => null,
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => ['records' => []],
                    ]],
                ]),
            ]);

            $resource = app(NodifiCRMFetcher::class)->fetchIndividual($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(IndividualResource::class);
        });
    });

    describe('Fetch organisation', function () {
        it('fetches an organisation from Salesforce', function () {
            $group = Group::factory()->create();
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

            $resource = app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');

            expect($resource)
                ->toBeInstanceOf(OrganisationResource::class)
                ->and($resource->resource->id)->toBe('SF123456789')
                ->and($resource->resource->legal_name)->toBe('Example Pty Ltd');
        });

        it('throws CrmException when organisation not found in Salesforce', function () {
            $user = User::factory()->active()->create();

            Saloon::fake([
                LoginApiUser::class => new SalesforceFixture('salesforce/account/auth_not_found'),
                GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record_not_found'),
            ]);

            app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF999999999');
        })->throws(CrmException::class, 'Organisation [SF999999999] not found.');

        it('throws AuthorizationException when user cannot view organisation', function () {
            $userGroup = Group::factory()->create();
            $otherUser = User::factory()->create();
            $otherGroup = Group::factory()->create();

            $user = User::factory()->active()->for($userGroup, 'defaultGroup')->hasAttached($userGroup)->create();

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

            app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');
        })->throws(AuthorizationException::class, 'You are not authorised to view organisation [SF123456789].');

        it('throws AuthorizationException when organisation has no owner', function () {
            $user = User::factory()->active()->create();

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

            app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');
        })->throws(AuthorizationException::class, 'Organisation [SF123456789] has no assigned owner.');

        it('allows access when user is the account owner', function () {
            $group = Group::factory()->create();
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

            $resource = app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(OrganisationResource::class);
        });

        it('allows access when user default group matches account broker group', function () {
            $group = Group::factory()->create();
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

            $resource = app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(OrganisationResource::class);
        });

        it('allows admin users to view any organisation', function () {
            $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
            $group = Group::factory()->create();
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

            $resource = app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(OrganisationResource::class);
        });

        it('allows tenant app manager users to view any organisation', function () {
            $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
            $group = Group::factory()->create();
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

            $resource = app(NodifiCRMFetcher::class)->fetchOrganisation($user, 'SF123456789');

            expect($resource)->toBeInstanceOf(OrganisationResource::class);
        });
    });
});
