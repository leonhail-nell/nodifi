<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use Faker\Generator as Faker;

$factory->define(LenderFacet::class, function (Faker $faker) {
    return [
        'lender_id' => factory(Lender::class),
        'name' => $faker->word(),
        'type' => $faker->slug(),
        'label' => $faker->sentence(),
        'summary' => $faker->paragraph(),
    ];
});
