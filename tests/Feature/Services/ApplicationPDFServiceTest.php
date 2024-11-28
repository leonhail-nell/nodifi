<?php

declare(strict_types=1);

use App\Data\ApplicationPDF\FundingPosition\FeesAndInsuranceData;
use App\Data\ApplicationPDF\FundingPosition\RequirementData;
use App\Data\ApplicationPDF\LoanSpecificDetailsData;
use App\Enums\LenderSlug;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\HtmlString;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AppPDF::class,
)->group('Services');

describe(AppPDF::class, function () {
    it('should only include fields starts with living', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();

        $appPDFResult = self::getExpenses($application->expenses);

        expect($appPDFResult)->toBe([
            [
                [
                    'Type' => 'Living Child Care Fees',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Education',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Family Maintenance',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Food And Clothing',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Insurance',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Lifestyle',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Other Living Expenses',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Transport',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living TV And Communications',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Utilities And Rates',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
            ],
            '$1,000',
        ]);
    });

    it('includes drivers license details', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->primaryApplicant()->update([
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_expiry' => Date::parse('2023-12-31'),
            'drivers_licence_number' => 'AB1234',
            'drivers_licence_card_number' => '10293847',
        ]);

        $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name());

        expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence State'])->toBe('South Australia');
        expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Number'])->toBe('AB1234');
        expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Card Number'])->toBe('10293847');
        expect($appPDFResult['Detailed Information']['Identification']['Drivers Licence Expiry'])->toBe('31 Dec 2023');
    });

    it('includes medicare details', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->primaryApplicant()->update([
            'medicare_number' => '1029384756',
            'medicare_expiry' => today()->endOfYear(),
            'medicare_colour_of_card' => MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
        ]);

        $appPDFResult = self::getRoleData($application->primaryApplicant(), $application->primaryApplicant()->name());

        expect($appPDFResult['Detailed Information']['Identification']['Medicare Number'])->toBe('1029384756');
        expect($appPDFResult['Detailed Information']['Identification']['Medicare Position On Card'])->toBe(1);
    });

    it('correctly computes expenses based on frequency', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->primaryApplicant()->update([
            'medicare_number' => '1029384756',
            'medicare_expiry' => today()->endOfYear(),
            'medicare_colour_of_card' => MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
        ]);

        $application->expenses()->delete();

        $expenses = $application->expenses()->saveMany([
            Expense::factory()->renterAgent()->create([
                'payment_frequency' => (string) Frequency::fortnightly(),
                'payment_amount' => 800,
            ]),
            Expense::factory()->livingExpenses()->create([
                'payment_frequency' => (string) Frequency::monthly(),
                'payment_amount' => 1010,
                'living_food_and_clothing' => 100,
                'living_transport' => 100,
                'living_utilities_and_rates' => 100,
                'living_lifestyle' => 100,
                'living_tv_and_communications' => 100,
                'living_child_care_fees' => 100,
                'living_family_maintenance' => 100,
                'living_insurance' => 100,
                'living_education' => 110,
                'living_other_living_expenses' => 100,
            ]),
        ]);

        $appPDFResult = self::getExpenses($application->expenses);

        expect($appPDFResult[0])
            ->toContain([
                'Type' => 'Renter - Agent',
                'Owners' => '',
                'Amount' => '$1,733',
            ]);

        expect($appPDFResult[1])->toBe('$2,743');
    });

    it('correctly pull out loan actual fields data', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->loan->update([
            'kind_id' => (string) LoanKind::individual(),
            'loan_type' => (string) LoanType::assetFinance(),
            'actual_required_loan_amount' => '45000',
            'actual_term_months' => '60',
            'sale_type' => (string) SaleType::dealer(),
            'actual_payment_frequency' => 'Monthly',
            'actual_payment_terms' => 'In Arrears',
            'actual_monthly_payments' => '12345',
            'actual_balloon' => '10000',
        ]);

        $appPDFResult = self::getLoanData($application);

        expect($appPDFResult)
            ->toEqualCanonicalizing([
                'Kind' => 'Individual',
                'Loan Type' => 'Asset Finance',
                'Required Loan Amount' => '$45,000',
                'Requested Loan Term' => '60 Months',
                'Vendor Type' => 'Dealer',
                'Requested Payment Frequency' => 'Monthly',
                'Payment Terms' => 'In Arrears',
                'Budget Payment Amount' => '$12,345',
                'Balloon' => '$10,000',
            ]);
    });

    it('correctly display loan specific details', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();
        $application->loan->update([
            'kind_id' => (string) LoanKind::individual(),
            'loan_type' => (string) LoanType::assetFinance(),
            'other_lender_name' => 'Other Lender',
            'actual_lender_reference' => '#12345',
            'finance_for_business_purposes' => 'No',
            'actual_term_months' => '60',
            'actual_balloon' => '10000',
            'actual_customer_rate' => '12.50',
            'actual_base_rate' => '3.50',
            'actual_broker_commission_inc_gst' => '45000',
            'actual_payment_frequency' => 'Monthly',
            'actual_payment_terms' => 'In Arrears',
            'actual_account_fee' => '45000',
            'actual_monthly_payments' => '12345',
            'submission_comments' => 'This is a lorem ipsum generated text for sample application submission.',
        ]);

        $application->loan->actualLender()->associate(Lender::firstWhere('slug', LenderSlug::NowFinance->value))->save();

        $result = LoanSpecificDetailsData::fromLoan($application->loan)->toArray();

        expect($result)
            ->lender->toBe('Now Finance')
            ->otherLenderName->toBe('Other Lender')
            ->loanReference->toBe('#12345')
            ->financeForBusinessPurpose->toBe('No')
            ->loanType->toBe('Consumer Asset')
            ->loanTerm->toBe(60)
            ->balloon->toBe('$10,000.00')
            ->loanRate->toBe(12.5)
            ->baseRate->toBe(3.5)
            ->brokerageIncGst->toBe('$45,000.00')
            ->paymentFrequency->toBe('Monthly')
            ->paymentTerms->toBe('In Arrears')
            ->monthlyAccountKeepingFee->toBe('$45,000.00')
            ->monthlyRepayment->toBe('$12,345.00')
            ->lenderNotes->toBeInstanceOf(HtmlString::class)
            ->lenderNotes->toHtml()->toBe('This is a lorem ipsum generated text for sample application submission.');
    });

    it('correctly display funding requirements', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update([
            'sale_type' => (string) SaleType::dealer(),
            'sum_purchase_price' => 0,
            'actual_required_loan_amount' => 52000,
        ]);

        $application->purchases->first()->update([
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 10000,
            'purchase_price' => 35000,
        ]);

        $result = RequirementData::fromLoan($application->loan)->toArray();

        expect($result)
            ->saleType->toBe('Dealer')
            ->purchasePrice->toBe('$35,000.00')
            ->deposit->toBe('$10,000.00')
            ->tradeInAmount->toBe('$15,000.00')
            ->payoutAmount->toBe('$10,000.00')
            ->requiredLoanAmount->toBe('$52,000.00');
    });

    it('correctly display funding requirements with multiple purchases', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update([
            'sale_type' => (string) SaleType::dealer(),
            'sum_purchase_price' => 0,
            'actual_required_loan_amount' => 52000,
        ]);

        $application->purchases->first()->update([
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 10000,
            'purchase_price' => 35000,
        ]);

        $application->purchases()->save(Purchase::factory()->motorVehicle()->make([
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 10000,
            'purchase_price' => 35000,
        ]));

        $result = RequirementData::fromLoan($application->loan)->toArray();

        expect($result)
            ->saleType->toBe('Dealer')
            ->purchasePrice->toBe('$70,000.00')
            ->deposit->toBe('$20,000.00')
            ->tradeInAmount->toBe('$30,000.00')
            ->payoutAmount->toBe('$20,000.00')
            ->requiredLoanAmount->toBe('$52,000.00');
    });

    it('correctly display funding fees and insurance', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update([
            'actual_bank_fees' => 1234,
            'bank_fees_financed' => 1,
            'actual_risk_fee' => 150,
            'risk_fee_financed' => 0,
            'actual_ppsr_fee' => 750,
            'ppsr_fee_financed' => 1,
            'actual_other_bank_fees' => 1254,
            'other_bank_fees_financed' => 1,
            'actual_broker_fee' => 990,
            'origination_fee_financed' => 0,
            'total_bank_fees' => 1150,
            'total_financed_fees' => 0,
            'actual_lender_rebate' => 1200,
            'actual_monthly_payments' => 1500,
        ]);

        $application->purchases->first()->update([
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 10000,
            'purchase_price' => 35000,
        ]);

        $result = FeesAndInsuranceData::fromLoan($application->loan)->toArray();

        expect($result)
            ->establishmentFee->toBe('$1,234.00')
            ->establishmentFeeFinanced->toBe('Yes')
            ->ppsrFee->toBe('$750.00')
            ->ppsrFeeFinanced->toBe('Yes')
            ->riskFee->toBe('$150.00')
            ->originationFee->toBe('$990.00')
            ->originationFeeFinanced->toBe('No')
            ->otherBankFees->toBe('$1,254.00')
            ->otherBankFeesFinanced->toBe('Yes')
            ->lenderRebate->toBe('$1,200.00')
            ->totalBankFees->toBe('$3,388.00')
            ->totalFinancedFees->toBe('$3,238.00')
            ->totalUpfrontFees->toBe('$1,140.00');
    });

    it('will load the business applicant details data correctly', function () {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->commercialEntity()->create();
        $business = $application->primaryBusiness();

        $business->addresses()->save($address = Address::factory()->create());

        $result = self::getRoleData($business->refresh(), $business->name());

        expect($result['Business Details'])
            ->{'Role Type'}->toBe('Company')
            ->{'Business Entity Name'}->toBe($business->business_legal_name)
            ->{'ABN'}->toBe($business->abn_number)
            ->{'ACN'}->toBe($business->acn_number)
            ->{'Date Registered ABN'}->toBe($business->date_registered_abn->format('d M Y'))
            ->{'Date Registered GST'}->toBe($business->date_registered_gst->format('d M Y'))
            ->{'Registered Business Name'}->toBe($business->registered_business_name)
            ->{'Nature of Business'}->toBe($business->nature_of_business)
            ->{'Business Address'}->toBe($address->fullAddress());
    });

    it('correctly display the business structure of multiple businesses under loans parent part', function () {
        $application = Application::factory()->commercialPartnership()->create();
        $business = $application->primaryBusiness();
        $director = $application->people->first();

        $business3 = $application->businesses()->save(
            Business::factory()->commercialCompany()->make()
        );

        AddApplicationPart::make($application)
            ->add($business3)
            ->toLoan()
            ->as(PartKind::specialPurposeVehicle())
            ->save();

        $person2 = $application->people()->save(
            Person::factory()->make()
        );

        AddApplicationPart::make($application)
            ->add($person2)
            ->to($business3)
            ->as(PartKind::director())
            ->save();

        expect(self::getBusinessStructure($application->parts))->toMatchArray([
            "Applicant - {$business->display_name}" => [
                'Row' => [
                    'Id' => $business->id,
                    'Part' => "Applicant - {$business->display_name}",
                    'Resource' => 'Company',
                ],
                'Children' => [[
                    $director->display_name => [
                        'Row' => [
                            'Id' => $director->id,
                            'Part' => "Director - {$director->display_name}",
                            'Resource' => 'Individual',
                        ]]]]],
        ]);
    });

    it('handles application without income', function () {
        $application = Application::factory()->withBusinesses()->create();

        expect(self::getIncomes($application->businesses->first(), 'Business Test', []))->toBeNull();
    });

    it('correctly display the business structure of single business under loans parent part', function () {
        $application = Application::factory()->withBusinesses()->create();
        $loan = $application->loan()->save(
            Loan::factory()->company()->make()
        );

        $business = $application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->make()
        );

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $person = $application->people()->save(
            Person::factory()->make()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->to($business)
            ->as(PartKind::director())
            ->save();

        expect(self::getBusinessStructure($application->parts))->toMatchArray([
            "Applicant - {$business->display_name}" => [
                'Row' => [
                    'Id' => $business->id,
                    'Part' => "Applicant - {$business->display_name}",
                    'Resource' => 'Company',
                ],
                'Children' => [[
                    $person->display_name => [
                        'Row' => [
                            'Id' => $person->id,
                            'Part' => "Director - {$person->display_name}",
                            'Resource' => 'Individual',
                        ]]]]],
        ]);
    });

    it('omits special purpose vehicle part in business structure', function () {
        $application = Application::factory()->withBusinesses()->create();
        $loan = $application->loan()->save(
            Loan::factory()->company()->make()
        );

        $business = $application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->make()
        );

        AddApplicationPart::make($application)
            ->add($business)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $business2 = $application->businesses()->save(
            Business::factory()->commercialCompany()->make()
        );

        AddApplicationPart::make($application)
            ->add($business2)
            ->toLoan()
            ->as(PartKind::specialPurposeVehicle())
            ->save();

        $person = $application->people()->save(
            Person::factory()->make()
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->to($business)
            ->as(PartKind::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($person)
            ->to($business2)
            ->as(PartKind::director())
            ->save();

        expect(self::getBusinessStructure($application->parts))->toMatchArray([
            "Applicant - {$business->display_name}" => [
                'Row' => [
                    'Id' => $business->id,
                    'Part' => "Applicant - {$business->display_name}",
                    'Resource' => 'Company',
                ],
                'Children' => [[
                    $person->display_name => [
                        'Row' => [
                            'Id' => $person->id,
                            'Part' => "Director - {$person->display_name}",
                            'Resource' => 'Individual',
                        ],
                    ],
                ]]],
        ]);
    });
});
