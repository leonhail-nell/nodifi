<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeEnum;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;
use Faker\Generator as Faker;

$factory->define(Income::class, fn (Faker $faker) => [
    'abn' => $faker->ean8(),
    'additional_notes' => $faker->sentence(),
    'benefit_amount' => $faker->randomFloat(),
    'bonus_monthly_net' => $faker->randomFloat(),
    'business_name' => $faker->name(),
    'commission_monthly_net' => $faker->randomFloat(),
    'contact_person_direct_mobile' => '1300989493',
    'depreciation' => $faker->randomFloat(),
    'employer_name' => $faker->name(),
    'employment_contact_person' => $faker->name(),
    'employment_contact_phone' => '1300989493',
    'employment_job_status' => $faker->randomElement(config('values.employment_job_statuses')),
    'employment_on_probation' => $faker->randomElement(config('values.boolean')),
    'end_date' => $faker->date(),
    'gross_annual_income' => $faker->randomFloat(),
    'income_additional_comments' => $faker->sentence(),
    'income_period' => $faker->randomElement(config('values.limited_frequencies')),
    'income_situation' => $faker->randomElement(config('values.income_situations')),
    'income_verification_method' => $faker->randomElement(config('values.income_verification_methods')),
    'investment_income' => $faker->randomFloat(),
    'job_title' => $faker->name(),
    'nature_of_business' => $faker->name(),
    'net_income' => $faker->randomFloat(),
    'net_standard_pay' => $faker->randomFloat(),
    'no_income_reason' => $faker->randomElement(config('values.no_income_reasons')),
    'other_benefit_description' => $faker->sentence(),
    'overtime_pay_monthly_net' => $faker->randomFloat(),
    'profit_before_tax_annual' => $faker->randomFloat(),
    'reporting_period' => $faker->randomElement(config('values.reporting_periods')),
    'revenue' => $faker->randomFloat(),
    'same_industry' => $faker->randomElement(config('values.boolean')),
    'self_employed_date_registered_abn' => $faker->date(),
    'self_employed_date_registered_gst' => $faker->date(),
    'self_employed_gst_registered' => $faker->randomElement(config('values.boolean')),
    'start_date' => $faker->date(),
    'estimated_term_in_months' => mt_rand(1, 12),
    'estimated_gap_before_in_weeks' => mt_rand(10, 40),
    'work_allowance_net_monthly' => $faker->randomFloat(),
    'lender_wisr_occupation' => $faker->randomElement(Occupation::toValues()),
    'lender_wisr_industry' => $faker->randomElement(Industry::toValues()),
]);

$factory->state(Income::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(Income::class, 'consumer-individual', fn () => [
    'kind_id' => IncomeEnum::paygEmployment()->value,
    'income_situation' => IncomeSituation::current()->value,
    'net_monthly_amount' => 12345,
    'employment_job_status' => 'Full-Time',
    'start_date' => '2016-08-01',
    'lender_plenti_industry' => 'FinancialServices',
    'lender_plenti_occupation' => 'CabinCrew',
    'employer_name' => "Vianca's Corporation",
    'gross_annual_income' => 54321,
    'employment_contact_person' => 'Abbigail Casper',
    'employment_contact_phone' => '1300989493',
    'abn' => '98227389',
    'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
    'lender_pepper_occupation' => 'Local Government Legislator',
    'lender_wisr_occupation' => 'Administration',
    'lender_wisr_industry' => 'Government',
]);

$factory->state(Income::class, 'current-payg-employment', fn () => [
    'kind_id' => IncomeEnum::paygEmployment()->value,
    'income_situation' => IncomeSituation::current()->value,
    'income_period' => Frequency::monthly()->value,
    'net_monthly_amount' => 119442.00,
    'employment_job_status' => 'Full-Time',
    'start_date' => '2016-08-01',
    'end_date' => null,
    'lender_plenti_industry' => 'FinancialServices',
    'lender_plenti_occupation' => 'CabinCrew',
    'employer_name' => "Vianca's Corporation For Company",
    'employment_contact_phone' => '1300989493',
    'gross_annual_income' => 678910,
    'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
    'lender_pepper_occupation' => 'Local Government Legislator',
    'lender_wisr_occupation' => 'Administration',
    'lender_wisr_industry' => 'Government',
]);

$factory->state(Income::class, 'secondary-payg-employment', fn () => [
    'kind_id' => IncomeEnum::paygEmployment()->value,
    'income_period' => Frequency::monthly()->value,
    'income_situation' => IncomeSituation::secondary()->value,
    'employer_name' => 'Acme Company',
    'net_monthly_amount' => 119442.00,
    'net_standard_pay' => 9988,
]);

$factory->state(Income::class, 'previous-payg-employment', fn () => [
    'kind_id' => IncomeEnum::paygEmployment()->value,
    'income_period' => Frequency::monthly()->value,
    'income_situation' => IncomeSituation::previous()->value,
    'employer_name' => 'Acme Company',
    'net_monthly_amount' => 119442.00,
    'net_standard_pay' => 9988,
]);

$factory->state(Income::class, 'current-self-employed', fn () => [
    'kind_id' => IncomeEnum::selfEmployed()->value,
    'income_situation' => IncomeSituation::current()->value,
    'net_monthly_amount' => 12345,
    'additional_notes' => 'This is test addition notes',
    'business_name' => 'Kramerica Industries',
]);

$factory->state(Income::class, 'secondary-self-employed', fn () => [
    'kind_id' => IncomeEnum::selfEmployed()->value,
    'income_situation' => IncomeSituation::secondary()->value,
    'income_period' => Frequency::monthly()->value,
    'gross_annual_income' => 54321,
    'net_monthly_amount' => 12345,
    'business_name' => 'Kramerica Industries',
]);

$factory->state(Income::class, 'secondary-age-pension', fn () => [
    'kind_id' => IncomeEnum::agePension()->value,
    'income_period' => Frequency::monthly()->value,
    'income_situation' => IncomeSituation::secondary()->value,
    'benefit_amount' => 54321.00,
    'net_monthly_amount' => 54321.00,

]);

$factory->state(Income::class, 'secondary-workers-compensations', fn () => [
    'kind_id' => IncomeEnum::workersCompensation()->value,
    'income_period' => Frequency::fortnightly()->value,
    'income_situation' => IncomeSituation::secondary()->value,
    'net_income' => 123.00,
    'net_monthly_amount' => 266.50,
    'additional_notes' => 'This is test addition notes',
    'income_additional_comments' => 'Another test additional comments',
]);

$factory->state(Income::class, 'secondary-superannuation', fn () => [
    'kind_id' => IncomeEnum::superannuation()->value,
    'income_period' => Frequency::weekly()->value,
    'income_situation' => IncomeSituation::secondary()->value,
    'investment_income' => 123.00,
    'net_monthly_amount' => 266.50,
    'additional_notes' => 'This is test addition notes',
    'income_additional_comments' => 'Another test additional comments',
]);

$factory
    ->state(Income::class, 'null', fn () => [])
    ->afterMakingState(Income::class, 'null', function (Income $income) {
        foreach (array_keys($income->getAttributes()) as $attribute) {
            $income->setAttribute($attribute, null);
        }
    });
