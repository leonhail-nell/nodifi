<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Box;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Box::class, function (Faker $faker) {
    return [
        'folder' => $faker->randomNumber(), // no folder relationship yet
        'b2c_folder' => $faker->randomNumber(),
    ];
});

$factory->state(Box::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Box::class, 'null', [])
    ->afterMakingState(Box::class, 'null', function (Box $box) {
        foreach (array_keys($box->getAttributes()) as $attribute) {
            $box->setAttribute($attribute, null);
        }
    });
