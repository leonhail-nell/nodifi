<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\FactoryHelpers;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Loan;
use Faker\Generator as Faker;

$factory->define(Loan::class, function (Faker $faker) {
    return [
        'lead_purpose'                     => $faker->word,
        'lead_loan_amount'                 => $faker->randomFloat(),
        'client_ideal_repayment'           => $faker->randomFloat(),
        'requested_payment_frequency'      => $faker->word,
        'quoted_lender_selected'           => $faker->word,
        'quoted_term_months'               => $faker->randomDigit,
        'quoted_monthly_payments'          => $faker->randomFloat(),
        'quoted_payment_terms'             => $faker->word,
        'quoted_naf'                       => $faker->randomFloat(),
        'quoted_balloon'                   => $faker->randomFloat(),
        'quoted_base_rate'                 => $faker->randomFloat(),
        'quoted_customer_rate'             => $faker->randomFloat(),
        'quoted_broker_commission_inc_gst' => $faker->randomFloat(),
        'quoted_bank_fees'                 => $faker->randomFloat(),
        'quoted_broker_fee'                => $faker->randomFloat(),
        'quoted_account_fee'               => $faker->randomFloat(),
        'submission_comments'              => $faker->sentence(),
        'sale_type'                        => $faker->name,
        'sum_purchase_price'               => $faker->randomFloat(),
        'bank_bsb_number'                  => $faker->word,
        'bank_account_name'                => $faker->word,
        'bank_account_number'              => $faker->word,
        'personal_loan_reason'             => $faker->randomElement(config('values.person_loan_reasons')),
        'requested_broker_fee'             => $faker->randomFloat(),
        'requested_writing_rate'           => $faker->randomFloat(),
        'customer_discount_rate'           => $faker->randomFloat(),
        'quoted_results'                   => $faker->text,
        'budgeted_payment_amount'          => $faker->randomFloat(),
        'finance_for_business_purposes'    => $faker->randomElement(config('values.boolean')),
    ];
});

$factory->afterMaking(Loan::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Loan::class, function ($resource) {

    // belongsTo
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'loans'],
        ['parent_kind_id', '<>', null],
    ]));

    // morphedToMany
    // ! [FLEX1-569]
    // $resource->businesses()->save(Helper::makeResource('businesses'));
    // $resource->people()->save(Helper::makeResource('people'));
    // $resource->references()->save(Helper::makeResource('references'));
    $resource->childParts()->save(FactoryHelpers::makePart('child', 'businesses'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
