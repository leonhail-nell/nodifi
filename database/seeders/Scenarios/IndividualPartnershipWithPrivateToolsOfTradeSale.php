<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

/**
 * This scenario is based on Westpac application A20230517.404549
 *
 * Note this doesn't actually match 404549, as the platform didn't support
 * tools of trade purchases at the time of structuring of this scenario.
 *
 * @link https://test.driveonline.westpac.com.au
 * @link https://app.clickup.com/36826178/v/e/133v22-84522
 */
class IndividualPartnershipWithPrivateToolsOfTradeSale extends SubmissionScenarioSeeder
{
    protected function createLoan(): Models\Loan
    {
        return $this->application->loan()->save(
            Models\Loan::make([
                'kind_id' => (string) Kinds\Loan::partnership(),
                'loan_type' => (string) Values\LoanType::assetFinance(),
                'sale_type' => (string) Values\SaleType::privateSale(),
                'finance_for_business_purposes' => 'Yes',
                'actual_term_months' => 60,
                'customer_discount_rate' => 0,
                'actual_writing_rate' => 0,
                'actual_broker_fee' => 0,
                'requested_payment_frequency' => (string) Values\Frequency::monthly(),
                'requested_required_loan_amount' => 80_000,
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
            Models\Purchase::make([
                'kind_id' => (string) Kinds\Purchase::computerHardware(),
                'description' => 'Apple Mac Pro',
                'vendor_name' => 'Apple',
                'year_of_manufacture' => '2023',
                'make' => 'Apple',
                'model' => 'Mac Pro',
                'variant' => 'M2 Ultra with 24-core CPU, 76-core GPU and 32-core Neural Engine',
                'condition' => (string) Values\Condition::new(),
                'purchase_price' => 20_008,
                'cash_deposit' => 5_000,
                'trade_in_amount' => null,
            ])
        );
    }

    protected function defaultTarget(): LenderSlug
    {
        return LenderSlug::Westpac;
    }

    protected function scaffold(): void
    {
        $partnership = $this->scaffoldPartnership();
        $partner1 = $this->scaffoldPartner1();
        $partner2 = $this->scaffoldPartner2();

        AddApplicationPart::make($this->application)
            ->add($partnership)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($partner1)
            ->to($partnership)
            ->as(Kinds\Part::partner())
            ->save();

        AddApplicationPart::make($this->application)
            ->add($partner2)
            ->to($partnership)
            ->as(Kinds\Part::partner())
            ->save();
    }

    private function scaffoldPartnership(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $partnership = Models\Business::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Business::partnership(),
            'business_legal_name' => 'Jane Doe and John Doe',
            'registered_business_name' => 'A Test Partnership',
            'abn_number' => '19619419028',
            'acn_number' => null,
            'nature_of_business' => 'Testing partnerships',
            'date_registered_abn' => '2022-08-25',
        ]);

        $partnership->addresses()->attach(Models\Address::create([
            'application_id' => $this->application->id,
            'street_number' => '1/3A',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => (string) Values\State::southAustralia(),
            'postcode' => '5037',
            'country' => (string) Values\Country::australia(),
        ]));

        $partnership->incomes()->save(Models\Income::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Income::businessIncome(),
            'income_situation' => (string) Values\IncomeSituation::current(),
            'income_verification_method' => (string) Values\IncomeVerificationMethod::fullDocumentation(),
        ]));

        return $partnership;
    }

    private function scaffoldPartner1(): Models\Person
    {
        /** @var \App\Models\Application\Person */
        $partner = Models\Person::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Person::individual(),
            'first_name' => 'Jane',
            'other_first_name' => null,
            'middle_name' => 'Test',
            'other_middle_name' => null,
            'last_name' => 'Doe',
            'other_last_name' => null,
            'date_of_birth' => '2003-05-17',
            'drivers_licence_number' => '098765432',
            'drivers_licence_state' => (string) Values\State::southAustralia(),
            'drivers_licence_expiry' => '2033-12-31',
            'drivers_licence_card_number' => 'Q09412242',
            'number_of_dependants' => 2,
            'age_of_dependants' => '3,5',
            'other_phone' => null,
            'mobile_phone' => '0498765432',
            'email' => 'jane.doe@nodifi.test',
            'marital_status' => (string) Values\MaritalStatus::married(),
            'gender' => (string) Values\Gender::female(),
            'primary_country_of_citizenship' => (string) Values\Country::australia(),
            'medicare_number' => '5123438004',
            'medicare_expiry' => '2033-12-31',
            'medicare_colour_of_card' => (string) Values\MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
            'previous_bankrupt' => YesNo::No->value,
            'credit_status' => (string) Values\CreditStatus::noInfringements(),
            'comprehensive_credit_score' => 875,
        ]);

        $partner->occupancies()->save(
            tap(Models\Occupancy::make([
                'application_id' => $this->application->id,
                'residential_situation' => null,
                'occupancy_situation' => (string) Values\OccupancySituation::current(),
                'start_date' => '2019-08-28',
                'end_date' => null,
            ]), function (Models\Occupancy $occupancy) {
                $occupancy->address()->associate(Models\Address::create([
                    'application_id' => $this->application->id,
                    'street_number' => '1/2A',
                    'street_name' => 'Marion',
                    'street_type' => 'Road',
                    'suburb' => 'Netley',
                    'state' => (string) Values\State::southAustralia(),
                    'postcode' => '5037',
                    'country' => (string) Values\Country::australia(),
                ]));
            })
        );

        $motorVehicle = $partner->assets()->save(
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::motorVehicle(),
                'asset_value' => 50_000,
                'asset_description' => 'SAMPLE DESC',
            ])
        );

        $partner->incomes()->save(Models\Income::make([
            'kind_id' => (string) Kinds\Income::selfEmployed(),
            'employment_job_status' => (string) Values\EmploymentJobStatus::selfEmployedOther(),
            'business_name' => 'Jane Doe and John Doe',
            'employer_name' => null,
            'abn' => null,
            'job_title' => 'Squid Jigging',
            'start_date' => '2020-01-01',
            'end_date' => null,
            'lender' => [
                'westpac' => [
                    'industry' => Industry::SquidJigging,
                ],
            ],
            'income_situation' => (string) Values\IncomeSituation::current(),
        ])->address()->associate(Models\Address::create([
            'application_id' => $this->application->id,
            'street_number' => '1/2A',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
            'country' => 'Australia',
        ])));

        /** @var \App\Models\Application\Liability */
        $partner->liabilities()->attach($liability = Models\Liability::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Liability::creditCard(),
            'to_be_paid_out' => 'No',
            'liability_description' => null,
            'financial_institution' => (string) Values\FinancialInstitution::NAB(),
            'amount_owing' => 10_000,
            'credit_limit' => null,
        ]));

        /** @var \App\Models\Application\Expense */
        $partner->expenses()->attach($expense = Models\Expense::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Expense::creditCard(),
            'financial_institution' => (string) Values\FinancialInstitution::NAB(),
            'payment_amount' => 500,
            'payment_frequency' => (string) Values\Frequency::monthly(),
        ]));

        $liability->expenses()->attach($expense);

        return $partner;
    }

    private function scaffoldPartner2(): Models\Person
    {
        $partner = Models\Person::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Person::individual(),
            'first_name' => 'John',
            'other_first_name' => null,
            'middle_name' => 'Test',
            'other_middle_name' => null,
            'last_name' => 'Doe',
            'other_last_name' => null,
            'date_of_birth' => '2002-05-01',
            'email' => 'john.test@nodifi.test',
            'medicare_number' => '5123041955',
            'medicare_expiry' => '2033-12-31',
            'medicare_colour_of_card' => (string) Values\MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
            'drivers_licence_number' => '987654321',
            'drivers_licence_state' => (string) Values\State::southAustralia(),
            'drivers_licence_expiry' => '2033-12-31',
            'drivers_licence_card_number' => 'F67676305',
            'number_of_dependants' => 2,
            'age_of_dependants' => '3,5',
            'other_phone' => null,
            'mobile_phone' => '0416451435',
            'marital_status' => (string) Values\MaritalStatus::married(),
            'gender' => (string) Values\Gender::male(),
            'credit_status' => (string) Values\CreditStatus::noInfringements(),
            'comprehensive_credit_score' => 875,
            'previous_bankrupt' => YesNo::No->value,
            'primary_country_of_citizenship' => (string) Values\Country::australia(),
        ]);

        $partner->incomes()->save(Models\Income::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'employer_name' => 'Other PAYG Employment',
            'income_situation' => (string) Values\IncomeSituation::current(),
            'net_monthly_amount' => 8_000,
            'start_date' => '2020-08-28',
        ]));

        $partner->occupancies()->save(tap(Models\Occupancy::make([
            'application_id' => $this->application->id,
            'residential_situation' => null,
            'occupancy_situation' => (string) Values\OccupancySituation::current(),
            'start_date' => '2019-08-28',
            'end_date' => null,
        ]), function (Models\Occupancy $occupancy) {
            $occupancy->address()->associate(Models\Address::create([
                'application_id' => $this->application->id,
                'street_number' => '1/25',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => (string) Values\State::southAustralia(),
                'postcode' => '5037',
                'country' => (string) Values\Country::australia(),
            ]));
        }));

        return $partner;
    }
}
