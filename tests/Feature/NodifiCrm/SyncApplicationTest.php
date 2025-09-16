<?php

declare(strict_types=1);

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
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)
    ->group('SalesforceNodifiCrm');

it('syncs application information to a single opportunity without referrer group', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")->andReturn([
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

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 6673.23,
                'NetAmountFinanced__c' => 66419.0,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'SettlementDate__c' => '2024-02-28',
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => '2024-04-19',
                'PartnerSplit__c' => 39000.0,
            ],
        ])->once();
    });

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
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")->andReturn([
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

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 6673.23,
                'NetAmountFinanced__c' => 66419.0,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'SettlementDate__c' => null,
                'LoanTerm__c' => 60,
                'BalloonAmount__c' => null,
                'ApprovalDate__c' => '2024-04-19',
                'PartnerSplit__c' => 39000.0,
            ],
        ])->once();
    });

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
});

it('handles when no opportunity is not found', function () {
    Log::shouldReceive('info')->with('No opportunities with an application id (25) could be found.')->once();
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")->andReturn([
            'totalSize' => 0,
            'done' => true,
            'records' => [],
        ]);
    });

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
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")->andReturn([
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
    });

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
    $this->mockForrest(function ($mock) use ($salesforceStatus, $salesforceStage) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '25'")->andReturn([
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

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 6673.23,
                'NetAmountFinanced__c' => 39000.0,
                'StageName' => $salesforceStatus,
                'SubStage__c' => $salesforceStage,
                'SettlementDate__c' => null,
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => null,
                'PartnerSplit__c' => 39000.0,
            ],
        ])->once();
    });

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
]);

it('syncs the co-pilot relevant application data into NodifiCRM when referred by matches opportunity ID', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '885042140821524480'")->andReturn([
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

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'CoPilotActive__c' => true,
                'ReferralHubOwner__c' => 'Ruben Quinn',
                'ReferralHubName__c' => 'LMGAF Co-Pilot',
                'BrokerGroupID__c' => '420',
                'StageName' => 'Submitted',
                'EnquiryNumber__c' => 'levin-id',
                'Lender__c' => 'Commonwealth Bank',
                'Amount' => 6_673.23,
                'NetAmountFinanced__c' => 10_000,
                'SettlementDate__c' => null,
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => null,
            ],
        ])->once();
    });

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
});

it('syncs a co-pilot application into NodifiCRM when both referrer and hub opportunity exists', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('query')->with("SELECT Id, BrokerGroupID__c FROM Opportunity WHERE NodifiApplicationExternalId__c = '885042140821524480'")->andReturn([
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
        ]);

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'CoPilotActive__c' => true,
                'ReferralHubOwner__c' => 'Ruben Quinn',
                'ReferralHubName__c' => 'LMGAF Co-Pilot',
                'BrokerGroupID__c' => '420',
                'StageName' => 'Submitted',
                'EnquiryNumber__c' => 'levin-id',
                'Lender__c' => 'Commonwealth Bank',
                'Amount' => 6_673.23,
                'NetAmountFinanced__c' => 10_000,
                'SettlementDate__c' => null,
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => null,
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('Opportunity/7385784', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'Commonwealth Bank',
                'Amount' => 6_673.23,
                'NetAmountFinanced__c' => 10_000,
                'StageName' => 'Review',
                'SubStage__c' => 'Active',
                'SettlementDate__c' => null,
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => null,
                'PartnerSplit__c' => 0.0,
            ],
        ])->once();
    });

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
});
