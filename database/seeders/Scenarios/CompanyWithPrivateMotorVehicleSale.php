<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum\CompanyType\CompanyTypeName;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

/**
 * This scenario is based on Westpac application A20230504.399988
 *
 * @link https://test.driveonline.westpac.com.au
 * @link https://app.clickup.com/36826178/v/e/133v22-84522
 */
class CompanyWithPrivateMotorVehicleSale extends SubmissionScenarioSeeder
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
                'customer_discount_rate' => 18,
                'actual_writing_rate' => 18,
                'actual_broker_fee' => 0,
                'actual_payment_frequency' => (string) Values\Frequency::monthly(),
                'actual_required_loan_amount' => 80_000,
                'actual_bank_fees' => 450,
                'actual_monthly_payments' => 1_333.33,
                'actual_broker_commission_inc_gst' => 1_200.00,
                'actual_payment_frequency' => (string) Values\Frequency::monthly(),
                'actual_term_months' => 60,
                'actual_payment_terms' => Values\PaymentTerm::inArrears()->value,
            ])
        );
    }

    protected function createPurchases(): void
    {
        $this->application->purchases()->save(
            Models\Purchase::make()->forceFill([
                'kind_id' => (string) Kinds\Purchase::motorVehicle(),
                'description' => '2023 Holden Astra',
                'vendor_name' => 'Franks New and Used Vehicles',
                'year_of_manufacture' => '2023',
                'make' => 'Holden',
                'model' => 'Astra',
                'variant' => 'V8',
                'condition' => (string) Values\Condition::new(),
                'purchase_price' => 80_000,
                'cash_deposit' => 5_000,
                'trade_in_amount' => 2_000,
                'colour' => 'Black',
                'odometer' => 600,
                'serial_number' => 'FFFFFFFFFFFFFFFFF',
                'engine_number' => '454323453FDF',
                'registration_number' => 'ABC123',
                'nvic' => null,
                'vendor_type' => (string) Values\SaleType::dealer(),
            ])
        );
    }

    protected function defaultTarget(): LenderSlug
    {
        return LenderSlug::Westpac;
    }

    protected function scaffold(): void
    {
        $company = $this->scaffoldCompany();
        $director = $this->scaffoldDirector();

        AddApplicationPart::make($this->application)
            ->add($company)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($director)
            ->to($company)
            ->as(Kinds\Part::director())
            ->save();
    }

    private function scaffoldCompany(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $company = tap(Models\Business::make([
            'kind_id' => (string) Kinds\Business::company(),
            'business_legal_name' => "John's Construction",
            'abn_number' => '19619419028',
            'acn_number' => '619419028',
            'registered_business_name' => 'John Smiths Construction',
            'business_phone_number' => '61880000000',
            'nature_of_business' => 'Big Building Building',
            'date_registered_abn' => '2015-02-01',
            'lender' => [
                'westpac' => [
                    'industry' => Industry::ConstructionServicesNec,
                    'companyType' => CompanyTypeName::PtyLtd,
                ],
            ],
        ])->application()->associate($this->application))->save();

        $company->addresses()->save(Models\Address::make([
            'street_number' => '2/262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
        ])->application()->associate($this->application));

        $company->incomes()->save(Models\Income::make([
            'kind_id' => (string) Kinds\Income::businessIncome(),
            'income_verification_method' => (string) Values\IncomeVerificationMethod::selfDeclaration(),
            'net_monthly_amount' => 10_000,
            'profit_before_tax_annual' => 270_000,
            'reporting_period' => (string) Values\ReportingPeriod::previousFY(),
            'revenue' => 500_000,
            'start_date' => '2017-01-01',
            'end_date' => null,
            'income_situation' => (string) Values\IncomeSituation::current(),
        ])->application()->associate($this->application));

        return $company;
    }

    private function scaffoldDirector(): Models\Person
    {
        /** @var \App\Models\Application\Person */
        $person = tap(Models\Person::make([
            'kind_id' => (string) Kinds\Person::individual(),
            'first_name' => 'John',
            'other_first_name' => 'Johns',
            'middle_name' => 'Test',
            'other_middle_name' => null,
            'last_name' => 'Scenarioone',
            'other_last_name' => 'Business',
            'date_of_birth' => '1991-08-10',
            'drivers_licence_number' => 'AB1234',
            'drivers_licence_state' => (string) Values\State::southAustralia(),
            'drivers_licence_expiry' => '2033-12-31',
            'drivers_licence_card_number' => '29384756',
            'medicare_number' => '5123641347',
            'medicare_expiry' => '2033-12-31',
            'medicare_colour_of_card' => (string) Values\MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
            'number_of_dependants' => 1,
            'age_of_dependants' => 10,
            'other_phone' => '0881111111',
            'mobile_phone' => '0433333333',
            'email' => 'john.test+scenario1@nodifi.test',
            'marital_status' => (string) Values\MaritalStatus::single(),
            'gender' => (string) Values\Gender::male(),
            'primary_country_of_citizenship' => (string) Values\Country::australia(),
            'previous_bankrupt' => YesNo::No->value,
            'credit_status' => (string) Values\CreditStatus::noInfringements(),
            'comprehensive_credit_score' => 900,
        ])->application()->associate($this->application))->save();

        $person->occupancies()->save(
            Models\Occupancy::make([
                'residential_situation' => (string) Values\ResidentialSituation::livingWithParents(),
                'occupancy_situation' => (string) Values\OccupancySituation::current(),
                'start_date' => '2016-01-01',
                'end_date' => null,
            ])
                ->application()->associate($this->application)
                ->address()->associate(tap(Models\Address::make([
                    'street_number' => 'Level 19, Unit 1, 123',
                    'street_name' => 'Washington',
                    'street_type' => 'Drive',
                    'suburb' => 'Netley',
                    'state' => (string) Values\State::southAustralia(),
                    'postcode' => '5000',
                ]), function (Models\Address $address) {
                    $address->application()->associate($this->application);
                    $address->save();
                }))
        );

        $person->incomes()->save(Models\Income::make([
            'kind_id' => (string) Kinds\Income::selfEmployed(),
            'employment_job_status' => (string) Values\EmploymentJobStatus::selfEmployedSoleTrader(),
            'income_situation' => (string) Values\IncomeSituation::current(),
            'business_name' => 'Johns Construction',
            'abn' => '89105230019',
            'job_title' => 'Accommodation',
            'start_date' => '2018-03-01',
            'end_date' => null,
            'lender' => [
                'westpac' => [
                    'industry' => Industry::Accommodation,
                ],
            ],
        ])->application()->associate($this->application));

        return $person;
    }
}
