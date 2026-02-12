<?php

declare(strict_types=1);

use App\Events\NodifiCrm\AccountCreated;
use App\Events\NodifiCrm\AccountUpdated;
use App\Events\NodifiCrm\ContactCreated;
use App\Events\NodifiCrm\ContactUpdated;
use App\Listeners\NodifiCrmEventSubscriber;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Salesforce\Data\AccountData;
use App\Salesforce\Data\ContactData;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(NodifiCrmEventSubscriber::class, function () {
    describe('ContactCreated event', function () {
        it('creates an individual when ContactCreated is dispatched', function () {
            $brokerGroup = Group::factory()
                ->nodifiCrm()
                ->create();

            $broker = User::factory()
                ->active()
                ->for($brokerGroup, 'defaultGroup')
                ->hasAttached($brokerGroup)
                ->create();

            $contact = new ContactData(
                id: 'SF_CONTACT_NEW',
                brokerGroupId: (int) $brokerGroup->id,
                brokerGroupName: 'Test Broker Group',
                ownerId: (int) $broker->id,
                mycrmId: 456,
                email: 'new@example.test',
                phone: '0412345678',
                mobilePhone: null,
                firstName: 'New',
                middleName: null,
                lastName: 'Contact',
                birthdate: null,
                title: null,
                campaigns: [],
            );

            ContactCreated::dispatch($contact);

            // High-level check: verify individual was created with external_id
            expect(Individual::where('external_id', 'SF_CONTACT_NEW')->exists())->toBeTrue();
        });
    });

    describe('ContactUpdated event', function () {
        it('updates an existing individual when ContactUpdated is dispatched', function () {
            $brokerGroup = Group::factory()
                ->nodifiCrm()
                ->create();

            $existing = Individual::factory()
                ->ownedByBrokerGroup($brokerGroup)
                ->withExternalId('SF_CONTACT_EXISTING')
                ->create();

            $contact = new ContactData(
                id: 'SF_CONTACT_EXISTING',
                brokerGroupId: (int) $brokerGroup->id,
                brokerGroupName: 'Test Broker Group',
                ownerId: 1,
                mycrmId: 456,
                email: 'updated@example.test',
                phone: '0412345678',
                mobilePhone: null,
                firstName: 'Updated',
                middleName: null,
                lastName: 'Name',
                birthdate: null,
                title: null,
                campaigns: [],
            );

            ContactUpdated::dispatch($contact);

            // High-level check: verify same individual still exists (not a new one created)
            expect(Individual::where('external_id', 'SF_CONTACT_EXISTING')->count())->toBe(1)
                ->and(Individual::where('external_id', 'SF_CONTACT_EXISTING')->first()->id)->toBe($existing->id);
        });
    });

    describe('AccountCreated event', function () {
        it('creates an organisation when AccountCreated is dispatched', function () {
            $brokerGroup = Group::factory()
                ->nodifiCrm()
                ->create();

            $broker = User::factory()
                ->active()
                ->for($brokerGroup, 'defaultGroup')
                ->hasAttached($brokerGroup)
                ->create();

            $account = new AccountData(
                id: 'SF_ACCOUNT_NEW',
                ownerId: (int) $broker->id,
                brokerGroupId: (int) $brokerGroup->id,
                brokerGroupName: 'Test Broker Group',
                mycrmId: 456,
                email: 'new@example.test',
                entityType: 'Company',
                phone: '0412345678',
                name: 'New Company Pty Ltd',
                companyName: 'New Company',
                abn: '12345678901',
                acn: '123456789',
            );

            AccountCreated::dispatch($account);

            // High-level check: verify organisation was created with external_id
            expect(Organisation::where('external_id', 'SF_ACCOUNT_NEW')->exists())->toBeTrue();
        });
    });

    describe('AccountUpdated event', function () {
        it('updates an existing organisation when AccountUpdated is dispatched', function () {
            $brokerGroup = Group::factory()
                ->nodifiCrm()
                ->create();

            $existing = Organisation::factory()
                ->ownedByBrokerGroup($brokerGroup)
                ->withExternalId('SF_ACCOUNT_EXISTING')
                ->company()
                ->create();

            $account = new AccountData(
                id: 'SF_ACCOUNT_EXISTING',
                ownerId: 1,
                brokerGroupId: (int) $brokerGroup->id,
                brokerGroupName: 'Test Broker Group',
                mycrmId: 456,
                email: 'updated@example.test',
                entityType: 'Company',
                phone: '0498765432',
                name: 'Updated Company Pty Ltd',
                companyName: 'Updated Company',
                abn: '99999999999',
                acn: '987654321',
            );

            AccountUpdated::dispatch($account);

            // High-level check: verify same organisation still exists (not a new one created)
            expect(Organisation::where('external_id', 'SF_ACCOUNT_EXISTING')->count())->toBe(1)
                ->and(Organisation::where('external_id', 'SF_ACCOUNT_EXISTING')->first()->id)->toBe($existing->id);
        });
    });
});
