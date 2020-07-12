<?php

use App\Models\Flex\Layout;
use Faker\Generator as Faker;

$factory->define(Layout::class, function (Faker $faker) {
    return [
        'name' => $faker->name
    ];
});
