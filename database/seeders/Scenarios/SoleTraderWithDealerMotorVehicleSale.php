<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\Frequency;

/**
 * This scenario is based on Westpac application A20230517.404533
 *
 * @link https://test.driveonline.westpac.com.au
 * @link https://app.clickup.com/36826178/v/e/133v22-84522
 */
class SoleTraderWithDealerMotorVehicleSale extends SubmissionScenarioSeeder
{
    protected function createLoan(): Models\Loan
    {
        return $this->application->loan()->save(
            Models\Loan::make()->forceFill([
                'kind_id' => (string) Kinds\Loan::company(),
                'loan_type' => (string) Values\LoanType::assetFinance(),
                'sale_type' => (string) Values\SaleType::dealer(),
                'finance_for_business_purposes' => 'Yes',
                'actual_term_months' => 60,
                'customer_discount_rate' => 11.70751209,
                'actual_writing_rate' => 10,
                'actual_broker_commission_inc_gst' => 4020,
                'actual_payment_frequency' => Frequency::monthly(),
                'actual_required_loan_amount' => 100_500,
                'actual_bank_fees' => 450,
                'actual_monthly_payments' => 2220.74,
                'actual_payment_frequency' => Frequency::monthly(),
                'actual_term_months' => 60,
                'actual_payment_terms' => Values\PaymentTerm::inArrears()->value,
            ])
        );
    }

    protected function createPurchases(): void
    {
        $this->application->purchases()->save(
            Models\Purchase::make()->forceFill([
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'description' => '2000 Alfa Romeo Spider',
                'vendor_name' => 'Sample Supplier Pty Ltd',
                'year_of_manufacture' => '2000',
                'make' => 'Alfa Romeo',
                'model' => 'Spider',
                'variant' => null,
                'condition' => Values\Condition::new(),
                'purchase_price' => 100_000,
                'required_loan_amount' => 100_500,
                'cash_deposit' => null,
                'trade_in_amount' => null,
                'nvic' => '71X',
                'colour' => 'Black',
                'odometer' => 0,
                'serial_number' => 'ABCDEFG1234567890',
                'engine_number' => 'ABCD12345',
                'registration_number' => null,
            ])
        );
    }

    protected function defaultTarget(): LenderSlug
    {
        return LenderSlug::Capital;
    }

    protected function scaffold(): void
    {
        $person = Models\Person::factory()
            ->for($this->application)
            ->has(
                Models\Part::factory([
                    'kind_id' => Kinds\Part::applicant(),
                    'priority' => 1,
                ])->for($this->loan, 'parent')->for($this->application),
                'parentParts'
            )
            ->has(
                Models\Asset::factory([
                    'kind_id' => Kinds\Asset::personalAccount(),
                    'asset_value' => 50_000,
                    'asset_description' => 'Personal Account - NAB',
                    'financial_institution' => Values\FinancialInstitution::NAB(),
                ])->for($this->application)
            )
            ->has(
                Models\Occupancy::factory([
                    'residential_situation' => null,
                    'occupancy_situation' => Values\OccupancySituation::current(),
                    'start_date' => '2019-11-01',
                    'end_date' => null,
                ])
                    ->for($this->application)
                    ->for(
                        Models\Address::factory([
                            'street_number' => '1A/262',
                            'street_name' => 'Marion',
                            'street_type' => 'Road',
                            'suburb' => 'Netley',
                            'state' => Values\State::southAustralia(),
                            'postcode' => '5000',
                        ])
                    )
            )
            ->has(
                Models\Income::factory([
                    'kind_id' => Kinds\Income::selfEmployed(),
                    'abn' => '19619419028',
                    'business_name' => 'Doe, John',
                    'employment_job_status' => Values\EmploymentJobStatus::selfEmployedSoleTrader(),
                    'income_situation' => Values\IncomeSituation::current(),
                    'job_title' => 'Financial Asset Broking Services',
                    'start_date' => '2022-05-01',
                    'end_date' => null,
                    'lender' => [
                        'westpac' => [
                            'industry' => Industry::FinancialAssetBrokingServices,
                        ],
                    ],
                ])->current()->for(
                    Models\Address::factory([
                        'street_number' => '262',
                        'street_name' => 'Marion',
                        'street_type' => 'Road',
                        'suburb' => 'Netley',
                        'state' => Values\State::southAustralia(),
                        'postcode' => '5034',
                    ])
                )
            )
            ->create([
                'kind_id' => Kinds\Person::individual(),
                'first_name' => 'John',
                'other_first_name' => null,
                'middle_name' => 'Test',
                'other_middle_name' => null,
                'last_name' => 'Doe',
                'other_last_name' => null,
                'date_of_birth' => '2000-01-01',
                'drivers_licence_number' => '012345678',
                'drivers_licence_state' => Values\State::southAustralia(),
                'drivers_licence_expiry' => '2033-12-31',
                'number_of_dependants' => 0,
                'age_of_dependants' => null,
                'other_phone' => null,
                'mobile_phone' => '0433333333',
                'email' => 'john.doe@nodifi.test',
                'marital_status' => Values\MaritalStatus::single(),
                'gender' => Values\Gender::male(),
            ]);

        /** @var \App\Models\Application\Asset */
        Models\Asset::factory([
            'kind_id' => Kinds\Asset::ownerOccupied(),
            'asset_value' => 500_000,
            'asset_description' => 'Owner Occupied',
        ])
            ->hasAttached($person)
            ->for($this->application)
            ->hasAttached(
                Models\Liability::factory([
                    'kind_id' => Kinds\Liability::mortgageOwnerOccupied(),
                    'liability_description' => null,
                    'financial_institution' => Values\FinancialInstitution::ANZ(),
                    'amount_financed' => 500_000,
                    'amount_owing' => 400_000,
                    'to_be_paid_out' => null,
                ])
                    ->hasAttached($person)
                    ->hasAttached(
                        Models\Expense::factory([
                            'kind_id' => Kinds\Expense::mortgageOwnerOccupied(),
                            'payment_amount' => 2_400,
                            'payment_frequency' => Frequency::monthly(),
                            'financial_institution' => Values\FinancialInstitution::ANZ(),
                        ])
                            ->hasAttached($person)
                            ->for($this->application)
                    )
                    ->for($this->application)
            )
            ->create();

        /** @var \App\Models\Application\Liability */
        $personalLoan = Models\Liability::factory([
            'kind_id' => Kinds\Liability::unsecuredPersonalLoan(),
            'liability_description' => null,
            'financial_institution' => Values\FinancialInstitution::NAB(),
            'amount_owing' => 10_000,
            'amount_financed' => null,
            'to_be_paid_out' => null,
        ])
            ->for($this->application)
            ->has(
                Models\Expense::factory([
                    'kind_id' => Kinds\Expense::unsecuredPersonalLoan(),
                    'payment_amount' => 300,
                    'payment_frequency' => Frequency::monthly(),
                    'financial_institution' => Values\FinancialInstitution::NAB(),
                ])
            )
            ->create();

        $personalLoan->people()->attach($person);
        $personalLoan->expenses->each(fn (Models\Expense $expense) => $expense->people()->attach($person));
    }
}
