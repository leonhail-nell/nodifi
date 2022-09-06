<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\QuoteSetting;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(QuoteSetting::class, function (Faker $faker) {
    return [
        'user_id'   => 1,
        'active'    => 1,
    ];
});

$factory->state(QuoteSetting::class, 'consumer-asset', function () {
    return [
        'loan_product' => 'Consumer Asset',
    ];
});

$factory->state(QuoteSetting::class, 'commercial-asset', function () {
    return [
        'loan_product' => 'Commercial Asset',
    ];
});
