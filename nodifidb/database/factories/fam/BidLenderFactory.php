<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(BidLender::class, function (Faker $faker) {
    return [
        'bid_id' => factory(Bid::class),
        'lender_type' => 'Primary',
        'lender_name' => $faker->randomElement(['Plenti', 'Macquarie', 'Pepper', 'Westpac']),
        'lender_logo_class' => 'lender-logo-plenti',
        'loan_term' => $faker->randomElement([12, 24, 36, 48, 60, 72, 84]),
        'balloon_amount' => $faker->numberBetween(600, 900),
        'rate_range_from' => 5.45,
        'rate_range_to' => 7.45,
        'payment_range_from' => 604.16,
        'payment_range_to' => 633.32,
        'required_loan_amount' => 30000.00,
        'loan_fees_amount' => 1149.00,
        'total_loan_amount' => 31149.00,
        'total_cost_range_from' => 36249.81,
        'total_cost_range_to' => 37999.33,
        'brokerage_commission_from' => 0.00,
        'brokerage_commission_to' => 1478.34,
        'origination_fee' => 650.00,
        'establishment_fee' => 499.00,
        'risk_fee' => 499.00,
        'ppsr_fee' => 0.00,
        'monthly_account_fee' => 9.90,
        'payment_terms' => 'In Arrears',
        'base_rate' => 9.50,
        'customer_rate' => 9.50,
        'brokerage_commission' => 7890.00,
        'total_commission' => 3479.00,
        'monthly_payment' => 6579.00,
    ];
});

$factory->state(BidLender::class, 'alternative', fn () => [
    'lender_type' => 'Alternative',
]);

$factory
    ->state(BidLender::class, 'with-application', [])
    ->afterMakingState(BidLender::class, 'with-application', fn () => [
        'bid_id' => FactoryHelpers::factory('bids')->make([
            'application_id' => FactoryHelpers::factory('applications'),
        ]),
    ]);

$factory
    ->state(BidLender::class, 'null', [])
    ->afterMakingState(BidLender::class, 'null', function (BidLender $bidLender) {
        foreach (array_keys($bidLender->getAttributes()) as $attribute) {
            $bidLender->setAttribute($attribute, null);
        }
    });
