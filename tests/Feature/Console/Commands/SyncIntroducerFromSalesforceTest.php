<?php

declare(strict_types=1);

use App\Console\Commands\SyncIntroducerFromSalesforce;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Date;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\artisan;

uses(TenantedTestCase::class)->group('SalesforceNodifiCrm');

beforeEach(function () {
    $this->brokerGroup = Group::factory()->nodifiCrm()->create();

    $this->owner = User::factory()
        ->active()
        ->for($this->brokerGroup, 'defaultGroup')
        ->hasAttached($this->brokerGroup)
        ->create();
});

function cmdAccountPayload(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'Account', 'url' => '/services/data/v51.0/sobjects/Account/SF_CMD_ACCOUNT'],
        'Id' => 'SF_CMD_ACCOUNT_TEST',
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

function cmdAccountQueryResponse(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return [
        'totalSize' => 1,
        'done' => true,
        'records' => [cmdAccountPayload($brokerGroup, $owner, $overrides)],
    ];
}

describe(SyncIntroducerFromSalesforce::class, function () {
    it('updates an existing organisation when commit is passed', function () {
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_CMD_VALID')
            ->company()
            ->create(['introducer_primary_email' => null]);
        $organisation->forceFill(['updated_at' => Date::parse('2020-01-01T00:00:00Z')])->saveQuietly();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(cmdAccountQueryResponse($this->brokerGroup, $this->owner, [
                'Id' => 'SF_CMD_VALID',
                'Accounts_Email__c' => 'landed@example.test',
            ]), 200),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => (string) $this->brokerGroup->id, '--commit' => true])
            ->expectsOutputToContain("Syncing introducer data for broker group {$this->brokerGroup->id}")
            ->expectsOutputToContain('Accounts > Organisations')
            ->expectsOutputToContain('Contacts > Individuals')
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);

        expect($organisation->refresh()->introducer_primary_email)->toBe('landed@example.test');
    });

    it('exits successfully and counts the account as processed when it is not an introducer', function () {
        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_CMD_NOT_INTRO')
            ->company()
            ->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(cmdAccountQueryResponse($this->brokerGroup, $this->owner, [
                'Id' => 'SF_CMD_NOT_INTRO',
                'IsIntroducer__c' => false,
            ]), 200),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => (string) $this->brokerGroup->id, '--commit' => true])
            ->expectsOutputToContain('Accounts > Organisations')
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);
    });

    it('exits successfully with zero accounts when Salesforce returns an empty result', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => (string) $this->brokerGroup->id, '--commit' => true])
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);
    });

    it('exits successfully with no writes when the broker group is not a nodifiCrm group', function () {
        $nonNodifiGroup = Group::factory()->mycrm()->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => (string) $nonNodifiGroup->id, '--commit' => true])
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);
    });

    it('defaults to dry-run mode and makes no database changes', function () {
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_CMD_DRY')
            ->company()
            ->create(['introducer_primary_email' => null]);
        $organisation->forceFill(['updated_at' => Date::parse('2020-01-01T00:00:00Z')])->saveQuietly();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(cmdAccountQueryResponse($this->brokerGroup, $this->owner, [
                'Id' => 'SF_CMD_DRY',
                'Accounts_Email__c' => 'should-not-land@example.test',
            ]), 200),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => (string) $this->brokerGroup->id])
            ->expectsOutputToContain('Dry run')
            ->expectsOutputToContain('Accounts > Organisations')
            ->expectsOutputToContain('This was a dry run')
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);

        expect($organisation->refresh()->introducer_primary_email)->toBeNull();
    });

    it('does not print the dry-run warning when commit is passed', function () {
        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->withExternalId('SF_CMD_COMMIT_NO_WARN')
            ->company()
            ->create();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(cmdAccountQueryResponse($this->brokerGroup, $this->owner, ['Id' => 'SF_CMD_COMMIT_NO_WARN']), 200),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => (string) $this->brokerGroup->id, '--commit' => true])
            ->doesntExpectOutputToContain('Dry run')
            ->doesntExpectOutputToContain('This was a dry run')
            ->assertExitCode(0);
    });
});
