<?php

declare(strict_types=1);

use App\Actions\Crm\SyncOrganisationFromNodifiCrmAccount;
use App\Crm\Data\IntroducerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enums\Crm;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Business;
use App\Salesforce\Data\AccountData;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseEmpty;

uses(TenantedTestCase::class);

describe(SyncOrganisationFromNodifiCrmAccount::class, function () {
    it('creates a new organisation when none exists with external id', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_123',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'company@example.test',
            entityType: 'Company',
            phone: '0412345678',
            name: 'Test Company Pty Ltd',
            companyName: 'Test Company',
            abn: '12345678901',
            acn: '123456789',
        );

        expect(app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account))
            ->toBeInstanceOf(Organisation::class)
            ->external_id->toBe('SF_ACCOUNT_123')
            ->owning_user_id->toBe($owner->id)
            ->owning_broker_group_id->toBe($brokerGroup->id)
            ->legal_name->toBe('Test Company Pty Ltd')
            ->business_name->toBe('Test Company')
            ->abn->toBe('12345678901')
            ->acn->toBe('123456789')
            ->kind_id->toBe(Business::company()->value);

        expect(Organisation::where('external_id', 'SF_ACCOUNT_123')->count())->toBe(1);
    });

    it('updates existing organisation when one exists with external id', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        // Create an existing organisation with external_id
        $existing = Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->withExternalId('SF_ACCOUNT_123')
            ->company()
            ->create([
                'legal_name' => 'Old Company Pty Ltd',
                'business_name' => 'Old Company',
                'abn' => '11111111111',
            ]);

        $account = new AccountData(
            id: 'SF_ACCOUNT_123',
            ownerId: (int) $owner->id,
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

        expect(app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account))
            ->toBeInstanceOf(Organisation::class)
            ->id->toBe($existing->id)
            ->external_id->toBe('SF_ACCOUNT_123')
            ->legal_name->toBe('Updated Company Pty Ltd') // Changed
            ->business_name->toBe('Updated Company') // Changed
            ->abn->toBe('99999999999') // Changed
            ->acn->toBe('987654321'); // Changed

        // Verify only one organisation exists with this external_id
        expect(Organisation::where('external_id', 'SF_ACCOUNT_123')->count())->toBe(1);
    });

    it('handles AccountData with null/missing fields gracefully', function () {
        $brokerGroup = Group::factory()
            ->nodifiCrm()
            ->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_MINIMAL',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: null,
            email: null,
            entityType: null,
            phone: null,
            name: 'Minimal Company',
            companyName: null,
            abn: null,
            acn: null,
        );

        expect(app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account))
            ->toBeInstanceOf(Organisation::class)
            ->external_id->toBe('SF_ACCOUNT_MINIMAL')
            ->legal_name->toBe('Minimal Company')
            ->business_name->toBeNull()
            ->abn->toBeNull()
            ->acn->toBeNull()
            ->phone->toBeNull();
    });

    it('enforces broker group scoping for external id uniqueness', function () {
        $brokerGroup1 = Group::factory()->nodifiCrm()->create();
        $brokerGroup2 = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup2, 'defaultGroup')
            ->hasAttached($brokerGroup2)
            ->create();

        // Create organisation in broker group 1 with external_id using factory
        $organisation1 = Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup1)
            ->withExternalId('SF_ACCOUNT_SHARED')
            ->company()
            ->create([
                'legal_name' => 'Group 1 Company',
                'business_name' => 'Group 1 Co',
                'abn' => '12345678901',
                'acn' => '123456789',
            ]);

        // Create organisation in broker group 2 with SAME external_id via sync
        $account = new AccountData(
            id: 'SF_ACCOUNT_SHARED',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup2->id,
            brokerGroupName: 'Broker Group 2',
            mycrmId: 789,
            email: 'group2@example.test',
            entityType: 'Partnership',
            phone: '0498765432',
            name: 'Group 2 Partnership',
            companyName: 'Group 2 Partners',
            abn: '98765432109',
            acn: '987654321',
        );

        $organisation2 = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        // Verify they are different organisations
        expect($organisation1)
            ->id->not->toBe($organisation2->id)
            ->external_id->toBe('SF_ACCOUNT_SHARED')
            ->owning_broker_group_id->toBe($brokerGroup1->id);

        expect($organisation2)
            ->id->not->toBe($organisation1->id)
            ->external_id->toBe('SF_ACCOUNT_SHARED')
            ->owning_broker_group_id->toBe($brokerGroup2->id);

        // Verify two organisations exist with the same external_id across different broker groups
        expect(Organisation::where('external_id', 'SF_ACCOUNT_SHARED')->count())->toBe(2);
    });

    it('does not sync organisations for groups not using nodificrm', function (Crm $crm) {
        $newCrmGroup = Group::factory()->create([
            'crm' => $crm,
        ]);

        $account = new AccountData(
            id: 'SF_ACCOUNT_UNSUPPORTED_CRM',
            ownerId: 1,
            brokerGroupId: (int) $newCrmGroup->id,
            brokerGroupName: "{$crm->value} Group",
            mycrmId: 456,
            email: 'unsupported@example.test',
            entityType: 'Company',
            phone: '0412345678',
            name: 'Unsupported Company',
            companyName: 'Unsupported Co',
            abn: '12345678901',
            acn: '123456789',
        );

        expect(app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account))->toBeNull();

        assertDatabaseEmpty('organisations');
    })->with([
        'NewCRM' => [Crm::NewCRM],
        'MyCRM' => [Crm::MyCRM],
        'PSP' => [Crm::PSP],
    ]);

    it('does not create organisation when owner user cannot be found in broker group', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_NO_OWNER',
            ownerId: 999999,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'noowner@example.test',
            entityType: 'Company',
            phone: '0412345678',
            name: 'No Owner Company',
            companyName: 'No Owner Co',
            abn: '12345678901',
            acn: '123456789',
        );

        expect(app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account))->toBeNull();

        assertDatabaseEmpty('organisations');
    });

    it('maps Salesforce entity type to Business enum', function (string $entityType, Business $expectedBusinessType) {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_TYPE_TEST',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'test@example.test',
            entityType: $entityType,
            phone: '0412345678',
            name: 'Test Organisation',
            companyName: 'Test Co',
            abn: '12345678901',
            acn: '123456789',
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation->organisation_type)->toEqual($expectedBusinessType);
    })->with([
        'Company entity type' => ['Company', fn () => Business::company()],
        'Partnership entity type' => ['Partnership', fn () => Business::partnership()],
        'Trust entity type' => ['Trust', fn () => Business::trust()],
        'Unknown entity type defaults to Company' => ['UnknownEntityType', fn () => Business::company()],
    ]);

    it('defaults to company when entity type is null', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_NULL_TYPE',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'null@example.test',
            entityType: null,
            phone: '0412345678',
            name: 'Null Type Company',
            companyName: 'Null Type Co',
            abn: '12345678901',
            acn: '123456789',
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation->organisation_type)->toEqual(Business::company());
    });

    it('returns null when broker group ID is null', function () {
        $account = new AccountData(
            id: 'SF_ACCOUNT_NO_GROUP',
            ownerId: 1,
            brokerGroupId: null,
            brokerGroupName: null,
            mycrmId: 456,
            email: 'nogroup@example.test',
            entityType: 'Company',
            phone: '0412345678',
            name: 'No Group Company',
            companyName: 'No Group Co',
            abn: '12345678901',
            acn: '123456789',
        );

        expect(app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account))->toBeNull();

        assertDatabaseEmpty('organisations');
    });

    it('syncs phone number when provided', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_PHONE',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'phone@example.test',
            entityType: 'Company',
            phone: '0412345678',
            name: 'Phone Company',
            companyName: 'Phone Co',
            abn: '12345678901',
            acn: '123456789',
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation->phone->value())->toBe('0412345678');
    });

    it('updates phone number when syncing existing organisation', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        // Create existing organisation without phone
        $existing = Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->withExternalId('SF_ACCOUNT_UPDATE_PHONE')
            ->company()
            ->create([
                'legal_name' => 'Old Company',
                'phone' => null,
            ]);

        $account = new AccountData(
            id: 'SF_ACCOUNT_UPDATE_PHONE',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'updatephone@example.test',
            entityType: 'Company',
            phone: '0412345678',
            name: 'Updated Company',
            companyName: 'Updated Co',
            abn: '12345678901',
            acn: '123456789',
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation)
            ->id->toBe($existing->id)
            ->phone->value()->toBe('0412345678');
    });

    it('sets introducer metadata fields when IsIntroducer__c is true', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_INTRODUCER',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: null,
            email: null,
            entityType: 'Company',
            phone: null,
            name: 'Introducer Co',
            companyName: null,
            abn: null,
            acn: null,
            introducer: new IntroducerData(
                agreementType: IntroducerAgreementType::PrivatePaid,
                category: IntroducerCategory::Accountant,
                otherCategory: null,
                primaryEmail: 'accounts@introducer.test',
                secondaryEmail: 'accounts2@introducer.test',
                bankAccountName: 'Introducer Co Trust',
                bankAccountBsb: '062-000',
                bankAccountNumber: '12345678',
            ),
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation)
            ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
            ->introducer_category->toBe(IntroducerCategory::Accountant)
            ->introducer_primary_email->toBe('accounts@introducer.test')
            ->introducer_secondary_email->toBe('accounts2@introducer.test')
            ->introducer_bank_account_name->toBe('Introducer Co Trust')
            ->introducer_bank_account_bsb->toBe('062-000')
            ->introducer_bank_account_number->toBe('12345678');
    });

    it('maps LMG agreement type to AFX', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_LMG',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: null,
            email: null,
            entityType: 'Company',
            phone: null,
            name: 'LMG Broker',
            companyName: null,
            abn: null,
            acn: null,
            introducer: new IntroducerData(
                agreementType: IntroducerAgreementType::AFX,
                category: null,
                otherCategory: null,
                primaryEmail: null,
                secondaryEmail: null,
                bankAccountName: null,
                bankAccountBsb: null,
                bankAccountNumber: null,
            ),
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation->introducer_agreement_type)->toBe(IntroducerAgreementType::AFX);
    });

    it('does not set introducer metadata when IsIntroducer__c is false', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_NOT_INTRODUCER',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: null,
            email: null,
            entityType: 'Company',
            phone: null,
            name: 'Regular Co',
            companyName: null,
            abn: null,
            acn: null,
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation)
            ->introducer_agreement_type->toBeNull()
            ->introducer_primary_email->toBeNull();
    });

    it('handles null introducer fields gracefully', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_NULL_INTRODUCER',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: null,
            email: null,
            entityType: 'Company',
            phone: null,
            name: 'Sparse Introducer',
            companyName: null,
            abn: null,
            acn: null,
            introducer: new IntroducerData(
                agreementType: null,
                category: null,
                otherCategory: null,
                primaryEmail: null,
                secondaryEmail: null,
                bankAccountName: null,
                bankAccountBsb: null,
                bankAccountNumber: null,
            ),
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation)
            ->introducer_agreement_type->toBeNull()
            ->introducer_category->toBeNull()
            ->introducer_primary_email->toBeNull();
    });

    it('does not set introducer_group_id (that is the command\'s responsibility)', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $account = new AccountData(
            id: 'SF_ACCOUNT_NO_GROUP_ID',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: null,
            email: null,
            entityType: 'Company',
            phone: null,
            name: 'Introducer Co',
            companyName: null,
            abn: null,
            acn: null,
            introducer: new IntroducerData(
                agreementType: IntroducerAgreementType::PrivatePaid,
                category: null,
                otherCategory: null,
                primaryEmail: null,
                secondaryEmail: null,
                bankAccountName: null,
                bankAccountBsb: null,
                bankAccountNumber: null,
            ),
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation->introducer_group_id)->toBeNull();
    });

    it('preserves existing trust type when updating organisation', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        $owner = User::factory()
            ->active()
            ->for($brokerGroup, 'defaultGroup')
            ->hasAttached($brokerGroup)
            ->create();

        $existing = Organisation::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->withExternalId('SF_ACCOUNT_TRUST_UPDATE')
            ->trust()
            ->create([
                'legal_name' => 'Old Trust',
                'trust_type' => TrustType::DiscretionaryTrust,
            ]);

        $account = new AccountData(
            id: 'SF_ACCOUNT_TRUST_UPDATE',
            ownerId: (int) $owner->id,
            brokerGroupId: (int) $brokerGroup->id,
            brokerGroupName: 'Test Broker Group',
            mycrmId: 456,
            email: 'trustupdate@example.test',
            entityType: 'Trust',
            phone: '0412345678',
            name: 'Updated Trust',
            companyName: 'Updated Trust Co',
            abn: '12345678901',
            acn: null,
        );

        $organisation = app(SyncOrganisationFromNodifiCrmAccount::class)->__invoke($account);

        expect($organisation)
            ->id->toBe($existing->id)
            ->trust_type->toBe(TrustType::DiscretionaryTrust);
    });
});
