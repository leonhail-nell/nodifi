<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Part;
use Faker\Generator as Faker;

$factory->define(Part::class, function (Faker $faker) {
    return [
        'priority' => mt_rand(0, 4),
    ];
});

$factory->state(Part::class, 'consumer-individual', fn () => [
    'kind_id' => '3-2',
    'priority' => 1,
]);
