<?php

use App\Models\Flex\Tag;
use Faker\Generator as Faker;

$factory->define(Tag::class, function (Faker $faker) {
    return [
        'name' => $faker->slug(),
    ];
});

$factory->state(Tag::class, 'invite', function (Faker $faker) {
    return [
        'name' => 'invite',
    ];
});
