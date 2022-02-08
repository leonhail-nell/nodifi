<?php

use App\Models\Flex\Flow;
use Faker\Generator as Faker;

$factory->define(Flow::class, function (Faker $faker) {
    return [
        'slug' => $faker->slug,
        'description' => $faker->sentence,
        'controller' => $faker->word,
        // 'config' => 'N/A' // not fillable.
    ];
});
