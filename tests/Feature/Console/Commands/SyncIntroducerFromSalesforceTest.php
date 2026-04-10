<?php

declare(strict_types=1);

use App\Console\Commands\SyncIntroducerFromSalesforce;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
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

/**
 * Build a mock Salesforce Account response for the command tests.
 */
function cmdAccountPayload(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return array_merge([
        'attributes' => ['type' => 'Account', 'url' => '/services/data/v51.0/sobjects/Account/SF_CMD_ACCOUNT'],
        'Id' => 'SF_CMD_ACCOUNT_TEST',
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

describe(SyncIntroducerFromSalesforce::class, function () {
    it('exits successfully and creates an organisation for a valid introducer account', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            GetRecord::class => MockResponse::make(
                cmdAccountPayload($this->brokerGroup, $this->owner, ['Id' => 'SF_CMD_VALID']),
                200
            ),
            ExecuteQuery::class => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['accountId' => 'SF_CMD_VALID'])
            ->expectsOutputToContain('Syncing introducer account SF_CMD_VALID')
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);

        expect(Organisation::where('external_id', 'SF_CMD_VALID')->exists())->toBeTrue();
    });

    it('exits successfully when the account is not an introducer', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            GetRecord::class => MockResponse::make(
                cmdAccountPayload($this->brokerGroup, $this->owner, [
                    'Id' => 'SF_CMD_NOT_INTRO',
                    'IsIntroducer__c' => false,
                ]),
                200
            ),
            ExecuteQuery::class => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['accountId' => 'SF_CMD_NOT_INTRO'])
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);

        // Action skips silently — no organisation is created
        expect(Organisation::where('external_id', 'SF_CMD_NOT_INTRO')->exists())->toBeFalse();
    });

    it('exits with failure when the Salesforce account is not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            GetRecord::class => MockResponse::make(
                ['message' => 'The requested resource does not exist', 'errorCode' => 'NOT_FOUND'],
                404
            ),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['accountId' => 'SF_CMD_MISSING'])
            ->expectsOutputToContain('Failed:')
            ->assertExitCode(1);
    });
});
