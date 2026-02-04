<?php

declare(strict_types=1);

use App\Enums\Applications\ClosedReason;
use App\Enums\Crm;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\UpdateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm');

it('syncs application information to a single opportunity without referrer group', function () {
    $updateRequestData = null;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")) {
                return MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                    ],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
        UpdateRecord::class => function ($request) use (&$updateRequestData) {
            $updateRequestData = $request->getRequest()->body()->all();

            return MockResponse::make(['success' => true]);
        },
    ]);

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => Date::create('2024-02-28'),
        'approval_date' => Date::create('2024-04-19'),
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->save();

    $application->group->forceFill([
        'id' => 420,
        'crm' => Crm::NodifiCRM,
    ])->save();

    SyncApplicationToNodifiCrm::dispatch($application);

    // Assert the correct opportunity data was sent
    expect($updateRequestData)->toBe([
        'Lender__c' => 'ANZ',
        'Amount' => 6673.23, // actual_broker_commission_inc_gst + actual_broker_fee
        'NetAmountFinanced__c' => 66419.0, // factory default from LoanFactory consumerIndividual
        'StageName' => 'Draft', // application status
        'SubStage__c' => 'Active', // ApplicationStage::active() maps to SubStage::Active
        'ClosedLostReason__c' => null,
        'SettlementDate__c' => '2024-02-28',
        'LoanTerm__c' => 72,
        'BalloonAmount__c' => 999.99,
        'ApprovalDate__c' => '2024-04-19',
        'PartnerSplit__c' => 39000.0, // factory default from LoanFactory consumerIndividual
    ]);
});

it('only syncs to NodifiCRM', function (Crm $crm, bool $sync) {
    Bus::fake();

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_lender_id' => $lender->id,
    ])->save();

    $application->group->crm = $crm;
    $application->group->save();

    $application->update(['status' => ApplicationStatus::approved()]);

    $sync ? Bus::assertDispatched(SyncApplicationToNodifiCrm::class) : Bus::assertNotDispatched(SyncApplicationToNodifiCrm::class);
})->with(function () {
    yield [
        'crm' => Crm::MyCRM,
        'sync' => false,
    ];

    yield [
        'crm' => Crm::NodifiCRM,
        'sync' => true,
    ];
});

it('syncs application information to an opportunity with no settlement date', function () {
    $updateRequestData = null;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")) {
                return MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                    ],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
        UpdateRecord::class => function ($request) use (&$updateRequestData) {
            $updateRequestData = $request->getRequest()->body()->all();

            return MockResponse::make(['success' => true]);
        },
    ]);

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => null,
        'approval_date' => Date::create('2024-04-19'),
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 60,
        'actual_balloon' => null,
    ])->save();

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    SyncApplicationToNodifiCrm::dispatch($application);

    // Assert the correct opportunity data was sent with null settlement date
    expect($updateRequestData)->toBe([
        'Lender__c' => 'ANZ',
        'Amount' => 6673.23, // actual_broker_commission_inc_gst + actual_broker_fee
        'NetAmountFinanced__c' => 66419.0, // factory default from LoanFactory consumerIndividual
        'StageName' => 'Draft',
        'SubStage__c' => 'Active', // ApplicationStage::active() maps to SubStage::Active
        'ClosedLostReason__c' => null,
        'SettlementDate__c' => null, // no settlement date
        'LoanTerm__c' => 60,
        'BalloonAmount__c' => null, // null balloon
        'ApprovalDate__c' => '2024-04-19',
        'PartnerSplit__c' => 39000.0, // factory default
    ]);
});

it('handles when no opportunity is not found', function () {
    Log::shouldReceive('info')->with('No opportunities with an application id (25) could be found.')->once();

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")) {
                return MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
    ]);

    $application = Application::factory()->consumerIndividual()->createQuietly([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
    ]);

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('throws an error when more then two opportunity are found', function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")) {
                return MockResponse::make([
                    'totalSize' => 3,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385784',
                            ],
                            'Id' => '7385784',
                            'BrokerGroupID__c' => '520',
                        ],
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385785',
                            ],
                            'Id' => '7385785',
                            'BrokerGroupID__c' => '620',
                        ],
                    ],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
    ]);

    $application = Application::factory()->consumerIndividual()->createQuietly([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
    ]);

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
})->throws(RuntimeException::class, 'More than 2 opportunities with an application id (25) were found.');

it('maps a stage to valid substages', function (
    ApplicationStatus $status,
    ApplicationStage $stage,
    string $salesforceStatus,
    string $salesforceStage,
) {
    $updateRequestData = null;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();
            $query = $request->query()->get('q', '');

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")) {
                return MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                    ],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
        UpdateRecord::class => function ($request) use (&$updateRequestData) {
            $updateRequestData = $request->getRequest()->body()->all();

            return MockResponse::make(['success' => true]);
        },
    ]);

    $lender = Lender::firstWhere('slug', 'anz');

    // Needs to be created quietly because otherwise, the Job will fire early.
    $application = Application::factory()->consumerIndividual()->createQuietly([
        'id' => 25,
        'group_id' => Group::factory()->nodifiCrm()->create(),
        'status' => $status,
        'stage' => $stage,
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->saveQuietly();

    SyncApplicationToNodifiCrm::dispatch($application);

    // Assert the correct stage mapping was applied
    expect($updateRequestData['StageName'])->toBe($salesforceStatus);
    expect($updateRequestData['SubStage__c'])->toBe($salesforceStage);

    // Also verify other expected fields are present
    expect($updateRequestData)->toHaveKeys([
        'Lender__c', 'Amount', 'NetAmountFinanced__c', 'StageName', 'SubStage__c',
        'SettlementDate__c', 'LoanTerm__c', 'BalloonAmount__c', 'ApprovalDate__c', 'PartnerSplit__c',
    ]);
})->with([
    'Closed Won' => [
        fn () => ApplicationStatus::closedWon(),
        fn () => ApplicationStage::won(),
        'Closed - Won',
        'Closed Won',
    ],
    'Committed' => [
        fn () => ApplicationStatus::committed(),
        fn () => ApplicationStage::committedReworkRequired(),
        'Committed',
        'Settlement Rework Required',
    ],
    'Submission To Target Failed' => [
        fn () => ApplicationStatus::review(),
        fn () => ApplicationStage::submissionToTargetFailed(),
        'Review',
        'Lender Submission Failed',
    ],
    'Final Modifications - Approved' => [
        fn () => ApplicationStatus::approved(),
        fn () => ApplicationStage::finalModificationsApproved(),
        'Approved',
        'Final Approval',
    ],
    'Final Modifications - WOAA' => [
        fn () => ApplicationStatus::approved(),
        fn () => ApplicationStage::finalModificationsWOAA(),
        'Approved',
        'Resubmitted for Approval',
    ],
    'Final Modifications - RFS' => [
        fn () => ApplicationStatus::approved(),
        fn () => ApplicationStage::finalModificationsRFS(),
        'Approved',
        'Resubmission Requested',
    ],
    'With Sourcing Agent' => [
        fn () => ApplicationStatus::approved(),
        fn () => ApplicationStage::withSourcingAgent(),
        'Approved',
        'With Sourcing Agent',
    ],
]);

it('syncs the co-pilot relevant application data into NodifiCRM when referred by matches opportunity ID', function () {
    $updateRequestData = null;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '885042140821524480'")) {
                return MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                    ],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
        UpdateRecord::class => function ($request) use (&$updateRequestData) {
            $updateRequestData = $request->getRequest()->body()->all();

            return MockResponse::make(['success' => true]);
        },
    ]);

    $coPilotHub = ReferralHub::factory()
        ->open()
        ->supportsCoPilots()
        ->withLoanType(ReferralHubLoanType::CommercialAsset)
        ->withLoanType(ReferralHubLoanType::BusinessFunding)
        ->for(Group::factory()
            ->nodifiCrm()
            ->withGroupAppManager()
            ->create())
        ->create([
            'name' => 'LMGAF Co-Pilot',
        ]);

    $coPilotHub->group->groupAppManagers()->first()?->update([
        'first_name' => 'Ruben',
        'last_name' => 'Quinn',
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::NodifiCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->review()
        ->withLoan([
            'finance_for_business_purposes' => 'Yes',
            'actual_required_loan_amount' => 10_000,
            'actual_total_amount_financed' => 10_000,
            'actual_balloon' => 5_000,
            'actual_term_months' => 12,
            'actual_broker_commission_inc_gst' => 3_000,
        ])->createQuietly([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $introducer->id,
            'group_id' => $introducer->default_group_id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $coPilotHub->id,
        ]);

    $lender = Lender::firstWhere('slug', 'cba');

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->saveQuietly();

    $application->assisterSubmissions()->save(
        AssisterSubmission::factory()
            ->active()
            ->withExternalData()
            ->make([
                'external_reference' => 'levin-id',
            ])
    );

    SyncApplicationToNodifiCrm::dispatch($application->refresh());

    // Assert that co-pilot data was sent to the matching referrer group opportunity
    expect($updateRequestData)->toBe([
        'CoPilotActive__c' => true,
        'ReferralHubOwner__c' => 'Ruben Quinn',
        'ReferralHubName__c' => 'LMGAF Co-Pilot',
        'BrokerGroupID__c' => '420',
        'StageName' => 'Submitted', // Review status maps to Submitted in CoPilotStatus
        'EnquiryNumber__c' => 'levin-id',
        'Lender__c' => 'Commonwealth Bank',
        'Amount' => 6673.23,
        'NetAmountFinanced__c' => 10000.0,
        'SettlementDate__c' => null,
        'LoanTerm__c' => 72,
        'BalloonAmount__c' => 999.99,
        'ApprovalDate__c' => null,
    ]);
});

it('syncs a co-pilot application into NodifiCRM when both referrer and hub opportunity exists', function () {
    $updateCount = 0;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            return MockResponse::make(match (true) {
                str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '885042140821524480'") => [
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385784',
                            ],
                            'Id' => '7385784',
                            'BrokerGroupID__c' => '520',
                        ],
                    ],
                ],
                default => [
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ],
            });
        },
        UpdateRecord::class => function (PendingRequest $request) use (&$updateCount) {
            $updateCount++;

            $expectedData = match ($request->getRequest()->resolveEndpoint()) {
                'sobjects/Opportunity/7385783' => [
                    'CoPilotActive__c' => true,
                    'ReferralHubOwner__c' => 'Ruben Quinn',
                    'ReferralHubName__c' => 'LMGAF Co-Pilot',
                    'BrokerGroupID__c' => '420',
                    'StageName' => 'Submitted',
                    'EnquiryNumber__c' => 'levin-id',
                    'Lender__c' => 'Commonwealth Bank',
                    'Amount' => 6_673.23,
                    'NetAmountFinanced__c' => 10_000.0,
                    'SettlementDate__c' => null,
                    'LoanTerm__c' => 72,
                    'BalloonAmount__c' => 999.99,
                    'ApprovalDate__c' => null,
                ],
                'sobjects/Opportunity/7385784' => [
                    'Lender__c' => 'Commonwealth Bank',
                    'Amount' => 6_673.23,
                    'NetAmountFinanced__c' => 10_000.0,
                    'StageName' => 'Review',
                    'SubStage__c' => 'Active',
                    'ClosedLostReason__c' => null,
                    'SettlementDate__c' => null,
                    'LoanTerm__c' => 72,
                    'BalloonAmount__c' => 999.99,
                    'ApprovalDate__c' => null,
                    'PartnerSplit__c' => 0.0,
                ],
                default => throw new Exception("Unexpected opportunity ID: {$request->id}")
            };

            expect($request->getRequest()->body()->all())->toBe($expectedData);

            return MockResponse::make([
                'success' => true,
            ]);
        },
    ]);

    $coPilotHub = ReferralHub::factory()
        ->open()
        ->supportsCoPilots()
        ->withLoanType(ReferralHubLoanType::CommercialAsset)
        ->withLoanType(ReferralHubLoanType::BusinessFunding)
        ->for(Group::factory()
            ->nodifiCrm()
            ->withGroupAppManager()
            ->create(['id' => 520]))
        ->create([
            'name' => 'LMGAF Co-Pilot',
        ]);

    $coPilotHub->group->groupAppManagers()->first()?->update([
        'first_name' => 'Ruben',
        'last_name' => 'Quinn',
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::NodifiCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->review()
        ->withLoan([
            'finance_for_business_purposes' => 'Yes',
            'actual_required_loan_amount' => 10_000,
            'actual_total_amount_financed' => 10_000,
            'actual_balloon' => 5_000,
            'actual_term_months' => 12,
            'actual_broker_commission_inc_gst' => 3_000,
        ])->createQuietly([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $introducer->id,
            'group_id' => $introducer->default_group_id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $coPilotHub->id,
        ]);

    $lender = Lender::firstWhere('slug', 'cba');

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->saveQuietly();

    $application->assisterSubmissions()->save(
        AssisterSubmission::factory()
            ->active()
            ->withExternalData()
            ->make([
                'external_reference' => 'levin-id',
            ])
    );

    SyncApplicationToNodifiCrm::dispatch($application->refresh());

    expect($updateCount)->toBe(2);
});

it('syncs closed lost reason', function () {
    $updateRequestData = null;

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            if (str_contains($query, "SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")) {
                return MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Opportunity',
                                'url' => '/services/data/v61.0/sobjects/Opportunity/7385783',
                            ],
                            'Id' => '7385783',
                            'BrokerGroupID__c' => '420',
                        ],
                    ],
                ]);
            }

            return MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 404);
        },
        UpdateRecord::class => function ($request) use (&$updateRequestData) {
            $updateRequestData = $request->getRequest()->body()->all();

            return MockResponse::make(['success' => true]);
        },
    ]);

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => Date::create('2024-02-28'),
        'approval_date' => Date::create('2024-04-19'),
        'closed_reason' => ClosedReason::LostToCash,
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => Lender::firstWhere('slug', 'anz')?->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->save();

    $application->group->forceFill([
        'id' => 420,
        'crm' => Crm::NodifiCRM,
    ])->save();

    SyncApplicationToNodifiCrm::dispatch($application);

    // Assert the correct opportunity data was sent
    expect($updateRequestData)->toMatchArray([
        'ClosedLostReason__c' => ClosedReason::LostToCash->value,
    ]);
});
