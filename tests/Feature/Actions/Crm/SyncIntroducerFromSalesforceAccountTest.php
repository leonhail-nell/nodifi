<?php

declare(strict_types=1);

use App\Actions\Crm\SyncIntroducerFromSalesforceAccount;
use App\Crm\Enums\IntroducerAgreementType;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('SalesforceNodifiCrm');

beforeEach(function () {
    $this->brokerGroup = Group::factory()->nodifiCrm()->create();

    $this->owner = User::factory()
        ->active()
        ->for($this->brokerGroup, 'defaultGroup')
        ->hasAttached($this->brokerGroup)
        ->create();
});

/**
 * Builds a Saloon mock account response body.
 */
function accountPayload(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'Account', 'url' => '/services/data/v51.0/sobjects/Account/SF_ACCOUNT'],
        'Id' => 'SF_ACCOUNT_TEST',
        'Owner' => [
            'attributes' => ['type' => 'User'],
            'NodifiUserId__c' => (string) $owner->id,
            'BrokerGroupId__c' => (string) $brokerGroup->id,
        ],
        'OwnerBrokerGroup__c' => 'Test Broker Group',
        'MyCRM_ID__c' => null,
        'Email__c' => null,
        'EntityType__c' => 'Company',
        'Phone' => null,
        'AccountName__c' => 'Test Introducer Pty Ltd',
        'BusinessName__c' => null,
        'ABN__c' => null,
        'ACN__c' => null,
        'IsIntroducer__c' => true,
        'NodifiID__c' => 'GROUP_TEST',
        'AgreementType__c' => 'Private - Paid',
        'Referral_Categories__c' => null,
        'Accounts_Email__c' => null,
        'Secondary_Accounts_Email__c' => null,
        'Bank_Account_Name__c' => null,
        'BSB_Number__c' => null,
        'Bank_Account_Number__c' => null,
    ], $overrides);
}

/**
 * Wraps an account payload in a SOQL query response envelope.
 */
function accountQueryResponse(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return [
        'totalSize' => 1,
        'done' => true,
        'records' => [accountPayload($brokerGroup, $owner, $overrides)],
    ];
}

/**
 * Builds a contacts response body for AccountContactRelation SOQL query.
 *
 * @param  array<array>  $contacts
 */
function contactsPayload(array $contacts = []): array
{
    return [
        'totalSize' => count($contacts),
        'done' => true,
        'records' => $contacts,
    ];
}

/**
 * Builds a single contact record for the AccountContactRelation payload.
 */
function contactRecord(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return [
        'attributes' => ['type' => 'AccountContactRelation'],
        'Contact' => array_merge([
            'attributes' => ['type' => 'Contact'],
            'Id' => 'SF_CONTACT_TEST',
            'NodifiID__c' => null,
            'Owner' => [
                'attributes' => ['type' => 'User'],
                'NodifiUserId__c' => (string) $owner->id,
                'BrokerGroupId__c' => (string) $brokerGroup->id,
            ],
            'OwnerBrokerGroup__c' => 'Test Broker Group',
            'MyCRMID__c' => null,
            'Email' => 'contact@example.test',
            'MobilePhone' => '0412345678',
            'Phone' => null,
            'FirstName' => 'Jane',
            'MiddleName' => null,
            'LastName' => 'Doe',
            'Birthdate' => null,
            'Title' => null,
            'IsIntroducer__c' => true,
            'Account' => [
                'attributes' => ['type' => 'Account'],
                'Accounts_Email__c' => null,
                'Secondary_Accounts_Email__c' => null,
                'Bank_Account_Name__c' => null,
                'BSB_Number__c' => null,
                'Bank_Account_Number__c' => null,
            ],
        ], $overrides['Contact'] ?? []),
    ];
}

function fakeSalesforce(array $accountOverrides = [], array $contactRecords = []): void
{
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
        MockResponse::make(accountQueryResponse(test()->brokerGroup, test()->owner, $accountOverrides), 200),
        MockResponse::make(contactsPayload($contactRecords), 200),
    ]);
}

describe(SyncIntroducerFromSalesforceAccount::class, function () {
    it('creates organisation and private introducer group for a new Private-Paid account', function () {
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_PP', 'AgreementType__c' => 'Private - Paid'],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_PP')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducerGroup->not->toBeNull()
            ->introducerGroup->platform->value->toBe(Platform::IntroducerPortal->value)
            ->introducerGroup->destination_group_id->toBe($this->brokerGroup->id)
            ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid);
    });

    it('creates organisation and private introducer group for a new Private-Unpaid account', function () {
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_PU', 'AgreementType__c' => 'Private - Unpaid'],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_PU')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducerGroup->not->toBeNull()
            ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivateUnpaid);
    });

    it('creates individual and introducer user for each linked contact', function () {
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_WITH_CONTACT'],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_WITH_CONTACT')->first();
        $individual = Individual::where('external_id', 'SF_CONTACT_TEST')->first();

        expect($individual)
            ->not->toBeNull()
            ->introducerUsers->toHaveCount(1)
            ->and($individual->introducerUsers->first())
            ->active->toBe(0)
            ->platform->toBe(Platform::IntroducerPortal->value)
            ->default_group_id->toBe($organisation->introducerGroup->id);
    });

    it('resolves AFX group from NodifiID__c for LMG accounts', function () {
        // AFX group already exists in Nodifi (LMG manages it)
        $afxGroup = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'destination_group_id' => $this->brokerGroup->id,
        ]);

        // LMG accounts are always pre-existing — they were created in Nodifi and pushed outbound to SF.
        // NodifiID__c on the SF Account contains the Nodifi AFX Group ID.
        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_ACCOUNT_LMG')
            ->company()
            ->create(['legal_name' => 'LMG Broker Pty Ltd']);

        fakeSalesforce(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_LMG',
                'AgreementType__c' => 'LMG',
                'NodifiID__c' => (string) $afxGroup->id,
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $afxGroup->id);

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_LMG')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducer_group_id->toBe($afxGroup->id)
            ->introducer_agreement_type->toBe(IntroducerAgreementType::AFX);
    });

    it('skips entirely when account is not an introducer', function () {
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_NOT_INTRO', 'IsIntroducer__c' => false],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect(Organisation::where('external_id', 'SF_ACCOUNT_NOT_INTRO')->exists())->toBeFalse();
    });

    it('skips when broker group is not a nodificrm group', function () {
        $nonNodifiGroup = Group::factory()->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(accountQueryResponse($nonNodifiGroup, $this->owner, ['Id' => 'SF_ACCOUNT_NOGROUP']), 200),
            MockResponse::make(contactsPayload(), 200),
        ]);

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect(Organisation::where('external_id', 'SF_ACCOUNT_NOGROUP')->exists())->toBeFalse();
    });

    it('writes metadata only when organisation already exists for the SF Account', function () {
        $existing = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_ACCOUNT_EXISTING')
            ->company()
            ->create(['legal_name' => 'Existing Co']);

        fakeSalesforce(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_EXISTING',
                'AgreementType__c' => 'Private - Paid',
                'Accounts_Email__c' => 'accounts@existing.test',
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect(Organisation::where('external_id', 'SF_ACCOUNT_EXISTING')->count())->toBe(1);

        expect($existing->refresh())
            ->legal_name->toBe('Existing Co') // unchanged — metadata only
            ->introducer_primary_email->toBe('accounts@existing.test');
    });

    it('syncs all introducer financial fields to the organisation', function () {
        fakeSalesforce(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_BANK',
                'AgreementType__c' => 'Private - Paid',
                'Accounts_Email__c' => 'accounts@test.example',
                'Secondary_Accounts_Email__c' => 'secondary@test.example',
                'Bank_Account_Name__c' => 'Test Trust Account',
                'BSB_Number__c' => '062-000',
                'Bank_Account_Number__c' => '12345678',
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_BANK')->first();

        expect($organisation)
            ->introducer_primary_email->toBe('accounts@test.example')
            ->introducer_secondary_email->toBe('secondary@test.example')
            ->introducer_bank_account_name->toBe('Test Trust Account')
            ->introducer_bank_account_bsb->toBe('062-000')
            ->introducer_bank_account_number->toBe('12345678');
    });

    it('syncs introducer financial fields from linked account to individual via contact', function () {
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_CONTACT_BANK'],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner, [
                    'Contact' => [
                        'Account' => [
                            'attributes' => ['type' => 'Account'],
                            'Accounts_Email__c' => 'intro-accounts@test.example',
                            'Secondary_Accounts_Email__c' => null,
                            'Bank_Account_Name__c' => 'Introducer Trust',
                            'BSB_Number__c' => '033-000',
                            'Bank_Account_Number__c' => '87654321',
                        ],
                    ],
                ]),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        $individual = Individual::where('external_id', 'SF_CONTACT_TEST')->first();

        expect($individual)
            ->introducer_primary_email->toBe('intro-accounts@test.example')
            ->introducer_secondary_email->toBeNull()
            ->introducer_bank_account_name->toBe('Introducer Trust')
            ->introducer_bank_account_bsb->toBe('033-000')
            ->introducer_bank_account_number->toBe('87654321');
    });

    it('creates a new organisation when no matching organisation exists for the SF Account', function () {
        fakeSalesforce(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_NEW',
                'AgreementType__c' => 'Private - Paid',
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect(Organisation::where('external_id', 'SF_ACCOUNT_NEW')->exists())->toBeTrue();
    });

    it('uses existing introducer group when organisation already has one', function () {
        $existingGroup = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'destination_group_id' => $this->brokerGroup->id,
            'active' => true,
            'crm' => null,
        ]);

        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_ACCOUNT_HAS_GROUP')
            ->introducesAsGroup($existingGroup)
            ->company()
            ->create();

        fakeSalesforce(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_HAS_GROUP',
                'AgreementType__c' => 'Private - Paid',
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        // Should still only have 1 introducer group after sync
        expect(Group::introducer()->where('destination_group_id', $this->brokerGroup->id)->count())->toBe(1);
    });

    it('is idempotent — re-running does not duplicate organisations, groups, individuals, or users', function () {
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_IDEMPOTENT'],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        // Run again
        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_IDEMPOTENT'],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect(Organisation::where('external_id', 'SF_ACCOUNT_IDEMPOTENT')->count())->toBe(1);
        expect(Individual::where('external_id', 'SF_CONTACT_TEST')->count())->toBe(1);

        $individual = Individual::where('external_id', 'SF_CONTACT_TEST')->first();
        expect($individual->introducerUsers)->toHaveCount(1);
    });

    it('skips individual when NodifiID__c is set on contact but no matching individual exists', function () {
        Log::spy();

        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_CONTACT_ORPHAN'],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner, [
                    'Contact' => ['NodifiID__c' => '999999999'],
                ]),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect(Individual::where('external_id', 'SF_CONTACT_TEST')->exists())->toBeFalse();

        Log::shouldHaveReceived('warning')->withArgs(fn ($message) => str_contains($message, 'manual review required'));
    });

    it('writes metadata only for a pre-existing individual when NodifiID__c is set on contact', function () {
        $existingIndividual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_CONTACT_PREEXISTING')
            ->create(['first_name' => 'Original']);

        fakeSalesforce(
            accountOverrides: ['Id' => 'SF_ACCOUNT_PREEXISTING_CONTACT'],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner, [
                    'Contact' => [
                        'Id' => 'SF_CONTACT_PREEXISTING',
                        'NodifiID__c' => (string) $existingIndividual->id,
                        'FirstName' => 'UpdatedName',
                    ],
                ]),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        expect($existingIndividual->refresh())
            ->first_name->toBe('Original') // unchanged — metadata only
            ->introducer_agreement_type->toBe(IntroducerAgreementType::None)
            ->introducerUsers->toHaveCount(1);
    });

    it('creates organisation with no introducer group and no user when agreement type is null', function () {
        fakeSalesforce(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_NULL_AGREEMENT',
                'AgreementType__c' => null,
            ],
            contactRecords: [
                contactRecord($this->brokerGroup, $this->owner),
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke('GROUP_TEST');

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_NULL_AGREEMENT')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducerGroup->toBeNull();

        // Individual is still synced from the linked contact
        $individual = Individual::where('external_id', 'SF_CONTACT_TEST')->first();

        expect($individual)
            ->not->toBeNull()
            ->introducerUsers->toHaveCount(0); // No introducer user — there is no group to attach to
    });
});
