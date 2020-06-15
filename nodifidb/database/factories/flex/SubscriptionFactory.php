<?php

use Faker\Generator as Faker;

$factory->define(App\Models\Flex\Subscription::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});
