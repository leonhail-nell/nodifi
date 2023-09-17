<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum\Address\AddressPurposeType;
use App\Lenders\Integrations\Westpac\Enum\Address\BusinessPremisesStatus;
use App\Lenders\Integrations\Westpac\Enum\BrokerageDetails\FirmType;
use App\Lenders\Integrations\Westpac\Enum\DealType;
use App\Lenders\Integrations\Westpac\Enum\FinancedGoodType;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use App\Lenders\Integrations\Westpac\Enum\Loan\FinanceType;
use App\Lenders\Integrations\Westpac\Enum\OtherFinancedGood\SubFinancedGoodType;
use App\Lenders\Integrations\Westpac\Enum\PaymentPeriod\RepaymentIn;
use App\Lenders\Integrations\Westpac\Enum\TrustApplicant\TrustType;
use App\Models\Application\Address;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

/**
 * This scenario is based on application 9786127b-33cd-4b0d-a30f-ab1cac0f908c on the LoanMarket tenant.
 *
 * Figures and individual names have been obfuscated for PII preservation.
 */
class TrustApplicantWithPrivateMotorVehicle extends SubmissionScenarioSeeder
{
    protected Address $businessAddress;

    protected function createLoan(): Models\Loan
    {
        return $this->application->loan()->save(
            Models\Loan::make([
                'kind_id' => (string) Kinds\Loan::trust(),
                'loan_type' => (string) Values\LoanType::assetFinance(),
                'sale_type' => (string) Values\SaleType::dealer(),
                'finance_for_business_purposes' => YesNo::Yes->value,
                'lender' => [
                    'westpac' => [
                        'dealType' => DealType::RapidDecisioningMotorVehicle,
                        'financeType' => FinanceType::CommercialLoan,
                        'firmType' => FirmType::PtyLtd,
                        'repaymentIn' => RepaymentIn::Arrears,
                    ],
                ],
                'requested_required_loan_amount' => 70_000,
                'requested_payment_frequency' => (string) Values\Frequency::monthly(),
                'requested_balloon' => 0,
                'actual_required_loan_amount' => 70_000,
                'actual_payment_frequency' => (string) Values\Frequency::monthly(),
                'quoted_term_months' => 60,
                'quoted_monthly_payments' => 1_453.80,
                'quoted_payment_terms' => (string) Values\PaymentTerm::inArrears(),
                'quoted_naf' => 70_450,
                'quoted_balloon' => 14_000,
                'quoted_base_rate' => 7.49,
                'quoted_customer_rate' => 8.75,
                'quoted_broker_commission_inc_gst' => 2_325.05,
                'quoted_bank_fees' => 225,
                'quoted_broker_fee' => 225,
                'actual_total_amount_financed' => 70_450,
            ])
        );
    }

    protected function createPurchases(): void
    {
        $this->application->purchases()->save(
            Models\Purchase::make([
                'kind_id' => (string) Kinds\Purchase::motorVehicle(),
                'purchase_price' => 70_000,
                'required_loan_amount' => 70_000,
                'condition' => (string) Values\Condition::new(),
                'year_of_manufacture' => 2023,
                'make' => 'Toyota',
                'model' => 'Hilux',
                'vendor_known' => YesNo::No->value,
                'lender' => [
                    'westpac' => [
                        'financedGoodType' => FinancedGoodType::Other,
                        'subFinancedGoodType' => SubFinancedGoodType::OtherOther,
                    ],
                ],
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

        Models\Reference::create([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Reference::accountant(),
            'address_id' => Models\Address::create([
                'application_id' => $this->application->id,
                'street_number' => 'L1/277',
                'street_name' => 'Accounting',
                'street_type' => 'Road',
                'suburb' => 'Werribee',
                'state' => (string) Values\State::victoria(),
                'postcode' => '3030',
            ])->id,
            'name' => 'Optimised Accounting',
            'business_name' => 'Optimised Accounting',
            'is_business' => YesNo::Yes->value,
            'phone' => '0387409590',
            'date' => '2023-09-13',
            'relationship' => (string) Values\Relationship::accountant(),
        ]);

        AddApplicationPart::make($this->application)
            ->add($trust)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($trustee)
            ->to($trust)
            ->as(Kinds\Part::trustee())
            ->save();

        AddApplicationPart::make($this->application)
            ->add($director)
            ->to($trustee)
            ->as(Kinds\Part::director())
            ->save();
    }

    private function scaffoldTrust(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $trust = $this->application->businesses()->create([
            'kind_id' => (string) Kinds\Business::trust(),
            'business_legal_name' => 'D & N Taula Family Trust',
            'abn_number' => '66528746084',
            'registered_business_name' => 'Steelgood Fixing',
            'nature_of_business' => 'Construction',
            'date_registered_abn' => '2021-07-28',
            'date_registered_gst' => '2021-07-28',
            'lender' => [
                'westpac' => [
                    'industry' => Industry::ConstructionMaterialMiningNec,
                    'trustType' => TrustType::DiscretionaryTrust,
                ],
            ],
        ]);

        $this->businessAddress = $trust->addresses()->save(Models\Address::make([
            'application_id' => $this->application->id,
            'street_number' => '26',
            'street_name' => 'Nodifi',
            'street_type' => 'Road',
            'suburb' => 'Netley',
            'state' => 'Victoria',
            'postcode' => '3029',
            'country' => 'Australia',
            'lender' => [
                'westpac' => [
                    'addressType' => AddressPurposeType::Residential,
                    'businessPremisesStatus' => BusinessPremisesStatus::RunFromHome,
                ],
            ],
        ]));

        $trust->incomes()->save(Models\Income::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Income::businessIncome(),
            'depreciation' => 0,
            'income_situation' => (string) Values\IncomeSituation::current(),
            'income_verification_method' => (string) Values\IncomeVerificationMethod::fullDocumentation(),
            'net_monthly_amount' => 11_000.00,
            'profit_before_tax_annual' => 130_000,
            'reporting_period' => (string) Values\ReportingPeriod::previousFY(),
            'revenue' => 240_000,
            'primary_income_split' => 100,
        ]));

        $trust->assets()->saveMany([
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::businessAccount(),
                'asset_value' => 18_000,
                'financial_institution' => (string) Values\FinancialInstitution::CBA(),
            ]),
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::otherNotListed(),
                'asset_value' => 14_000,
                'description_other' => 'Accounts Receivable',
            ]),
        ]);

        /** @var \App\Models\Application\Liability */
        [$liability, $loan] = $trust->liabilities()->saveMany([
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::otherLiability(),
                'amount_owing' => 7_000,
                'description_other' => 'ATO - ICA & GST',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ATO',
                'to_be_paid_out' => YesNo::No->value,
            ]),
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::otherLoan(),
                'amount_financed' => 25_000,
                'amount_owing' => 26_000,
                'description_other' => 'Beneficiary Loan',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'Other',
                'to_be_paid_out' => YesNo::No->value,
            ]),
        ]);

        $trust->expenses()->attach($liability->expenses()->save(Models\Expense::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Expense::otherExpense(),
            'payment_amount' => 0,
            'payment_frequency' => (string) Values\Frequency::monthly(),
            'financial_institution' => 'Other',
            'other_institution' => 'ATO',
            'to_be_paid_out' => YesNo::No->value,
        ])));

        $trust->expenses()->attach($loan->expenses()->save(Models\Expense::make([
            'application_id' => $this->application->id,
            'kind_id' => (string) Kinds\Expense::otherLoan(),
            'payment_amount' => 0,
            'payment_frequency' => (string) Values\Frequency::monthly(),
            'financial_institution' => 'Other',
            'other_institution' => 'Other',
            'to_be_paid_out' => YesNo::No->value,
        ])));

        return $trust;
    }

    private function scaffoldTrustee(): Models\Business
    {
        /** @var \App\Models\Application\Business */
        $trustee = $this->application->businesses()->create([
            'kind_id' => (string) Kinds\Business::company(),
            'business_legal_name' => 'Steelgood Fixing Pty Ltd',
            'acn_number' => '652370940',
            'lender' => [
                'westpac' => [
                    'industry' => Industry::ConstructionMaterialMiningNec,
                    'trustType' => TrustType::DiscretionaryTrust,
                ],
            ],
        ]);

        $trustee->addresses()->attach($this->businessAddress);

        return $trustee;
    }

    private function scaffoldDirector(): Models\Person
    {
        /** @var \App\Models\Application\Person */
        $director = $this->application->people()->create([
            'kind_id' => (string) Kinds\Person::individual(),
            'first_name' => 'Reuben',
            'last_name' => 'Fisher',
            'date_of_birth' => '1976-07-12',
            'marital_status' => (string) Values\MaritalStatus::married(),
            'number_of_dependants' => 5,
            'age_of_dependants' => '20,19,17,14,12',
            'mobile_phone' => '0489614400',
            'email' => 'reuben.fisher@nodifi.test',
            'primary_country_of_citizenship' => (string) Values\Country::australia(),
            'previous_bankrupt' => YesNo::No->value,
            'medicare_number' => '3870649339',
            'medicare_expiry' => '2025-09-30',
            'medicare_colour_of_card' => (string) Values\MedicareColourOfCard::green(),
            'medicare_position_on_card' => '3',
            'drivers_licence_number' => '058242107',
            'drivers_licence_state' => (string) Values\State::victoria(),
            'drivers_licence_card_number' => 'D7300133',
            'drivers_licence_expiry' => '2024-09-21',
            'passport_number' => 'PB1860742',
            'passport_expiry' => '2032-02-04',
            'passport_issue_date' => '2022-02-04',
            'passport_country_of_issue' => (string) Values\Country::australia(),
            'gender' => (string) Values\Gender::male(),
            'credit_status' => (string) Values\CreditStatus::noInfringements(),
            'comprehensive_credit_score' => 1100,
        ]);

        /** @var \App\Models\Application\Asset[] */
        $assets = $director->assets()->saveMany([
            // 0
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::motorVehicle(),
                'asset_description' => '2008 Kia Grand Carnivale',
                'asset_value' => 20_000,
                'make' => 'Kia Grand Carnivale',
                'year_of_manufacture' => '2008',
            ]),

            // 1
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::motorVehicle(),
                'asset_description' => '1998 Ford Ute (Large)',
                'asset_value' => 5_000,
                'make' => 'Ford Ute',
                'year_of_manufacture' => '1998',
            ]),

            // 2
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ING Account 1',
                'asset_value' => 1.00,
                'bank_account_name' => 'Mr Reuben Fisher',
                'bank_account_number' => '11330768',
                'bsb_number' => '923100',
                'description_other' => 'ING Account 1',
                'financial_institution' => (string) Values\FinancialInstitution::ING(),
            ]),

            // 3
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 1',
                'asset_value' => 900.00,
                'bank_account_name' => 'Reuben Fisher',
                'bank_account_number' => '002496727',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 1',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 4
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 2',
                'asset_value' => 400.00,
                'bank_account_name' => 'R & A Fisher',
                'bank_account_number' => '013279462',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 2',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 5
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 3',
                'asset_value' => 1_200.00,
                'bank_account_name' => 'Reuben Fisher',
                'bank_account_number' => '009239362',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 3',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 6
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'Commonwealth Bank Account 1',
                'asset_value' => 6_300.00,
                'bank_account_name' => 'STEELGOOD STEELFIXING PTY LTD AS TRUSTEES FOR D & N TAULA FAMILY TRUST',
                'bank_account_number' => '11532726',
                'bsb_number' => '063622',
                'description_other' => 'Commonwealth Bank Account 1',
                'financial_institution' => (string) Values\FinancialInstitution::CBA(),
            ]),

            // 7
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 4',
                'asset_value' => 50.00,
                'bank_account_name' => 'R Fisher',
                'bank_account_number' => '015723525',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 4',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 8
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 5',
                'asset_value' => 1_250.00,
                'bank_account_name' => 'Alayna Fisher and Reuben Fisher',
                'bank_account_number' => '006951627',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 5',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 9
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 6',
                'asset_value' => 200.00,
                'bank_account_name' => 'R & A Fisher',
                'bank_account_number' => '015670601',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 6',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 10
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 7',
                'asset_value' => 1_500.00,
                'bank_account_name' => 'Reuben Fisher and Alayna Fisher',
                'bank_account_number' => '009916565',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 7',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 11
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ME Bank Account 8',
                'asset_value' => 1_500.00,
                'bank_account_name' => 'Reuben Fisher',
                'bank_account_number' => '008410112',
                'bsb_number' => '944600',
                'description_other' => 'ME Bank Account 8',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'ME Bank',
            ]),

            // 12
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'ING Account 2',
                'asset_value' => 4_000.00,
                'bank_account_name' => 'Mrs Alayna Fisher & Mr Reuben Fisher',
                'bank_account_number' => '179209196',
                'bsb_number' => '923100',
                'description_other' => 'ING Account 2',
                'financial_institution' => (string) Values\FinancialInstitution::ING(),
            ]),

            // 13
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::personalAccount(),
                'asset_description' => 'NAB Account 1',
                'asset_value' => 2_500.00,
                'bank_account_name' => 'Reuben Emery Fisher Alayna Evie Fisher',
                'bank_account_number' => '930134708',
                'bsb_number' => '083064',
                'description_other' => 'NAB Account 1',
                'financial_institution' => (string) Values\FinancialInstitution::NAB(),
            ]),

            // 14
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::superannuation(),
                'asset_description' => 'Superannuation',
                'asset_value' => 27_500.00,
                'description_other' => 'CBUS',
                'financial_institution' => (string) Values\FinancialInstitution::other(),
                'other_institution' => 'CBUS',
            ]),

            // 15
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::homeContents(),
                'asset_value' => 100_000.00,
                'description_other' => 'Owns',
            ]),

            // 16
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::investmentProperty(),
                'asset_value' => 150_000.00,
                'asset_description' => 'Owner Primary',
                'description_other' => 'Owns',
            ]),

            // 17
            Models\Asset::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Asset::investmentProperty(),
                'asset_value' => 600_000.00,
                'asset_description' => 'Owner Primary',
                'description_other' => 'Owns',
            ]),
        ]);

        /** @var \App\Models\Application\Income[] */
        [$selfEmployed, $rental1, $rental2] = $director->incomes()->saveMany([
            // 0
            Models\Income::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Income::selfEmployed(),
                'employment_job_status' => (string) Values\EmploymentJobStatus::selfEmployedSoleTrader(),
                'gross_annual_income' => 130_000,
                'income_period' => (string) Values\Frequency::annual(),
                'income_situation' => (string) Values\IncomeSituation::current(),
                'nature_of_business' => 'SteelGood Steelfixing Atf D & N Taula Family Trust',
                'reporting_period' => (string) Values\ReportingPeriod::currentFYYTD(),
                'start_date' => '2005-01-01',
                'lender' => [
                    'westpac' => [
                        'currentOccupation' => 'Industrial Building Construction',
                    ],
                ],
                'primary_income_split' => 100,
            ]),

            // 1
            Models\Income::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Income::rentalIncome(),
                'address_id' => Models\Address::create([
                    'application_id' => $this->application->id,
                    'street_number' => '22',
                    'street_name' => 'Investment',
                    'street_type' => 'Road',
                    'suburb' => 'South Kalgoorlie',
                    'state' => (string) Values\State::westernAustralia(),
                    'postcode' => '6430',
                    'country' => (string) Values\Country::australia(),
                ])->id,
                'employment_job_status' => (string) Values\EmploymentJobStatus::otherIncome(),
                'income_period' => (string) Values\Frequency::monthly(),
                'income_situation' => (string) Values\IncomeSituation::secondary(),
                'investment_income' => 2_000,
                'net_monthly_amount' => 2_000,
                'start_date' => '2023-03-16',
                'lender' => [
                    'westpac' => [
                        'currentOccupation' => 'Construction',
                    ],
                ],
                'primary_income_split' => 100,
            ]),

            // 2
            Models\Income::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Income::rentalIncome(),
                'address_id' => Models\Address::create([
                    'application_id' => $this->application->id,
                    'street_number' => '220',
                    'street_name' => 'Investment',
                    'street_type' => 'Road',
                    'suburb' => 'Hoppers Crossing',
                    'state' => (string) Values\State::westernAustralia(),
                    'postcode' => '3029',
                    'country' => (string) Values\Country::australia(),
                ])->id,
                'employment_job_status' => (string) Values\EmploymentJobStatus::otherIncome(),
                'income_period' => (string) Values\Frequency::monthly(),
                'income_situation' => (string) Values\IncomeSituation::secondary(),
                'investment_income' => 1_600,
                'net_monthly_amount' => 1_600,
                'start_date' => '2023-03-16',
                'lender' => [
                    'westpac' => [
                        'currentOccupation' => 'Industrial Building Construction',
                    ],
                ],
                'primary_income_split' => 100,
            ]),
        ]);

        /** @var \App\Models\Application\Income $rental1 */
        $assets[16]->incomes()->save($rental1);

        /** @var \App\Models\Application\Income $rental2 */
        $assets[17]->incomes()->save($rental2);

        $director->occupancies()->saveMany([
            Models\Occupancy::make([
                'application_id' => $this->application->id,
                'address_id' => Models\Address::create([
                    'application_id' => $this->application->id,
                    'street_number' => '26',
                    'street_name' => 'Occupancy',
                    'street_type' => 'Street',
                    'suburb' => 'Tarneit',
                    'state' => (string) Values\State::victoria(),
                    'postcode' => '3029',
                    'country' => (string) Values\Country::australia(),
                ])->id,
                'start_date' => '2021-08-01',
                'residential_situation' => (string) Values\ResidentialSituation::renterAgent(),
                'occupancy_situation' => (string) Values\OccupancySituation::current(),
            ]),

            Models\Occupancy::make([
                'application_id' => $this->application->id,
                'address_id' => Models\Address::create([
                    'application_id' => $this->application->id,
                    'street_number' => '878',
                    'street_name' => 'Occupancy',
                    'street_type' => 'Street',
                    'suburb' => 'Tarneit',
                    'state' => (string) Values\State::victoria(),
                    'postcode' => '3029',
                    'country' => (string) Values\Country::australia(),
                ])->id,
                'start_date' => '2018-09-01',
                'end_date' => '2021-07-31',
                'residential_situation' => (string) Values\ResidentialSituation::renterAgent(),
                'occupancy_situation' => (string) Values\OccupancySituation::previous(),
            ]),

            Models\Occupancy::make([
                'application_id' => $this->application->id,
                'address_id' => $rental2->address_id,
                'start_date' => '2008-08-01',
                'end_date' => '2018-08-31',
                'residential_situation' => (string) Values\ResidentialSituation::mortgageOwnerOccupied(),
                'occupancy_situation' => (string) Values\OccupancySituation::previous(),
            ]),
        ]);

        /** @var \App\Models\Application\Liability[] */
        $liabilities = $director->liabilities()->saveMany([
            // 0
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 160_000,
                'amount_owing' => 159_000,
                'financial_institution' => (string) Values\FinancialInstitution::NAB(),
                'liability_description' => 'Investment - Residential',
                'loan_account_number' => '953444529',
            ]),

            // 1
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 210_000,
                'amount_owing' => 210_000,
                'financial_institution' => (string) Values\FinancialInstitution::NAB(),
                'liability_description' => 'Investment - Residential',
                'loan_account_number' => '198646330',
            ]),

            // 2
            Models\Liability::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Liability::storeCard(),
                'amount_owing' => 0,
                'credit_limit' => 3_000,
                'loan_account_number' => '1569153',
            ]),
        ]);

        $assets[16]->liabilities()->save($liabilities[0]);
        $assets[17]->liabilities()->save($liabilities[1]);

        /** @var \App\Models\Application\Expense[] */
        $expenses = $director->expenses()->saveMany([
            // 0
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 1_000,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'financial_institution' => (string) Values\FinancialInstitution::NAB(),
            ]),

            // 1
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 300,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'financial_institution' => (string) Values\FinancialInstitution::NAB(),
            ]),

            // 2
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::livingExpenses(),
                'payment_amount' => 4_500,
                'payment_frequency' => (string) Values\Frequency::monthly(),
                'living_food_and_clothing' => 1_250,
                'living_transport' => 300,
                'living_lifestyle' => 800,
                'living_tv_and_communications' => 250,
                'living_education' => 500,
                'living_other_living_expenses' => 1_400,
            ]),

            // 3
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::renterAgent(),
                'payment_amount' => 3_900,
                'payment_frequency' => (string) Values\Frequency::monthly(),
            ]),

            // 4
            Models\Expense::make([
                'application_id' => $this->application->id,
                'kind_id' => (string) Kinds\Expense::storeCard(),
                'payment_amount' => 100,
                'payment_frequency' => (string) Values\Frequency::monthly(),
            ]),
        ]);

        $liabilities[0]->expenses()->attach($expenses[0]);
        $assets[16]->expenses()->attach($expenses[0]);

        $liabilities[1]->expenses()->attach($expenses[1]);
        $assets[17]->expenses()->attach($expenses[1]);

        $liabilities[2]->expenses()->attach($expenses[4]);

        return $director;
    }
}
