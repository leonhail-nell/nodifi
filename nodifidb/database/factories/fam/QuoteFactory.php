<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Quote;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Quote::class, function (Faker $faker) {
    return [
        'quoteable_type'   => 'quote-settings',
        'quoteable_id'     => 1,
    ];
});
