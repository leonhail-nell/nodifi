<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

/**
 * This scenario is based on application 728f3adf-7923-4d16-8bc5-4db2ad34909d on the Nodifi tenant.
 *
 * Figures and individual names have been obfuscated for PII preservation.
 */
class IndividualTrusteeWithYellowGoods extends SubmissionScenarioSeeder
{
    protected function createLoan(): Models\Loan
    {
        return $this->application->loan()->save(
            Models\Loan::make([
                'kind_id' => (string) Kinds\Loan::trust(),
                'loan_type' => (string) Values\LoanType::assetFinance(),
                'sale_type' => (string) Values\SaleType::dealer(),
                'finance_for_business_purposes' => YesNo::Yes->value,
                'customer_discount_rate' => 18,
                'actual_broker_commission_inc_gst' => 990,
                'actual_term_months' => 60,
                'actual_bank_fees' => 482,
                'actual_monthly_payments' => 441.28,
                'actual_payment_terms' => (string) Values\PaymentTerm::inArrears(),
                'actual_total_amount_financed' => 18_199,
                'actual_balloon' => 0,
                'actual_base_rate' => 8.94,
                'actual_customer_rate' => 14.94,
                'actual_account_fee' => 8.9,
                'actual_payment_frequency' => (string) Values\Frequency::monthly(),
                'actual_broker_commission_inc_gst' => 2_732.4,
                'actual_payment_frequency' => (string) Values\Frequency::monthly(),
                'actual_term_months' => 60,
            ])
        );
    }

    protected function createPurchases(): void
    {
        $this->application->purchases()->save(
            Models\Purchase::make([
                'kind_id' => (string) Kinds\Purchase::yellowGoods(),
                'purchase_price' => 16_727,
                'cash_deposit' => null,
                'condition' => (string) Values\Condition::used(),
                'required_loan_amount' => 16_727,
                'year_of_manufacture' => 2017,
                'make' => 'Bobcat',
                'model' => '418A',
                'variant' => 'Excavator',
                'vendor_known' => 'Yes',
                'vendor_name' => 'Big Yellow Diggers',
                'vendor_phone' => '0269970549',
                'build_date' => null,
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

        tap(Models\Reference::make([
            'is_business' => YesNo::Yes->value,
            'date' => '2021-10-14',
            'relationship' => (string) Values\Relationship::accountant(),
            'name' => 'Quentin Jacobi',
            'business_name' => 'Berge Accountants Pty Ltd',
            'email' => 'quentin.jacobi@nodifi.test',
            'phone' => '0261596106',
        ]), function (Models\Reference $reference) {
            $reference->application()->associate($this->application);
            $reference->address()->associate(Models\Address::create([
                'street_number' => '1C, 262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'South Australia',
                'postcode' => '5037',
            ]));
        })->save();

        tap(Models\Reference::make([
            'application_id' => $this->application->id,
            'is_business' => YesNo::No->value,
            'date' => '2021-10-14',
            'relationship' => (string) Values\Relationship::familyMember(),
            'name' => 'Kaylie Morar',
            'business_name' => null,
            'email' => 'kaylie.morar@nodifi.test',
            'phone' => '0433106268',
        ]), function (Models\Reference $reference) {
            $reference->application()->associate($this->application);
            $reference->address()->associate(Models\Address::create([
                'application_id' => $this->application->id,
                'street_number' => '1D, 262',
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
    }

    private function scaffoldTrust(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $trust = Models\Business::create([
            'kind_id' => (string) Kinds\Business::trust(),
            'business_legal_name' => 'The Trustee for T & N CURTIS FAMILY TRUST',
            'abn_number' => '26577365221',
            'acn_number' => null,
            'date_registered_abn' => '2009-01-28',
            'date_registered_gst' => '2009-01-28',
            'nature_of_business' => 'Carpentry',
            'registered_business_name' => 'Chuckwood Carpentry',
        ]);

        $trust->application()->associate($this->application);

        $trust->addresses()->attach(Models\Address::create([
            'application_id' => $this->application->id,
            'street_number' => 'Level 1A, 262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
        ]));

        $trust->incomes()->attach(Models\Income::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Income::businessIncome(),
            'income_verification_method' => (string) Values\IncomeVerificationMethod::selfDeclaration(),
            'net_monthly_amount' => 30_000,
            'profit_before_tax_annual' => 950_000,
            'reporting_period' => (string) Values\ReportingPeriod::previousFY(),
            'revenue' => 375_000,
            'start_date' => null,
            'end_date' => null,
            'income_situation' => (string) Values\IncomeSituation::current(),
            'depreciation' => 280_000,
        ]));

        /** @var \App\Models\Application\Liability */
        $trust->liabilities()->save($liability = Models\Liability::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Liability::carLoan(),
            'liability_description' => 'A simple car loan',
            'amount_financed' => 33_500,
            'amount_owing' => 28_500,
            'financial_institution' => (string) Values\FinancialInstitution::macquarie(),
            'to_be_paid_out' => YesNo::No->value,
        ]));

        /** @var \App\Models\Application\Expense */
        $expense = $trust->expenses()->save(Models\Expense::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Expense::carLoan(),
            'payment_amount' => 545,
            'payment_frequency' => (string) Values\Frequency::monthly(),
            'financial_institution' => (string) Values\FinancialInstitution::macquarie(),
            'to_be_paid_out' => YesNo::No->value,
        ]));

        $liability->expenses()->attach($expense);

        [$businessAccount, $motorVehicle, $lightTrailer] = $trust->assets()->saveMany([
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::businessAccount(),
                'asset_value' => 15_000,
                'financial_institution' => null,
                'asset_description' => 'Business savings',
            ]),
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::motorVehicle(),
                'asset_value' => 33_500,
                'make' => 'Ford',
                'model' => 'Ranger',
                'year_of_manufacture' => '2018',
                'asset_description' => '2018 Ford Ranger',
            ]),
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::lightTrailer(),
                'asset_value' => 10_000,
                'make' => 'Custom',
                'model' => 'Custom',
                'year_of_manufacture' => '2021',
                'asset_description' => '2021 Custom Trailer',
            ]),
        ]);

        $motorVehicle->expenses()->attach($expense);
        $motorVehicle->liabilities()->attach($liability);

        return $trust;
    }

    private function scaffoldTrustee(): Models\Person
    {
        /** @var \App\Models\Application\Address */
        $home = tap(Models\Address::make([
            'street_number' => 'Level 1B, 262',
            'street_name' => 'Marion',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
        ])->application()->associate($this->application))->save();

        /** @var \App\Models\Application\Person */
        $trustee = tap(Models\Person::make([
            'kind_id' => (string) Kinds\Person::individual(),
            'first_name' => 'Veronica',
            'middle_name' => 'Bonita',
            'last_name' => 'Morar',
            'date_of_birth' => '1991-09-11',
            'marital_status' => (string) Values\MaritalStatus::deFacto(),
            'number_of_dependants' => 0,
            'mobile_phone' => '0493307118',
            'other_phone' => null,
            'email' => 'veronica.morar@nodifi.test',
            'primary_country_of_citizenship' => (string) Values\Country::australia(),
            'secondary_country_of_citizenship' => null,
            'previous_bankrupt' => YesNo::No->value,
            'medicare_number' => '5122860114',
            'medicare_expiry' => '2033-12-31',
            'medicare_colour_of_card' => (string) Values\MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
            'drivers_licence_number' => '092534605',
            'drivers_licence_state' => (string) Values\State::victoria(),
            'drivers_licence_expiry' => '2033-12-31',
            'drivers_licence_card_number' => 'V45427547',
            'gender' => (string) Values\Gender::female(),
            'credit_status' => (string) Values\CreditStatus::noInfringements(),
            'comprehensive_credit_score' => 900,
            'passport_number' => null,
            'passport_country_of_issue' => null,
            'passport_issue_date' => null,
            'passport_expiry' => null,
        ])->application()->associate($this->application))->save();

        $trustee->occupancies()->save(
            tap(Models\Occupancy::make([
                'start_date' => '2018-04-20',
                'end_date' => null,
                'residential_situation' => (string) Values\ResidentialSituation::mortgageOwnerOccupied(),
                'occupancy_situation' => (string) Values\OccupancySituation::current(),
            ]), function (Models\Occupancy $occupancy) use ($trustee, $home) {
                $occupancy->address()->associate($home);
                $occupancy->application()->associate($this->application);
                $occupancy->person()->associate($trustee);
            })
        );

        /** @var \App\Models\Application\Asset */
        [$homeAsset, $investmentAsset] = $trustee->assets()->saveMany([
            Models\Asset::make([
                'application_id' => $this->application->id,
                'address_id' => $home->id,
                'kind_id' => (string) Kinds\Asset::ownerOccupied(),
                'asset_value' => 850_000,
            ]),
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::investmentProperty(),
                'asset_value' => 385_000,
            ])->address()->associate(Models\Address::create([
                'application_id' => $this->application->id,
                'street_number' => '1E, 262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'South Australia',
                'postcode' => '5037',
            ])),
        ]);

        /** @var \App\Models\Application\Liability */
        $trustee->liabilities()->attach($liability = $homeAsset->liabilities()->save(
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                'amount_financed' => 390_000,
                'amount_owing' => 390_000,
                'financial_institution' => (string) Values\FinancialInstitution::westpac(),
            ])
        ));

        /** @var \App\Models\Application\Expense */
        $trustee->expenses()->attach($expense = $homeAsset->expenses()->save(
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::mortgageOwnerOccupied(),
                'payment_amount' => 1_952,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'financial_institution' => (string) Values\FinancialInstitution::westpac(),
            ])
        ));

        $liability->expenses()->attach($expense);

        /** @var \App\Models\Application\Liability */
        $trustee->liabilities()->attach($liability = $investmentAsset->liabilities()->save(
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 405_000,
                'amount_owing' => 395_000,
                'financial_institution' => (string) Values\FinancialInstitution::westpac(),
                'to_be_paid_out' => YesNo::No->value,
            ])
        ));

        /** @var \App\Models\Application\Expense */
        $trustee->expenses()->attach($expense = $investmentAsset->expenses()->save(
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 1_800,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'financial_institution' => (string) Values\FinancialInstitution::westpac(),
            ])
        ));

        $liability->expenses()->attach($expense);

        /** @var \App\Models\Application\Income */
        [$selfEmployed, $rentalIncome] = $trustee->incomes()->saveMany([
            Models\Income::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Income::selfEmployed(),
                'address_id' => $home->id,
                'abn' => '26577365221',
                'business_name' => 'The Trustee for T & N CURTIS FAMILY TRUST',
                'employment_job_status' => (string) Values\EmploymentJobStatus::selfEmployedOther(),
                'gross_annual_income' => 95_000,
                'net_monthly_amount' => 0,
                'income_situation' => (string) Values\IncomeSituation::current(),
                'nature_of_business' => 'Carpentry',
                'self_employed_date_registered_gst' => '2009-01-28',
                'self_employed_gst_registered' => YesNo::Yes->value,
                'start_date' => '2009-01-28',
                'end_date' => null,
            ]),

            Models\Income::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Income::rentalIncome(),
                'address_id' => $investmentAsset->address_id,
                'employment_job_status' => (string) Values\EmploymentJobStatus::otherIncome(),
                'income_period' => (string) Values\Frequency::weekly(),
                'income_situation' => (string) Values\IncomeSituation::secondary(),
                'investment_income' => 400,
                'net_monthly_amount' => 1_733.33,
                'start_date' => '2022-01-27',
                'end_date' => null,
            ]),
        ]);

        $rentalIncome->assets()->attach($investmentAsset);

        return $trustee;
    }
}
