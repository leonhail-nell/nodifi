<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

/**
 * This scenario is based on application 85fc0002-324c-4001-9972-b7408ef9dc90 on the Nodifi tenant.
 *
 * Figures and individual names have been obfuscated for PII preservation.
 */
class CompanyTrusteeApplicantWithAnIndustrialBendingMachine extends SubmissionScenarioSeeder
{
    protected function createLoan(): Models\Loan
    {
        return $this->application->loan()->save(
            Models\Loan::make()->forceFill([
                'kind_id' => (string) Kinds\Loan::trust(),
                'loan_type' => (string) Values\LoanType::assetFinance(),
                'sale_type' => (string) Values\SaleType::purchase(),
                'finance_for_business_purposes' => 'Yes',
                'actual_term_months' => 60,
                'customer_discount_rate' => 18,
                'actual_writing_rate' => 18,
                'actual_broker_fee' => 0,
                'actual_payment_frequency' => (string) Values\Frequency::monthly(),
                'actual_required_loan_amount' => 80_000,
                'actual_bank_fees' => 450,
                'actual_monthly_payments' => 1_333.33,
                'actual_broker_commission_inc_gst' => 1_103.45,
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
                'kind_id' => (string) Kinds\Purchase::rigidTruck45t(),
                'purchase_price' => 49_500,
                'cash_deposit' => 14_850,
                'condition' => (string) Values\Condition::used(),
                'required_loan_amount' => 34_650,
                'year_of_manufacture' => 2011,
                'make' => 'Baykal',
                'model' => 'APHS',
                'variant' => '3108-160 Tonne',
                'vendor_known' => 'Yes',
                'vendor_name' => 'Big Bendy Machinery',
                'vendor_phone' => '1800244236',
                'build_date' => '2011-07-01',
            ])
        );
    }

    protected function defaultTarget(): LenderSlug
    {
        return LenderSlug::Capital;
    }

    protected function scaffold(): void
    {
        $trust = $this->scaffoldTrust();
        $trustee = $this->scaffoldTrustee();
        $director = $this->scaffoldDirector();

        tap(Models\Reference::make([
            'is_business' => YesNo::Yes->value,
            'date' => '2017-07-01',
            'relationship' => (string) Values\Relationship::accountant(),
            'name' => 'Carlo Stokes',
            'business_name' => 'Eligendi Accounting Co Pty Ltd',
            'email' => 'carlo.stokes@nodifi.test',
            'phone' => '0880086927',
        ]), function (Models\Reference $reference) {
            $reference->application()->associate($this->application);
            $reference->address()->associate(Models\Address::create([
                'street_number' => '1B, 262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'South Australia',
                'postcode' => '5037',
            ]));
        })->save();

        AddApplicationPart::make($this->application)
            ->add($trust)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($trustee)
            ->to($trust)
            ->as(Kinds\Part::trustee())
            ->withPriority(1)
            ->save();

        AddApplicationPart::make($this->application)
            ->add($director)
            ->to($trustee)
            ->as(Kinds\Part::director())
            ->save();
    }

    private function scaffoldTrustee(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $business = tap(Models\Business::make([
            'kind_id' => (string) Kinds\Business::company(),
            'business_legal_name' => 'Tank Inspection and Maintenance services PTY LTD',
            'acn_number' => '627554947',
        ])->application()->associate($this->application))->save();

        $business->addresses()->save(Models\Address::make([
            'street_number' => 'Level 1B, 262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
        ])->application()->associate($this->application));

        return $business;
    }

    private function scaffoldTrust(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $trust = tap(Models\Business::make([
            'kind_id' => (string) Kinds\Business::trust(),
            'business_legal_name' => 'The Trustee for Tank Inspection and Maintenance Services Unit Trust',
            'abn_number' => '53464863211',
            'acn_number' => null,
            'date_registered_abn' => '2018-07-18',
            'date_registered_gst' => '2018-07-18',
            'nature_of_business' => 'water tank manufacturing',
            'registered_business_name' => 'Tanklogix',
        ])->application()->associate($this->application))->save();

        $trust->addresses()->save(Models\Address::make([
            'street_number' => 'Level 1A, 262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
        ])->application()->associate($this->application));

        $trust->incomes()->save(Models\Income::make([
            'kind_id' => (string) Kinds\Income::businessIncome(),
            'income_verification_method' => (string) Values\IncomeVerificationMethod::fullDocumentation(),
            'net_monthly_amount' => 30_000,
            'profit_before_tax_annual' => 350_000,
            'reporting_period' => (string) Values\ReportingPeriod::currentFYYTD(),
            'revenue' => 1_500_000,
            'start_date' => '2018-01-01',
            'end_date' => null,
            'income_situation' => (string) Values\IncomeSituation::current(),
            'depreciation' => 18_000,
        ])->application()->associate($this->application));

        /** @var \App\Models\Application\Liability */
        $carLoanLiability = $trust->liabilities()->save(Models\Liability::make([
            'kind_id' => (string) Kinds\Liability::carLoan(),
            'amount_financed' => 40_000,
            'amount_owing' => 40_000,
            'financial_institution' => (string) Values\FinancialInstitution::westpac(),
            'to_be_paid_out' => YesNo::No->value,
        ])->application()->associate($this->application));

        /** @var \App\Models\Application\Expense */
        $carLoanExpense = $trust->expenses()->save(Models\Expense::make([
            'kind_id' => (string) Kinds\Expense::carLoan(),
            'payment_amount' => 1_285,
            'payment_frequency' => (string) Values\Frequency::monthly(),
            'financial_institution' => (string) Values\FinancialInstitution::westpac(),
            'to_be_paid_out' => YesNo::No->value,
        ])->application()->associate($this->application));

        $carLoanExpense->liabilities()->attach($carLoanLiability);

        /** @var \App\Models\Application\Asset */
        [$businessAccount, $motorVehicle, $industrialPlantLathes] = $trust->assets()->saveMany([
            Models\Asset::make([
                'kind_id' => (string) Kinds\Asset::businessAccount(),
                'asset_value' => 100_000,
                'financial_institution' => (string) Values\FinancialInstitution::CBA(),
            ]),
            Models\Asset::make([
                'kind_id' => (string) Kinds\Asset::motorVehicle(),
                'asset_value' => 40_000,
                'make' => 'Mitsubishi',
                'model' => 'Triton',
            ]),
            Models\Asset::make([
                'kind_id' => (string) Kinds\Asset::industrialPlantLathesEtc(),
                'asset_value' => 110_000,
            ]),
        ]);

        $motorVehicle->expenses()->attach($carLoanExpense);
        $motorVehicle->liabilities()->attach($carLoanLiability);

        return $trust;
    }

    private function scaffoldDirector(): Models\Person
    {
        /** @var \App\Models\Application\Person */
        $director = tap(Models\Person::make([
            'kind_id' => (string) Kinds\Person::individual(),
            'first_name' => 'Terrill',
            'last_name' => 'Homenick',
            'mobile_phone' => '0431336493',
            'other_phone' => '0725730627',
            'email' => 'terrill.homenick@nodifi.test',
            'drivers_licence_expiry' => '2033-12-31',
            'drivers_licence_number' => 'NZ2327',
            'drivers_licence_state' => (string) Values\State::southAustralia(),
            'drivers_licence_card_number' => 'X08876892',
            'medicare_number' => '5123608819',
            'medicare_expiry' => '2033-12-31',
            'medicare_position_on_card' => 1,
            'medicare_colour_of_card' => (string) Values\MedicareColourOfCard::green(),
            'passport_expiry' => '2033-12-31',
            'previous_bankrupt' => YesNo::No->value,
            'date_of_birth' => '1993-08-28',
            'marital_status' => (string) Values\MaritalStatus::married(),
            'number_of_dependants' => 3,
            'age_of_dependants' => '3,6,9',
            'gender' => (string) Values\Gender::male(),
            'credit_status' => (string) Values\CreditStatus::noInfringements(),
            'comprehensive_credit_score' => 850,
            'primary_country_of_citizenship' => (string) Values\Country::australia(),
        ])->application()->associate($this->application))->save();

        $director->occupancies()->save(Models\Occupancy::make([
            'application_id' => $this->application->id,
            'start_date' => '2020-08-28',
            'end_date' => null,
            'residential_situation' => (string) Values\ResidentialSituation::mortgageOwnerOccupied(),
            'occupancy_situation' => (string) Values\OccupancySituation::current(),
        ])->address()->associate(Models\Address::create([
            'application_id' => $this->application->id,
            'street_number' => 'Level 1C, 262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
        ])));

        $director->incomes()->save(Models\Income::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Income::companyDirector(),
            'business_name' => 'Tanklogix',
            'employment_job_status' => (string) Values\EmploymentJobStatus::selfEmployedCompany(),
            'start_date' => '2018-01-01',
            'end_date' => null,
            'income_situation' => (string) Values\IncomeSituation::current(),
        ]));

        /** @var \App\Models\Application\Asset */
        [$investmentProperty1, $investmentProperty2, $ownerOccupied] = $director->assets()->saveMany([
            Models\Asset::make([
                'kind_id' => (string) Kinds\Asset::investmentProperty(),
                'asset_value' => 300_000,
            ])->application()->associate($this->application),
            Models\Asset::make([
                'kind_id' => (string) Kinds\Asset::investmentProperty(),
                'asset_value' => 200_000,
            ])->application()->associate($this->application),
            Models\Asset::make([
                'kind_id' => (string) Kinds\Asset::ownerOccupied(),
                'asset_value' => 1_000_000,
            ])->application()->associate($this->application),
        ]);

        /** @var \App\Models\Application\Liability */
        $director->liabilities()->attach($liability = $investmentProperty1->liabilities()->save(
            Models\Liability::make([
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 300_000,
                'amount_owing' => 300_000,
                'financial_institution' => (string) Values\FinancialInstitution::suncorpMetway(),
                'to_be_paid_out' => YesNo::No->value,
            ])->application()->associate($this->application)
        ));
        $director->expenses()->attach($expense = $investmentProperty1->expenses()->save(
            Models\Expense::make([
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 1_400,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'financial_institution' => (string) Values\FinancialInstitution::suncorpMetway(),
                'to_be_paid_out' => YesNo::No->value,
            ])->application()->associate($this->application)
        ));

        $liability->expenses()->attach($expense);

        /** @var \App\Models\Application\Liability */
        $director->liabilities()->attach($liability = $investmentProperty2->liabilities()->save(
            Models\Liability::make([
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 200_000,
                'amount_owing' => 200_000,
                'financial_institution' => (string) Values\FinancialInstitution::suncorpMetway(),
                'to_be_paid_out' => YesNo::No->value,
            ])->application()->associate($this->application)
        ));
        $director->expenses()->attach($expense = $investmentProperty2->expenses()->save(
            Models\Expense::make([
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 380,
                'payment_frequency' => (string) Values\Frequency::weekly(),
                'financial_institution' => (string) Values\FinancialInstitution::suncorpMetway(),
                'to_be_paid_out' => YesNo::No->value,
            ])->application()->associate($this->application)
        ));

        $liability->expenses()->attach($expense);

        /** @var \App\Models\Application\Liability */
        $director->liabilities()->attach($liability = $ownerOccupied->liabilities()->save(
            Models\Liability::make([
                'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                'amount_financed' => 1_000_000,
                'amount_owing' => 1_000_000,
                'financial_institution' => (string) Values\FinancialInstitution::ANZ(),
                'to_be_paid_out' => null,
            ])->application()->associate($this->application)
        ));
        $director->expenses()->attach($expense = $ownerOccupied->expenses()->save(
            Models\Expense::make([
                'kind_id' => (string) Kinds\Expense::mortgageOwnerOccupied(),
                'payment_amount' => 8_500,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'financial_institution' => (string) Values\FinancialInstitution::ANZ(),
                'to_be_paid_out' => null,
            ])->application()->associate($this->application)
        ));

        $liability->expenses()->attach($expense);

        $director->incomes()->attach($investmentProperty1->incomes()->save(
            Models\Income::make([
                'kind_id' => (string) Kinds\Income::investmentIncome(),
                'employment_job_status' => (string) Values\EmploymentJobStatus::otherIncome(),
                'income_period' => (string) Values\Frequency::weekly(),
                'income_situation' => (string) Values\IncomeSituation::secondary(),
                'investment_income' => 350,
                'net_monthly_amount' => 1_516.67,
                'start_date' => '2022-07-01',
                'end_date' => null,
            ])->application()->associate($this->application)
        ));

        $director->incomes()->attach($investmentProperty2->incomes()->save(
            Models\Income::make([
                'kind_id' => (string) Kinds\Income::investmentIncome(),
                'employment_job_status' => (string) Values\EmploymentJobStatus::otherIncome(),
                'income_period' => (string) Values\Frequency::weekly(),
                'income_situation' => (string) Values\IncomeSituation::secondary(),
                'investment_income' => 370,
                'net_monthly_amount' => 1_603.33,
                'start_date' => '2020-01-01',
                'end_date' => null,
            ])->application()->associate($this->application)
        ));

        return $director;
    }
}
