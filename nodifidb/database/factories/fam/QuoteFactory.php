<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Quote;
use Faker\Generator as Faker;

$factory->define(Quote::class, fn (Faker $faker) => [
    'quoteable_type' => 'quote-settings',
    'quoteable_id' => 1,
]);
