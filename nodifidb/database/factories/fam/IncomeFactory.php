<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Income;
use Faker\Generator as Faker;

$factory->define(Income::class, function (Faker $faker) {
    return [
        'abn'                               => $faker->ean8,
        'additional_notes'                  => $faker->sentence(),
        'benefit_amount'                    => $faker->randomFloat(),
        'bonus_monthly_net'                 => $faker->randomFloat(),
        'business_name'                     => $faker->name,
        'commission_monthly_net'            => $faker->randomFloat(),
        'contact_person_direct_mobile'      => $faker->e164PhoneNumber,
        'depreciation'                      => $faker->randomFloat(),
        'employer_name'                     => $faker->name,
        'employment_contact_person'         => $faker->name,
        'employment_job_status'             => $faker->randomElement(config('values.employment_job_statuses')),
        'employment_on_probation'           => $faker->randomElement(config('values.boolean')),
        'end_date'                          => $faker->date(),
        'gross_annual_income'               => $faker->randomFloat(),
        'income_additional_comments'        => $faker->sentence(),
        'income_period'                     => $faker->randomElement(config('values.limited_frequencies')),
        'income_situation'                  => $faker->randomElement(config('values.income_situations')),
        'income_verification_method'        => $faker->randomElement(config('values.income_verification_methods')),
        'investment_income'                 => $faker->randomFloat(),
        'job_title'                         => $faker->name,
        'nature_of_business'                => $faker->name,
        'net_income'                        => $faker->randomFloat(),
        'net_monthly_amount'                => $faker->randomFloat(),
        'net_standard_pay'                  => $faker->randomFloat(),
        'no_income_reason'                  => $faker->randomElement(config('values.no_income_reasons')),
        'other_benefit_description'         => $faker->sentence(),
        'overtime_pay_monthly_net'          => $faker->randomFloat(),
        'profit_before_tax_annual'          => $faker->randomFloat(),
        'reporting_period'                  => $faker->randomElement(config('values.reporting_periods')),
        'revenue'                           => $faker->randomFloat(),
        'same_industry'                     => $faker->randomElement(config('values.boolean')),
        'self_employed_date_registered_abn' => $faker->date(),
        'self_employed_date_registered_gst' => $faker->date(),
        'self_employed_gst_registered'      => $faker->randomElement(['yes', 'no']),
        'start_date'                        => $faker->date(),
        'estimated_term_in_months'          => mt_rand(1, 12),
        'estimated_gap_before_in_weeks'     => mt_rand(10, 40),
        'work_allowance_net_monthly'        => $faker->randomFloat(),
    ];
});

$factory->afterMaking(Income::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Income::class, function ($resource) {

    // belongsTo
    $resource->address()->associate(Helper::makeResource('addresses'));
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'incomes'],
        ['parent_kind_id', '<>', null],
    ]));

    // morphedByMany
    $resource->businesses()->save(Helper::makeResource('businesses'));
    $resource->people()->save(Helper::makeResource('people'));

    // morphToMany
    $resource->assets()->save(Helper::makeResource('assets'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
