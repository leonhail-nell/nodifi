<?php

declare(strict_types=1);

use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Individuals\Exceptions\IndividualException;
use App\ExternalApi\Individuals\Fetchers\NewCRMIndividualFetcher;
use App\ExternalApi\Individuals\Fetchers\NodifiCRMIndividualFetcher;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Auth\Access\AuthorizationException;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(NewCRMIndividualFetcher::class, function () {
    it('fetches an individual by id when user is authorized', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();
        $individual = Individual::factory()
            ->for($group, 'owningBrokerGroup')
            ->create();

        expect(
            app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id),
        )->toBeInstanceOf(IndividualResource::class);
    });

    it('throws IndividualException when individual does not exist', function () {
        $user = User::factory()->create();

        app(NewCRMIndividualFetcher::class)->fetch($user, 'nonexistent-id');
    })->throws(IndividualException::class);

    it('throws AuthorizationException when user cannot view individual from different broker group', function () {
        $userGroup = Group::factory()->create();
        $otherGroup = Group::factory()->create();

        $user = User::factory()->for($userGroup, 'defaultGroup')->create();
        $individual = Individual::factory()
            ->for($otherGroup, 'owningBrokerGroup')
            ->create();

        app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id);
    })->throws(AuthorizationException::class);

    it('allows admin users to view any individual', function () {
        $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
        $user = User::factory()->hasAttached($adminRole)->create();

        $individual = Individual::factory()->ownedByBrokerGroup()->create();

        expect(app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id))
            ->toBeInstanceOf(IndividualResource::class);
    });

    it('allows tenant app manager users to view any individual', function () {
        $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
        $user = User::factory()->hasAttached($managerRole)->create();

        $individual = Individual::factory()->ownedByBrokerGroup()->create();

        expect(app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id))
            ->toBeInstanceOf(IndividualResource::class);
    });

    it('maps individual fields correctly to the resource', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();
        $individual = Individual::factory()
            ->for($group, 'owningBrokerGroup')
            ->create([
                'first_name' => 'John',
                'middle_name' => 'William',
                'preferred_name' => 'Johnny',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => AustralianPhoneNumber::make('0412345678'),
                'is_sole_trader' => true,
            ]);

        expect(app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id)->toArray(request()))
            ->id->toBe($individual->id)
            ->firstName->toBe('John')
            ->middleName->toBe('William')
            ->preferredName->toBe('Johnny')
            ->lastName->toBe('Doe')
            ->email->toBe('john.doe@example.com')
            ->phone->toBe('0412345678')
            ->isSoleTrader->toBeTrue();
    });

    it('includes broker group when set', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();
        $individual = Individual::factory()
            ->for($group, 'owningBrokerGroup')
            ->create();

        expect(app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id)->toArray(request()))
            ->brokerGroup->id->toBe($group->id)
            ->brokerGroup->name->toBe($group->name);
    });

    it('includes timestamps in ISO format', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();
        $individual = Individual::factory()
            ->for($group, 'owningBrokerGroup')
            ->create();

        expect(app(NewCRMIndividualFetcher::class)->fetch($user, $individual->id)->toArray(request()))
            ->createdAt->toBe($individual->created_at->toISOString())
            ->updatedAt->toBe($individual->updated_at->toISOString());
    });
});

describe(NodifiCRMIndividualFetcher::class, function () {
    it('fetches an individual by id when user is the contact owner', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();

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

        expect(
            app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789'),
        )->toBeInstanceOf(IndividualResource::class);
    });

    it('throws IndividualException when individual does not exist', function () {
        $user = User::factory()->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]),
        ]);

        app(NodifiCRMIndividualFetcher::class)->fetch($user, 'nonexistent-id');
    })->throws(IndividualException::class);

    it('allows access when user is the contact owner', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();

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

        expect(app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789'))
            ->toBeInstanceOf(IndividualResource::class);
    });

    it('allows access when user default group matches contact broker group', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();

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

        expect(app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789'))
            ->toBeInstanceOf(IndividualResource::class);
    });

    it('throws AuthorizationException when user cannot view contact from different owner and group', function () {
        $userGroup = Group::factory()->create();
        $user = User::factory()->for($userGroup, 'defaultGroup')->create();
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

        app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789');
    })->throws(AuthorizationException::class);

    it('allows admin users to view any contact', function () {
        $adminRole = Role::factory()->create(['name' => RoleName::Admin->value]);
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->hasAttached($adminRole)->create();
        $otherUser = User::factory()->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [[
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => null],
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

        expect(app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789'))
            ->toBeInstanceOf(IndividualResource::class);
    });

    it('allows tenant app manager users to view any contact', function () {
        $managerRole = Role::factory()->create(['name' => RoleName::TenantAppManager->value]);
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->hasAttached($managerRole)->create();
        $otherUser = User::factory()->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [[
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => $otherUser->id, 'BrokerGroupId__c' => null],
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

        expect(app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789'))
            ->toBeInstanceOf(IndividualResource::class);
    });

    it('throws AuthorizationException when contact has no owner configured', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();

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

        app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789');
    })->throws(AuthorizationException::class);

    it('maps individual fields correctly to the resource', function () {
        $group = Group::factory()->create();
        $user = User::factory()->for($group, 'defaultGroup')->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [[
                    'Id' => 'SF123456789',
                    'Owner' => ['NodifiUserId__c' => null, 'BrokerGroupId__c' => $group->id],
                    'OwnerBrokerGroup__c' => $group->name,
                    'FirstName' => 'Jane',
                    'MiddleName' => 'Marie',
                    'LastName' => 'Smith',
                    'Email' => 'jane.smith@example.com',
                    'MobilePhone' => '0498765432',
                    'Phone' => '0298765432',
                    'Birthdate' => '1990-01-15',
                    'Title' => 'Manager',
                    'HasOptedOutOfEmail' => false,
                    'CampaignMembers' => ['records' => []],
                ]],
            ]),
        ]);

        expect(app(NodifiCRMIndividualFetcher::class)->fetch($user, 'SF123456789')->toArray(request()))
            ->id->toBe('SF123456789')
            ->firstName->toBe('Jane')
            ->middleName->toBe('Marie')
            ->lastName->toBe('Smith')
            ->displayName->toBe('Jane Marie Smith')
            ->email->toBe('jane.smith@example.com')
            ->phone->toBe('0498765432')
            ->brokerGroup->id->toBe($group->id)
            ->brokerGroup->name->toBe($group->name)
            ->isSoleTrader->toBeFalse()
            ->createdAt->toBeNull()
            ->updatedAt->toBeNull();
    });
});
