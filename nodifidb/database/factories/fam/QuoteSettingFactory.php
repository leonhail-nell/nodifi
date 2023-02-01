<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\QuoteSetting;
use Faker\Generator as Faker;

$factory->define(QuoteSetting::class, fn (Faker $faker) => [
    'user_id' => 1,
    'active' => 1,
]);

$factory->state(QuoteSetting::class, 'consumer-asset', fn () => [
    'loan_product' => 'Consumer Asset',
]);

$factory->state(QuoteSetting::class, 'commercial-asset', fn () => [
    'loan_product' => 'Commercial Asset',
]);
