<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\User;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Mockery\MockInterface;
use Omniphx\Forrest\Exceptions\SalesforceException;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)
    ->group('SalesforceNodifiCrm');

it('syncs application information to an opportunity', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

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
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')->andReturn([])->once();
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
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('only syncs to ultimo crm', function (Crm $crm, bool $sync) {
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
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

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
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')->andReturn([])->once();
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

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('does not throw when creating TRO fails', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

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
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')->andReturn([
            'Id' => '123456',
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/123456')
            ->andThrow(Exception::class);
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
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('does not throw when finding an existing TRO fails', function () {
    Date::setTestNow('2024-08-21');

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
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    $this->mockForrest(function (MockInterface $mock) use ($application) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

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
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')
            ->andThrow(new SalesforceException(
                message: 'Not Found',
                e: new ClientException(
                    message: 'Not Found',
                    request: new \GuzzleHttp\Psr7\Request('GET', 'some-url'),
                    response: new \GuzzleHttp\Psr7\Response(404))
            )
            );

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c', [
            'method' => 'POST',
            'body' => [
                'Actual_Early_Payout_Date__c' => '2030-02-28',
                'Actual_Payout_Amount__c' => null,
                'Applicant_Name__c' => 'Jane Smith',
                'Application_Type__c' => 'Consumer - Individual',
                'Approval_Date__c' => '2024-04-19',
                'Balloon__c' => 999.99,
                'Base_Rate__c' => 6.53,
                'Brokerage_inc_GST__c' => 5673.23,
                'CalculatorModel_Loan_Repayment__c' => '0.00',
                'CalculatorModel_Next_12m_Payments__c' => '0.00',
                'CalculatorModel_Remaining_Loan_Balance__c' => '0.00',
                'CalculatorModel_Structured_Payments__c' => '',
                'Closed_Date__c' => null,
                'COG_Record_ID__c' => '',
                'CreatedById' => null,
                'Customer_Rate__c' => 9.36,
                'Establishment_Fee__c' => 123.0,
                'Establishment_Fee_Financed__c' => 123.0,
                'Finance_for_Business_Purposes__c' => 'No',
                'LastModifiedById' => '',
                'Lender__c' => 'ANZ',
                'TRO_Lender_Rebate_inc_GST__c' => null,
                'Lender_Reference__c' => 'Sample Reference',
                'Loan_Description__c' => '',
                'Loan_Type__c' => 'Asset Finance',
                'Monthly_Account_Fee__c' => null,
                'Monthly_Repayment__c' => '',
                'Nodifi_Group_ID__c' => $application->group->id,
                'Nodifi_GUID__c' => '2F2F8F09-8564-4A76-852C-420036EA8627',
                'Nodifi_Record_ID__c' => '25',
                'Nodifi_User_ID__c' => null,
                'Notes__c' => null,
                'Origination_Fee__c' => '',
                'Origination_Fee_Financed__c' => '1',
                'Other_Bank_Fees__c' => null,
                'Other_Bank_Fees_Financed__c' => '1',
                'OwnerId' => null,
                'Payout_Expiry__c' => null,
                'Payout_Quote__c' => null,
                'PPSR_Fee__c' => null,
                'PPSR_Fee_Financed__c' => '1',
                'Risk_Fee__c' => null,
                'Risk_Fee_Financed__c' => '1',
                'Settlement_Fate__c' => '2024-02-28',
                'Source_Application_ID__c' => '25',
                'Stage__c' => 'Active',
                'Status__c' => 'Draft',
                'Submitted_Date__c' => null,
                'Term__c' => 72,
                'Total_Amount_Financed_ex_Brokerage__c' => '',
                'Name' => '',
                'Updated_at__c' => '2024-08-21',
            ],
        ]);
    });

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('syncs a TRO', function () {
    Date::setTestNow('2024-08-21');

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => Date::create('2024-02-28'),
        'approval_date' => Date::create('2024-04-19'),
        'owner_user_id' => User::factory()->create([
            'id' => 1234,
        ]),
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->save();

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    $this->mockForrest(function (MockInterface $mock) use ($application) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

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
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')->andReturn([])->once();

        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '1234'")->andReturn([
            'records' => [
                [
                    'Id' => '123456',
                ],
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c', [
            'method' => 'POST',
            'body' => [
                'Actual_Early_Payout_Date__c' => '2030-02-28',
                'Actual_Payout_Amount__c' => null,
                'Applicant_Name__c' => 'Jane Smith',
                'Application_Type__c' => 'Consumer - Individual',
                'Approval_Date__c' => '2024-04-19',
                'Balloon__c' => 999.99,
                'Base_Rate__c' => 6.53,
                'Brokerage_inc_GST__c' => 5673.23,
                'CalculatorModel_Loan_Repayment__c' => '0.00',
                'CalculatorModel_Next_12m_Payments__c' => '0.00',
                'CalculatorModel_Remaining_Loan_Balance__c' => '0.00',
                'CalculatorModel_Structured_Payments__c' => '',
                'Closed_Date__c' => null,
                'COG_Record_ID__c' => '',
                'Customer_Rate__c' => 9.36,
                'Establishment_Fee__c' => 123.0,
                'Establishment_Fee_Financed__c' => 123.0,
                'Finance_for_Business_Purposes__c' => false,
                'Lender__c' => 'ANZ',
                'TRO_Lender_Rebate_inc_GST__c' => null,
                'Lender_Reference__c' => 'Sample Reference',
                'Loan_Description__c' => '',
                'Loan_Type__c' => 'Asset Finance',
                'Monthly_Account_Fee__c' => null,
                'Monthly_Repayment__c' => '',
                'Nodifi_Group_ID__c' => $application->group->id,
                'Nodifi_GUID__c' => '2F2F8F09-8564-4A76-852C-420036EA8627',
                'Nodifi_Record_ID__c' => '25',
                'Nodifi_User_ID__c' => '1234',
                'Notes__c' => null,
                'Origination_Fee__c' => '',
                'Origination_Fee_Financed__c' => true,
                'Other_Bank_Fees__c' => null,
                'Other_Bank_Fees_Financed__c' => true,
                'OwnerId' => '123456',
                'Payout_Expiry__c' => null,
                'Payout_Quote__c' => null,
                'PPSR_Fee__c' => null,
                'PPSR_Fee_Financed__c' => true,
                'Risk_Fee__c' => null,
                'Risk_Fee_Financed__c' => true,
                'Settlement_Fate__c' => '2024-02-28',
                'Source_Application_ID__c' => '25',
                'Stage__c' => 'Active',
                'Status__c' => 'Draft',
                'Submitted_Date__c' => null,
                'Term__c' => 72,
                'Total_Amount_Financed_ex_Brokerage__c' => '',
                'Name' => '',
                'Updated_at__c' => '2024-08-21',
            ],
        ])->once();
    });

    SyncApplicationToNodifiCrm::dispatch($application);
});
