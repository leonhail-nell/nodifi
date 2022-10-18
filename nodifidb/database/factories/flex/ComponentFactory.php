<?php

use App\Models\Flex\Component;
use Faker\Generator as Faker;

$factory->define(Component::class, function (Faker $faker) {
    return [
        'name' => $faker->name(),
    ];
});
