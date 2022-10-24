<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Lender;
use Faker\Generator as Faker;

$factory->define(LenderQuoteAlgorithm::class, function (Faker $faker) {
    return [
        'lender_id' => factory(Lender::class),
        'slug' => 'nod-asset-'.$faker->unique()->slug()
    ];
});
