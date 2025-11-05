<?php

namespace Database\Factories\Application;

use App\Lenders\Integrations\FinanceOne\Enum\EntityType;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use Illuminate\Database\Eloquent\Factories\Factory;

class IncomeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'abn' => '85661663681',
            'additional_notes' => $this->faker->sentence(),
            'benefit_amount' => $this->faker->randomFloat(),
            'bonus_monthly_net' => $this->faker->randomFloat(),
            'business_name' => $this->faker->name(),
            'commission_monthly_net' => $this->faker->randomFloat(),
            'contact_person_direct_mobile' => $this->faker->e164PhoneNumber(),
            'depreciation' => $this->faker->randomFloat(),
            'employer_name' => $this->faker->name(),
            'employment_contact_person' => $this->faker->name(),
            'employment_contact_phone' => '1300989493',
            'employment_job_status' => $this->faker->randomElement(config('values.employment_job_statuses')),
            'employment_on_probation' => $this->faker->randomElement(config('values.boolean')),
            'end_date' => $this->faker->date(),
            'gross_annual_income' => $this->faker->randomFloat(),
            'income_additional_comments' => $this->faker->sentence(),
            'income_period' => $this->faker->randomElement(config('values.limited_frequencies')),
            'income_situation' => $this->faker->randomElement(config('values.income_situations')),
            'income_verification_method' => $this->faker->randomElement(config('values.income_verification_methods')),
            'investment_income' => $this->faker->randomFloat(),
            'job_title' => $this->faker->name(),
            'nature_of_business' => $this->faker->name(),
            'net_income' => $this->faker->randomFloat(),
            'net_standard_pay' => $this->faker->randomFloat(),
            'no_income_reason' => $this->faker->randomElement(config('values.no_income_reasons')),
            'other_benefit_description' => $this->faker->sentence(),
            'overtime_pay_monthly_net' => $this->faker->randomFloat(),
            'profit_before_tax_annual' => $this->faker->randomFloat(),
            'reporting_period' => $this->faker->randomElement(config('values.reporting_periods')),
            'revenue' => $this->faker->randomFloat(),
            'same_industry' => $this->faker->randomElement(config('values.boolean')),
            'self_employed_date_registered_abn' => $this->faker->date(),
            'self_employed_date_registered_gst' => $this->faker->date(),
            'self_employed_gst_registered' => $this->faker->randomElement(config('values.boolean')),
            'start_date' => $this->faker->date(),
            'estimated_term_in_months' => mt_rand(1, 12),
            'estimated_gap_before_in_weeks' => mt_rand(10, 40),
            'work_allowance_net_monthly' => $this->faker->randomFloat(),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function consumerIndividual()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::current(),
            'net_monthly_amount' => 12345,
            'employment_job_status' => 'Full-Time',
            'start_date' => '2016-08-01',
            'lender_plenti_industry' => 'FinancialServices',
            'lender_plenti_occupation' => 'CabinCrew',
            'employer_name' => "Vianca's Corporation",
            'gross_annual_income' => 54321,
            'employment_contact_person' => 'Abbigail Casper',
            'abn' => '98227389',
            'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
            'lender_pepper_occupation' => 'Local Government Legislator',
            'lender_wisr_occupation' => 'Director',
            'lender_wisr_industry' => 'Technology',
        ]);
    }

    public function currentPaygEmployment()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_situation' => (string) IncomeSituation::current(),
            'income_period' => (string) Frequency::monthly(),
            'net_monthly_amount' => 119442.0,
            'employment_job_status' => 'Full-Time',
            'start_date' => '2016-08-01',
            'end_date' => null,
            'lender_plenti_industry' => 'FinancialServices',
            'lender_plenti_occupation' => 'CabinCrew',
            'employer_name' => "Vianca's Corporation For Company",
            'gross_annual_income' => 678910,
            'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
            'lender_pepper_occupation' => 'Local Government Legislator',
            'lender_wisr_occupation' => 'Director',
            'lender_wisr_industry' => 'Technology',
            'job_title' => 'Web Developer',
            'nature_of_business' => 'Test Business',
            'business_name' => 'Quantum Inc',
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
        ]);
    }

    public function secondaryPaygEmployment()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_period' => (string) Frequency::monthly(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'employer_name' => 'Acme Company',
            'net_monthly_amount' => 119442.0,
            'net_standard_pay' => 9988,
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
        ]);
    }

    public function previousPaygEmployment()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::PAYGEmployment(),
            'income_period' => (string) Frequency::monthly(),
            'income_situation' => (string) IncomeSituation::previous(),
            'employer_name' => 'Acme Company',
            'net_monthly_amount' => 119442.0,
            'net_standard_pay' => 9988,
        ]);
    }

    public function selfEmployed()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::selfEmployed(),
        ]);
    }

    public function currentSelfEmployed()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::selfEmployed(),
            'income_situation' => (string) IncomeSituation::current(),
            'net_monthly_amount' => 12345,
            'employment_job_status' => 'Self-Employed - Company',
            'additional_notes' => 'This is test addition notes',
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
                'pepper' => [
                    'industry' => (string) IndustryType::financialAndInsuranceServices(),
                ],
            ],
            'job_title' => 'Web Developer',
        ]);
    }

    public function secondarySelfEmployed()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::selfEmployed(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'income_period' => (string) Frequency::monthly(),
            'gross_annual_income' => 54321,
            'net_monthly_amount' => 12345,
            'business_name' => 'Kramerica Industries',
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'nature_of_business' => 'Financial',
            'job_title' => 'Web Developer',
        ]);
    }

    public function secondaryAgePension()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::agePension(),
            'income_period' => (string) Frequency::monthly(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'benefit_amount' => 54321.0,
            'net_monthly_amount' => 54321.0,
        ]);
    }

    public function secondaryWorkersCompensations()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::workersCompensation(),
            'income_period' => (string) Frequency::fortnightly(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'net_income' => 123.0,
            'net_monthly_amount' => 266.5,
            'additional_notes' => 'This is test addition notes',
            'income_additional_comments' => 'Another test additional comments',
        ]);
    }

    public function secondarySuperannuation()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::superannuation(),
            'income_period' => (string) Frequency::weekly(),
            'income_situation' => (string) IncomeSituation::secondary(),
            'investment_income' => 123.0,
            'net_monthly_amount' => 266.5,
            'additional_notes' => 'This is test addition notes',
            'income_additional_comments' => 'Another test additional comments',
        ]);
    }

    public function centrelink()
    {
        return $this->state(fn () => [
            'kind_id' => (string) $this->faker->randomElement([
                IncomeKind::agePension(),
                IncomeKind::carerAllowance(),
                IncomeKind::childCareBenefit(),
                IncomeKind::defenceServicePension(),
                IncomeKind::disabilitySupportPension(),
                IncomeKind::familyAllowance(),
                IncomeKind::familyTaxBenefit(),
                IncomeKind::newstart(),
                IncomeKind::otherBenefits(),
                IncomeKind::parentingPayments(),
                IncomeKind::widowsAllowance(),
                IncomeKind::youthAllowance(),
            ]),
        ]);
    }

    public function rental()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::rentalIncome(),
        ]);
    }

    public function selfEmployedCompany()
    {
        return $this->state(fn () => [
            'employment_job_status' => (string) EmploymentJobStatus::selfEmployedCompany(),
        ]);
    }

    public function selfEmployedSoleTrader()
    {
        return $this->state(fn () => [
            'employment_job_status' => (string) EmploymentJobStatus::selfEmployedSoleTrader(),
        ]);
    }

    public function selfEmployedOther()
    {
        return $this->state(fn () => [
            'employment_job_status' => (string) EmploymentJobStatus::selfEmployedOther(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Income $income) {
            foreach (array_keys($income->getAttributes()) as $attribute) {
                $income->setAttribute($attribute, null);
            }
        });
    }

    public function currentBusinessIncome()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::businessIncome(),
            'abn' => '85661663681',
            'income_situation' => (string) IncomeSituation::current(),
            'net_monthly_amount' => 83333.33,
            'business_name' => 'Quantum and Time Inc',
            'start_date' => '2018-08-01',
            'end_date' => null,
            'income_period' => (string) Frequency::monthly(),
            'nature_of_business' => 'Test Business',
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::company(),
                ],
            ],
        ]);
    }

    public function currentCompanyDirectorIncome()
    {
        return $this->state(fn () => [
            'kind_id' => (string) IncomeKind::companyDirector(),
            'abn' => '85661663681',
            'income_situation' => (string) IncomeSituation::current(),
            'net_monthly_amount' => 83333.33,
            'business_name' => 'Quantum and Time Inc',
            'employment_job_status' => EmploymentJobStatus::selfEmployedCompany()->value,
            'start_date' => '2011-08-01',
            'end_date' => null,
            'income_period' => (string) Frequency::monthly(),
            'nature_of_business' => 'Test Business',
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::company(),
                ],
            ],
        ]);
    }

    public function current()
    {
        return $this->state(fn () => [
            'income_situation' => (string) IncomeSituation::current(),
            'end_date' => null,
        ]);
    }

    public function secondary()
    {
        return $this->state(fn () => [
            'income_situation' => (string) IncomeSituation::secondary(),
            'end_date' => null,
        ]);
    }

    public function previous()
    {
        return $this->state(fn () => [
            'income_situation' => (string) IncomeSituation::previous(),
        ]);
    }
}
