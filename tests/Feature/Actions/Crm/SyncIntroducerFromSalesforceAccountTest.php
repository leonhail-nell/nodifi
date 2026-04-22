<?php

declare(strict_types=1);

use App\Actions\Crm\SyncIntroducerFromSalesforceAccount;
use App\Crm\Enums\IntroducerAgreementType;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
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
 * Builds an account payload. SF LastModifiedDate defaults to a year ago so that
 * any freshly-created local record will be considered "newer than Salesforce".
 */
function accountPayload(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'Account', 'url' => '/services/data/v51.0/sobjects/Account/SF_ACCOUNT'],
        'Id' => 'SF_ACCOUNT_TEST',
        'LastModifiedDate' => '2025-01-01T00:00:00.000+0000',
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
        'NodifiID__c' => null,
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
 * Wraps one or more account payloads in a SOQL query response envelope.
 */
function accountQueryResponse(array $accounts): array
{
    return [
        'totalSize' => count($accounts),
        'done' => true,
        'records' => $accounts,
    ];
}

/**
 * Builds a contacts response body for AccountContactRelation SOQL query.
 */
function contactsPayload(array $contacts = []): array
{
    return [
        'totalSize' => count($contacts),
        'done' => true,
        'records' => $contacts,
    ];
}

function contactRecord(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return [
        'attributes' => ['type' => 'AccountContactRelation'],
        'Contact' => array_merge([
            'attributes' => ['type' => 'Contact'],
            'Id' => 'SF_CONTACT_TEST',
            'LastModifiedDate' => '2025-01-01T00:00:00.000+0000',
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

/**
 * Mocks a single-account run: one account query followed by one contacts query.
 */
function fakeSingleAccount(array $accountOverrides = [], array $contactRecords = []): void
{
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
        MockResponse::make(accountQueryResponse([accountPayload(test()->brokerGroup, test()->owner, $accountOverrides)]), 200),
        MockResponse::make(contactsPayload($contactRecords), 200),
    ]);
}

/**
 * Pre-creates a Nodifi Organisation matched to the given SF Account ID so the
 * backfill action can find it by external_id. Backdates updated_at so that
 * the default SF LastModifiedDate (2025-01-01) is "newer" and metadata writes
 * are allowed — individual tests can re-touch updated_at to flip this.
 */
function seedOrganisation(string $externalId, array $attributes = []): Organisation
{
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup(test()->brokerGroup)
        ->withExternalId($externalId)
        ->company()
        ->create(array_merge(['legal_name' => 'Seeded Organisation'], $attributes));

    $organisation->forceFill(['updated_at' => Date::parse('2020-01-01T00:00:00Z')])->saveQuietly();

    return $organisation->refresh();
}

function seedIndividual(string $externalId, array $attributes = []): Individual
{
    $individual = Individual::factory()
        ->ownedByBrokerGroup(test()->brokerGroup)
        ->withExternalId($externalId)
        ->create($attributes);

    $individual->forceFill(['updated_at' => Date::parse('2020-01-01T00:00:00Z')])->saveQuietly();

    return $individual->refresh();
}

describe(SyncIntroducerFromSalesforceAccount::class, function () {
    it('updates an existing organisation and creates an introducer group for a Private-Paid account', function () {
        seedOrganisation('SF_ACCOUNT_PP');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_PP', 'AgreementType__c' => 'Private - Paid'],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_PP')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducerGroup->not->toBeNull()
            ->introducerGroup->platform->value->toBe(Platform::IntroducerPortal->value)
            ->introducerGroup->destination_group_id->toBe($this->brokerGroup->id)
            ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
            ->and($stats)
            ->accountsProcessed->toBe(1)
            ->organisationsUpdated->toBe(1);
    });

    it('updates an existing organisation for a Private-Unpaid account', function () {
        seedOrganisation('SF_ACCOUNT_PU');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_PU', 'AgreementType__c' => 'Private - Unpaid'],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_PU')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducerGroup->not->toBeNull()
            ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivateUnpaid);
    });

    it('attaches an introducer user to an existing individual for each linked contact', function () {
        seedOrganisation('SF_ACCOUNT_WITH_CONTACT');
        seedIndividual('SF_CONTACT_TEST');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_WITH_CONTACT'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner)],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_WITH_CONTACT')->first();
        $individual = Individual::where('external_id', 'SF_CONTACT_TEST')->first();

        expect($individual)
            ->not->toBeNull()
            ->introducerUsers->toHaveCount(1)
            ->and($individual->introducerUsers->first())
            ->active->toBe(0)
            ->platform->toBe(Platform::IntroducerPortal->value)
            ->default_group_id->toBe($organisation->introducerGroup->id)
            ->and($stats)
            ->contactsProcessed->toBe(1)
            ->individualsUpdated->toBe(1)
            ->introducerUsersAttached->toBe(1);
    });

    it('resolves AFX group from NodifiID__c for LMG accounts', function () {
        $afxGroup = Group::factory()->create([
            'platform' => Platform::Afx,
            'destination_group_id' => $this->brokerGroup->id,
        ]);

        seedOrganisation('SF_ACCOUNT_LMG', ['legal_name' => 'LMG Broker Pty Ltd']);

        fakeSingleAccount(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_LMG',
                'AgreementType__c' => 'LMG',
                'NodifiID__c' => (string) $afxGroup->id,
            ],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_LMG')->first();

        expect($organisation)
            ->not->toBeNull()
            ->introducer_group_id->toBe($afxGroup->id)
            ->introducer_agreement_type->toBe(IntroducerAgreementType::AFX);
    });

    it('skips introducer user creation for AFX contacts and counts them separately', function () {
        $afxGroup = Group::factory()->create([
            'platform' => Platform::Afx,
            'destination_group_id' => $this->brokerGroup->id,
        ]);

        seedOrganisation('SF_ACCOUNT_AFX_CONTACTS', ['legal_name' => 'AFX Introducer Pty Ltd']);
        seedIndividual('SF_CONTACT_AFX');

        fakeSingleAccount(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_AFX_CONTACTS',
                'AgreementType__c' => 'LMG',
                'NodifiID__c' => (string) $afxGroup->id,
            ],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner, [
                'Contact' => ['Id' => 'SF_CONTACT_AFX'],
            ])],
        );

        $userCountBefore = User::count();

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect(User::count())->toBe($userCountBefore)
            ->and($stats)
            ->contactsProcessed->toBe(1)
            ->individualsUpdated->toBe(1)
            ->introducerUsersAttached->toBe(0)
            ->introducerUsersSkippedAfx->toBe(1);
    });

    it('skips accounts that are not introducers', function () {
        $organisation = seedOrganisation('SF_ACCOUNT_NOT_INTRO', [
            'legal_name' => 'Non-Introducer Co',
            'introducer_agreement_type' => IntroducerAgreementType::None,
            'introducer_primary_email' => null,
        ]);

        fakeSingleAccount(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_NOT_INTRO',
                'IsIntroducer__c' => false,
                'Accounts_Email__c' => 'should-not-land@example.test',
            ],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect($organisation->refresh())
            ->legal_name->toBe('Non-Introducer Co')
            ->introducer_agreement_type->toBe(IntroducerAgreementType::None)
            ->introducer_primary_email->toBeNull()
            ->and($stats)
            ->accountsProcessed->toBe(1)
            ->organisationsUpdated->toBe(0)
            ->organisationsSkippedNewer->toBe(0);
    });

    it('returns empty stats when broker group is not a nodifiCrm group', function () {
        $nonNodifiGroup = Group::factory()->create();

        // No SF mock needed — the broker group check happens before any SF call.
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
        ]);

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $nonNodifiGroup->id, commit: true);

        expect($stats)
            ->accountsProcessed->toBe(0)
            ->organisationsUpdated->toBe(0);
    });

    it('syncs all introducer financial fields to the existing organisation', function () {
        seedOrganisation('SF_ACCOUNT_BANK');

        fakeSingleAccount(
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

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $organisation = Organisation::where('external_id', 'SF_ACCOUNT_BANK')->first();

        expect($organisation)
            ->introducer_primary_email->toBe('accounts@test.example')
            ->introducer_secondary_email->toBe('secondary@test.example')
            ->introducer_bank_account_name->toBe('Test Trust Account')
            ->introducer_bank_account_bsb->toBe('062-000')
            ->introducer_bank_account_number->toBe('12345678');
    });

    it('syncs introducer financial fields from the linked contact to an existing individual', function () {
        seedOrganisation('SF_ACCOUNT_CONTACT_BANK');
        seedIndividual('SF_CONTACT_TEST');

        fakeSingleAccount(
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

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $individual = Individual::where('external_id', 'SF_CONTACT_TEST')->first();

        expect($individual)
            ->introducer_primary_email->toBe('intro-accounts@test.example')
            ->introducer_secondary_email->toBeNull()
            ->introducer_bank_account_name->toBe('Introducer Trust')
            ->introducer_bank_account_bsb->toBe('033-000')
            ->introducer_bank_account_number->toBe('87654321');
    });

    it('counts organisationsUnmatched when there is no local Organisation for the SF Account', function () {
        Log::spy();

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_ORPHAN', 'AgreementType__c' => 'Private - Paid'],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect(Organisation::where('external_id', 'SF_ACCOUNT_ORPHAN')->exists())->toBeFalse()
            ->and($stats)
            ->accountsProcessed->toBe(1)
            ->organisationsUpdated->toBe(0)
            ->organisationsUnmatched->toBe(1);

        Log::shouldHaveReceived('warning')->withArgs(fn ($message) => str_contains($message, 'no matching organisation'));
    });

    it('counts individualsUnmatched when there is no local Individual for an introducer Contact', function () {
        Log::spy();

        seedOrganisation('SF_ACCOUNT_UNMATCHED_IND');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_UNMATCHED_IND'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner, [
                'Contact' => ['Id' => 'SF_CONTACT_UNMATCHED'],
            ])],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect(Individual::where('external_id', 'SF_CONTACT_UNMATCHED')->exists())->toBeFalse()
            ->and($stats)
            ->contactsProcessed->toBe(1)
            ->individualsUpdated->toBe(0)
            ->individualsUnmatched->toBe(1)
            ->introducerUsersAttached->toBe(0);

        Log::shouldHaveReceived('warning')->withArgs(fn ($message) => str_contains($message, 'no matching individual'));
    });

    it('counts contactsSkippedNotIntroducer when a contact is not an introducer', function () {
        seedOrganisation('SF_ACCOUNT_NON_INTRO_CONTACT');
        seedIndividual('SF_CONTACT_TEST');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_NON_INTRO_CONTACT'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner, [
                'Contact' => ['IsIntroducer__c' => false],
            ])],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect($stats)
            ->contactsProcessed->toBe(1)
            ->contactsSkippedNotIntroducer->toBe(1)
            ->individualsUpdated->toBe(0)
            ->introducerUsersAttached->toBe(0);
    });

    it('skips organisation metadata write when the local record is newer than the SF Account', function () {
        $organisation = seedOrganisation('SF_ACCOUNT_NEWER', ['introducer_primary_email' => null]);
        // Touch to an explicit recent time; the SF LastModifiedDate in payload is 2025-01-01.
        $organisation->forceFill(['updated_at' => Date::parse('2026-01-01T00:00:00Z')])->saveQuietly();

        fakeSingleAccount(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_NEWER',
                'LastModifiedDate' => '2025-06-01T00:00:00.000+0000',
                'Accounts_Email__c' => 'should-not-be-written@example.test',
            ],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $organisation->refresh();

        expect($organisation->introducer_primary_email)->toBeNull()
            ->and($stats)
            ->organisationsSkippedNewer->toBe(1)
            ->organisationsUpdated->toBe(0);
    });

    it('skips individual metadata write when the local record is newer but still attaches the introducer user', function () {
        seedOrganisation('SF_ACCOUNT_IND_NEWER');
        $individual = seedIndividual('SF_CONTACT_TEST', [
            'first_name' => 'Existing',
            'introducer_primary_email' => null,
        ]);
        $individual->forceFill(['updated_at' => Date::parse('2026-01-01T00:00:00Z')])->saveQuietly();

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_IND_NEWER'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner, [
                'Contact' => [
                    'LastModifiedDate' => '2025-06-01T00:00:00.000+0000',
                    'Account' => [
                        'attributes' => ['type' => 'Account'],
                        'Accounts_Email__c' => 'should-not-land@example.test',
                        'Secondary_Accounts_Email__c' => null,
                        'Bank_Account_Name__c' => null,
                        'BSB_Number__c' => null,
                        'Bank_Account_Number__c' => null,
                    ],
                ],
            ])],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $individual->refresh();

        expect($individual->introducer_primary_email)->toBeNull()
            ->and($stats)
            ->individualsSkippedNewer->toBe(1)
            ->individualsUpdated->toBe(0)
            ->introducerUsersAttached->toBe(1)
            ->and($individual->introducerUsers)->toHaveCount(1);
    });

    it('loops over multiple accounts owned by the same broker group', function () {
        seedOrganisation('SF_ACCOUNT_A');
        seedOrganisation('SF_ACCOUNT_B');
        seedOrganisation('SF_ACCOUNT_C');

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(accountQueryResponse([
                accountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_ACCOUNT_A']),
                accountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_ACCOUNT_B']),
                accountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_ACCOUNT_C']),
            ]), 200),
            // One contacts query per account, in iteration order
            MockResponse::make(contactsPayload(), 200),
            MockResponse::make(contactsPayload(), 200),
            MockResponse::make(contactsPayload(), 200),
        ]);

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect($stats)
            ->accountsProcessed->toBe(3)
            ->organisationsUpdated->toBe(3)
            ->organisationsUnmatched->toBe(0);
    });

    it('is idempotent — re-running only records skipped-newer because local records are now fresher than SF', function () {
        seedOrganisation('SF_ACCOUNT_IDEMPOTENT');
        seedIndividual('SF_CONTACT_TEST');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_IDEMPOTENT'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner)],
        );

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        // Re-run — the Organisation/Individual have just been updated, so updated_at
        // is now later than the SF LastModifiedDate (2025-01-01).
        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_IDEMPOTENT'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner)],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect(Organisation::where('external_id', 'SF_ACCOUNT_IDEMPOTENT')->count())->toBe(1)
            ->and(Individual::where('external_id', 'SF_CONTACT_TEST')->count())->toBe(1)
            ->and(Individual::where('external_id', 'SF_CONTACT_TEST')->first()->introducerUsers)->toHaveCount(1)
            ->and($stats)
            ->organisationsSkippedNewer->toBe(1)
            ->individualsSkippedNewer->toBe(1)
            ->introducerUsersAttached->toBe(1);
    });

    it('runs in dry-run mode without writing to the database', function () {
        seedOrganisation('SF_ACCOUNT_DRY');
        seedIndividual('SF_CONTACT_TEST');

        fakeSingleAccount(
            accountOverrides: ['Id' => 'SF_ACCOUNT_DRY'],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner)],
        );

        $orgCountBefore = Organisation::count();
        $individualCountBefore = Individual::count();
        $userCountBefore = User::count();
        $groupCountBefore = Group::count();

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: false);

        expect(Organisation::count())->toBe($orgCountBefore)
            ->and(Individual::count())->toBe($individualCountBefore)
            ->and(User::count())->toBe($userCountBefore)
            ->and(Group::count())->toBe($groupCountBefore)
            ->and($stats)
            ->accountsProcessed->toBe(1)
            ->organisationsUpdated->toBe(1)
            ->individualsUpdated->toBe(1)
            ->introducerUsersAttached->toBe(1);
    });

    it('returns empty stats for a broker group with no Salesforce accounts', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(accountQueryResponse([]), 200),
        ]);

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect($stats)
            ->accountsProcessed->toBe(0)
            ->organisationsUpdated->toBe(0)
            ->organisationsUnmatched->toBe(0);
    });

    it('still iterates contacts when the organisation metadata write was skipped for freshness', function () {
        $organisation = seedOrganisation('SF_ACCOUNT_ORG_NEWER_CONTACTS_PROCEED');
        $organisation->forceFill(['updated_at' => Date::parse('2026-01-01T00:00:00Z')])->saveQuietly();

        seedIndividual('SF_CONTACT_TEST');

        fakeSingleAccount(
            accountOverrides: [
                'Id' => 'SF_ACCOUNT_ORG_NEWER_CONTACTS_PROCEED',
                'LastModifiedDate' => '2025-06-01T00:00:00.000+0000',
            ],
            contactRecords: [contactRecord($this->brokerGroup, $this->owner)],
        );

        $stats = app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        expect($stats)
            ->organisationsSkippedNewer->toBe(1)
            ->organisationsUpdated->toBe(0)
            ->contactsProcessed->toBe(1)
            ->individualsUpdated->toBe(1)
            ->introducerUsersAttached->toBe(1);
    });

    it('issues exactly one organisations and one individuals SELECT regardless of account/contact count', function () {
        // Three accounts, each with two contacts — exercises the worst case
        // for the previous N+1 (would have produced 3 organisations SELECTs and
        // 6 individuals SELECTs).
        seedOrganisation('SF_QC_ACCT_A');
        seedOrganisation('SF_QC_ACCT_B');
        seedOrganisation('SF_QC_ACCT_C');

        seedIndividual('SF_QC_CONTACT_1');
        seedIndividual('SF_QC_CONTACT_2');

        $contactsResponse = contactsPayload([
            contactRecord($this->brokerGroup, $this->owner, ['Contact' => ['Id' => 'SF_QC_CONTACT_1']]),
            contactRecord($this->brokerGroup, $this->owner, ['Contact' => ['Id' => 'SF_QC_CONTACT_2']]),
        ]);

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(accountQueryResponse([
                accountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_QC_ACCT_A']),
                accountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_QC_ACCT_B']),
                accountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_QC_ACCT_C']),
            ]), 200),
            MockResponse::make($contactsResponse, 200),
            MockResponse::make($contactsResponse, 200),
            MockResponse::make($contactsResponse, 200),
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        app(SyncIntroducerFromSalesforceAccount::class)->__invoke((string) $this->brokerGroup->id, commit: true);

        $log = DB::getQueryLog();
        DB::disableQueryLog();

        // Count broker-group-scoped lookups (the ones with owning_broker_group_id in
        // the WHERE clause). These are the lookup queries we must do exactly once,
        // regardless of how many Accounts/Contacts the SF mock returns. Single-row
        // re-fetches by id (e.g. activity-log observers refreshing after each UPDATE)
        // are unavoidable per write, so we don't count those here.
        $brokerGroupScopedSelectsFrom = fn (string $table) => collect($log)
            ->filter(fn (array $entry) => str_starts_with(ltrim($entry['query']), 'select')
                && str_contains($entry['query'], "from `{$table}`")
                && str_contains($entry['query'], 'owning_broker_group_id'))
            ->count();

        expect($brokerGroupScopedSelectsFrom('organisations'))->toBe(1)
            ->and($brokerGroupScopedSelectsFrom('individuals'))->toBe(1);
    });
});
