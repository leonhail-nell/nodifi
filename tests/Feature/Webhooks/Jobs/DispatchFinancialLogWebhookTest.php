<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\FinancialLog;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Webhooks\WebhookSubscription;
use App\Nodifi\Enum\Kinds\FinancialLog as FinancialLogKind;
use App\User;
use App\Webhooks\Enums\ReferralType;
use App\Webhooks\Jobs\DispatchFinancialLogWebhook;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;
use Spatie\WebhookServer\CallWebhookJob;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
);

beforeEach(function () {
    Date::setTestNow('2024-01-01 00:00:00');

    Bus::fake([
        CallWebhookJob::class,
    ]);
});

describe(DispatchFinancialLogWebhook::class, function () {
    it('sends spatie webhooks', function (ReferralType $type) {
        $referrerGroup = Group::factory()->create();
        $referrerUser = User::factory()
            ->create([
                'first_name' => 'Referral',
                'last_name' => 'Partner',
                'email' => 'referral@partner.com',
                'default_group_id' => $referrerGroup->id,
            ]);

        $hubGroup = Group::factory()->create();
        $hubUser = User::factory()
            ->create([
                'first_name' => 'Hub',
                'last_name' => 'Worker',
                'email' => 'worker@hub.com',
                'default_group_id' => $hubGroup->id,
            ]);

        /** @var Application $application */
        $application = Application::factory()
            ->create([
                'id' => 1031150455346032640,
                'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
                'owner_user_id' => $hubUser->id,
                'group_id' => $hubGroup->id,
                'referred_by_id' => $referrerUser,
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        // Create the webhook for both the create and update events
        WebhookSubscription::factory()->create([
            'events' => ['financial_log.created', 'financial_log.updated'],
            'group_id' => $hubGroup->id,
        ]);

        $financialLog = $application->financialLogs()->forceCreateQuietly([
            'id' => 1234567891011121314,
            'kind_id' => FinancialLogKind::aggregatorCommission(),
        ]);

        // Mock Salesforce API responses using Saloon
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://nodificrm--uat.sandbox.my.salesforce.com',
                'token_type' => 'Bearer',
                'expires_in' => 3600,
            ]),
            ExecuteQuery::class => function (PendingRequest $request) {
                /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
                $request = $request->getRequest();

                $query = $request->defaultQuery()['q'] ?? null;

                if (str_contains($query, "SELECT Id from Opportunity WHERE NodifiApplication__c = '1031150455346032640'")) {
                    return MockResponse::make([
                        'totalSize' => 1,
                        'done' => true,
                        'records' => [
                            [
                                'attributes' => [
                                    'type' => 'Opportunity',
                                    'url' => '/services/data/v63.0/sobjects/Opportunity/0059200000B4ZbxBAT',
                                ],
                                'Id' => '0059200000B4ZbxBAT',
                            ],
                        ],
                    ]);
                }

                if (str_contains($query, "SELECT Id from FinanceLog__x WHERE Id__c = '1234567891011121314'")) {
                    return MockResponse::make([
                        'totalSize' => 1,
                        'done' => true,
                        'records' => [
                            [
                                'attributes' => [
                                    'type' => 'FinanceLog__x',
                                    'url' => '/services/data/v63.0/sobjects/FinanceLog__x/0059200000B4ZbxCOW',
                                ],
                                'Id' => '0059200000B4ZbxCOW',
                            ],
                        ],
                    ]);
                }

                return MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ], 404);
            },
        ]);

        DispatchFinancialLogWebhook::dispatch($financialLog, $type);

        Bus::assertDispatched(function (CallWebhookJob $job) use ($financialLog, $type) {
            return assertWebhookJob($job, $financialLog, $type->value);
        });
    })->with([
        ReferralType::Created,
        ReferralType::Updated,
    ]);

    it('throws if unable to find salesforce records', function () {
        $referrerGroup = Group::factory()->create();
        $referrerUser = User::factory()
            ->create([
                'first_name' => 'Referral',
                'last_name' => 'Partner',
                'email' => 'referral@partner.com',
                'default_group_id' => $referrerGroup->id,
            ]);

        $hubGroup = Group::factory()->create();
        $hubUser = User::factory()
            ->create([
                'first_name' => 'Hub',
                'last_name' => 'Worker',
                'email' => 'worker@hub.com',
                'default_group_id' => $hubGroup->id,
            ]);

        /** @var Application $application */
        $application = Application::factory()
            ->create([
                'id' => 1031150455346032640,
                'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
                'owner_user_id' => $hubUser->id,
                'group_id' => $hubGroup->id,
                'referred_by_id' => $referrerUser,
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        // Mock Salesforce API to return empty results for FinanceLog query
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://nodificrm--uat.sandbox.my.salesforce.com',
                'token_type' => 'Bearer',
                'expires_in' => 3600,
            ]),
            ExecuteQuery::class => function (PendingRequest $request) {
                /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
                $request = $request->getRequest();

                $query = $request->defaultQuery()['q'] ?? null;

                if (str_contains($query, 'SELECT Id from FinanceLog__x WHERE Id__c = \'1234567891011121314\'')) {
                    return MockResponse::make([
                        'totalSize' => 0,
                        'done' => true,
                        'records' => [],
                    ]);
                }

                return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
            },
        ]);

        WebhookSubscription::factory()->create([
            'events' => ['financial_log.created'],
            'group_id' => $hubGroup->id,
        ]);

        $financialLog = $application->financialLogs()->forceCreateQuietly([
            'id' => 1234567891011121314,
            'kind_id' => FinancialLogKind::aggregatorCommission(),
        ]);

        expect(fn () => DispatchFinancialLogWebhook::dispatch($financialLog, ReferralType::Created))
            ->toThrow(RuntimeException::class, 'Unable to retrieve ID from NodifiCRM query');
    });
});

function assertWebhookJob(CallWebhookJob $job, FinancialLog $financialLog, string $type): true
{
    expect($job->payload)
        ->id->toBeUuid()
        ->and($job->payload)
        ->toMatchArray([
            'resource' => 'financial_log',
            'type' => $type,
            'created_at' => '2024-01-01T00:00:00+00:00',
            'data' => [
                'id' => $financialLog->id,
                'nodificrm_finance_log_id' => '0059200000B4ZbxCOW',
                'nodificrm_opportunity_id' => '0059200000B4ZbxBAT',
            ],
        ]);

    return true;
}
