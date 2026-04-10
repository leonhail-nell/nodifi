<?php

declare(strict_types=1);

use App\Console\Commands\SyncIntroducerFromSalesforce;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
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
        'NodifiID__c' => 'CMD_GROUP_TEST',
        'AgreementType__c' => 'Private - Paid',
        'Referral_Categories__c' => null,
    ], $overrides);
}

/**
 * Wraps an account payload in a SOQL query response envelope.
 */
function cmdAccountQueryResponse(Group $brokerGroup, User $owner, array $overrides = []): array
{
    return [
        'totalSize' => 1,
        'done' => true,
        'records' => [cmdAccountPayload($brokerGroup, $owner, $overrides)],
    ];
}

describe(SyncIntroducerFromSalesforce::class, function () {
    it('exits successfully and creates an organisation for a valid introducer account', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(cmdAccountQueryResponse($this->brokerGroup, $this->owner, ['Id' => 'SF_CMD_VALID']), 200),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => 'CMD_GROUP_TEST'])
            ->expectsOutputToContain('Syncing introducer for group CMD_GROUP_TEST')
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);

        expect(Organisation::where('external_id', 'SF_CMD_VALID')->exists())->toBeTrue();
    });

    it('exits successfully when the account is not an introducer', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(cmdAccountQueryResponse($this->brokerGroup, $this->owner, [
                'Id' => 'SF_CMD_NOT_INTRO',
                'IsIntroducer__c' => false,
            ]), 200),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => 'CMD_GROUP_TEST'])
            ->expectsOutputToContain('Done.')
            ->assertExitCode(0);

        // Action skips silently — no organisation is created
        expect(Organisation::where('external_id', 'SF_CMD_NOT_INTRO')->exists())->toBeFalse();
    });

    it('exits with failure when the Salesforce account is not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        artisan('app:sync-introducer-from-salesforce', ['groupId' => 'CMD_GROUP_MISSING'])
            ->expectsOutputToContain('Failed:')
            ->assertExitCode(1);
    });
});
