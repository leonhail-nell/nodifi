<?php

declare(strict_types=1);

namespace Tests\Feature\NodifiCrm\Jobs;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Date;
use Exception;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Mockery\MockInterface;
use Omniphx\Forrest\Exceptions\SalesforceException;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksForrest::class)
    ->group('SalesforceNodifiCrm', 'AmortisationCalculator');

describe(SyncTRODataToNodifiCrm::class, function () {
    it('throws when creating TRO fails', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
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

        SyncTRODataToNodifiCrm::dispatch($application);
    })->throws(Exception::class);

    it('does not throw when finding an existing TRO fails', function () {
        Date::setTestNow('2024-08-21');

        $lender = Lender::firstWhere('slug', 'anz');

        $application = Application::factory()->consumerIndividual()->create([
            'id' => 25,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
            'settlement_date' => Date::create('2024-02-28'),
            'approval_date' => Date::create('2024-04-19'),
            'owner_user_id' => User::factory()->create([
                'id' => '1234',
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

        $this->mockNodifiCrm(function (MockInterface $mock) use ($application) {
            $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')
                ->andThrow(new SalesforceException(
                    message: 'Not Found',
                    e: new ClientException(
                        message: 'Not Found',
                        request: new Request('GET', 'some-url'),
                        response: new Response(404))
                )
                )->once();

            $mock->shouldReceive('query')
                ->with("SELECT Id FROM User WHERE NodifiUserId__c = '1234'")
                ->andReturn([
                    'records' => [
                        [
                            'Id' => 'abcdef123456',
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
                    'Establishment_Fee_Financed__c' => true,
                    'Finance_for_Business_Purposes__c' => false,
                    'Lender__c' => 'ANZ',
                    'Lender_Business_Name__c' => 'ANZ Bank Limited',
                    'TRO_Lender_Rebate_inc_GST__c' => null,
                    'Lender_Reference__c' => 'Sample Reference',
                    'Loan_Description__c' => '2019 TESLA MODEL S TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
                    'Loan_Type__c' => 'Asset Finance',
                    'Monthly_Account_Fee__c' => null,
                    'Monthly_Repayment__c' => 29000,
                    'Nodifi_Group_ID__c' => $application->group->id,
                    'Nodifi_GUID__c' => '2F2F8F09-8564-4A76-852C-420036EA8627',
                    'Nodifi_Record_ID__c' => '25',
                    'Nodifi_User_ID__c' => '1234',
                    'Notes__c' => null,
                    'Origination_Fee__c' => 1000,
                    'Origination_Fee_Financed__c' => true,
                    'Other_Bank_Fees__c' => null,
                    'Other_Bank_Fees_Financed__c' => true,
                    'OwnerId' => 'abcdef123456',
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
                    'Total_Amount_Financed_ex_Brokerage__c' => 66419,
                    'Updated_at__c' => '2024-08-21',
                    'Frequency__c' => 'Monthly',
                    'Deposit_Sum__c' => 10000,
                    'Purchase_Price_Sum__c' => 88296,
                    'Trade_In_Sum__c' => 15000,
                    'Trade_Payout_Sum__c' => 2000,
                    'Payment_Terms__c' => 'In Arrears',
                ],
            ])->once();
        });

        SyncTRODataToNodifiCrm::dispatch($application);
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

        $this->mockNodifiCrm(function (MockInterface $mock) use ($application) {
            $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')->andReturn([])->once();

            $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '1234'")->andReturn([
                'records' => [
                    [
                        'Id' => 'abcdef123456',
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
                    'Establishment_Fee_Financed__c' => true,
                    'Finance_for_Business_Purposes__c' => false,
                    'Lender__c' => 'ANZ',
                    'Lender_Business_Name__c' => 'ANZ Bank Limited',
                    'TRO_Lender_Rebate_inc_GST__c' => null,
                    'Lender_Reference__c' => 'Sample Reference',
                    'Loan_Description__c' => '2019 TESLA MODEL S TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
                    'Loan_Type__c' => 'Asset Finance',
                    'Monthly_Account_Fee__c' => null,
                    'Monthly_Repayment__c' => 29000,
                    'Nodifi_Group_ID__c' => $application->group->id,
                    'Nodifi_GUID__c' => '2F2F8F09-8564-4A76-852C-420036EA8627',
                    'Nodifi_Record_ID__c' => '25',
                    'Nodifi_User_ID__c' => '1234',
                    'Notes__c' => null,
                    'Origination_Fee__c' => 1000,
                    'Origination_Fee_Financed__c' => true,
                    'Other_Bank_Fees__c' => null,
                    'Other_Bank_Fees_Financed__c' => true,
                    'OwnerId' => 'abcdef123456',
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
                    'Total_Amount_Financed_ex_Brokerage__c' => 66419,
                    'Updated_at__c' => '2024-08-21',
                    'Frequency__c' => 'Monthly',
                    'Deposit_Sum__c' => 10000,
                    'Purchase_Price_Sum__c' => 88296,
                    'Trade_In_Sum__c' => 15000,
                    'Trade_Payout_Sum__c' => 2000,
                    'Payment_Terms__c' => 'In Arrears',
                ],
            ])->once();
        });

        SyncTRODataToNodifiCrm::dispatch($application);
    });

    it('handles when a calculator is missing a schedule', function () {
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

        // When the 'term'/'schedule' is more than the now() - estimatedSettlementDate the amortisation report explodes.
        // For example in the below the term is 28 months, and the estimatedSettlementDate is 2021-04-05, which is
        // more than 28 months prior to 2024-08-21 (the date set in this test).
        $application->calculators()->create([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => AmortisationFormData::fromArray([
                'name' => 'B & C Plant Hire Pty. Ltd',
                'term' => '28',
                'type' => 'chattel-mortgage-ssa',
                'balloon' => [
                    'amount' => '0',
                    'method' => '$',
                    'percentage' => '0',
                ],
                'brokerage' => [
                    'amount' => '592.87',
                    'method' => '$',
                    'percentage' => '0',
                ],
                'isCarLoan' => false,
                'itcApplies' => false,
                'lctApplies' => false,
                'loanReason' => '',
                'monthlyFee' => '0',
                'cashDeposit' => '0',
                'isGstExempt' => false,
                'upfrontFees' => '0.00',
                'financedFees' => '474',
                'paymentTerms' => 'In Advance',
                'payoutAmount' => '0',
                'fuelEfficient' => false,
                'gstFreeAmount' => '0',
                'tradeInAmount' => '0',
                'wholesaleRate' => '6.206',
                'purchaseAmount' => '14347.63',
                'paymentFrequency' => 'Structured',
                'structuredPayments' => [
                    [
                        'date' => '2020-02-05',
                        'period' => 15,
                        'paymentAmount' => '0',
                        'plusRegularPayment' => false,
                    ],
                    [
                        'date' => '2020-03-05',
                        'period' => 16,
                        'paymentAmount' => '0',
                        'plusRegularPayment' => false,
                    ],
                    [
                        'date' => '2020-04-05',
                        'period' => 17,
                        'paymentAmount' => '0',
                        'plusRegularPayment' => false,
                    ],
                    [
                        'date' => '2020-05-05',
                        'period' => 18,
                        'paymentAmount' => '0',
                        'plusRegularPayment' => false,
                    ],
                ],
                'purchaseAmountExGst' => '13043.3',
                'estimatedSettlementDate' => '2021-04-05',
            ]),
        ]);

        $this->mockNodifiCrm(function (MockInterface $mock) use ($application) {
            $mock->shouldReceive('sobjects')->with('TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/25')->andReturn([])->once();

            $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '1234'")->andReturn([
                'records' => [
                    [
                        'Id' => 'abcdef123456',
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
                    'CalculatorModel_Loan_Repayment__c' => 686.72,
                    'CalculatorModel_Next_12m_Payments__c' => '0.00',
                    'CalculatorModel_Remaining_Loan_Balance__c' => '0.00',
                    'CalculatorModel_Structured_Payments__c' => '',
                    'Closed_Date__c' => null,
                    'COG_Record_ID__c' => '',
                    'Customer_Rate__c' => 9.36,
                    'Establishment_Fee__c' => 123.0,
                    'Establishment_Fee_Financed__c' => true,
                    'Finance_for_Business_Purposes__c' => false,
                    'Lender__c' => 'ANZ',
                    'Lender_Business_Name__c' => 'ANZ Bank Limited',
                    'TRO_Lender_Rebate_inc_GST__c' => null,
                    'Lender_Reference__c' => 'Sample Reference',
                    'Loan_Description__c' => '2019 TESLA MODEL S TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
                    'Loan_Type__c' => 'Asset Finance',
                    'Monthly_Account_Fee__c' => null,
                    'Monthly_Repayment__c' => 29000,
                    'Nodifi_Group_ID__c' => $application->group->id,
                    'Nodifi_GUID__c' => '2F2F8F09-8564-4A76-852C-420036EA8627',
                    'Nodifi_Record_ID__c' => '25',
                    'Nodifi_User_ID__c' => '1234',
                    'Notes__c' => null,
                    'Origination_Fee__c' => 1000,
                    'Origination_Fee_Financed__c' => true,
                    'Other_Bank_Fees__c' => null,
                    'Other_Bank_Fees_Financed__c' => true,
                    'OwnerId' => 'abcdef123456',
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
                    'Total_Amount_Financed_ex_Brokerage__c' => 66419,
                    'Updated_at__c' => '2024-08-21',
                    'Frequency__c' => 'Monthly',
                    'Deposit_Sum__c' => 10000,
                    'Purchase_Price_Sum__c' => 88296,
                    'Trade_In_Sum__c' => 15000,
                    'Trade_Payout_Sum__c' => 2000,
                    'Payment_Terms__c' => 'In Arrears',
                ],
            ])->once();
        });

        SyncTRODataToNodifiCrm::dispatch($application);
    });
})->skip();
