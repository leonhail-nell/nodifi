<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Location;
use Faker\Generator as Faker;

$factory->define(Location::class, fn (Faker $faker) => [
    'name' => $faker->name(),
    'postcode' => $faker->numberBetween(1000, 9999),
    'locality' => $faker->locale(),
    'state_abr' => $faker->stateAbbr(),
    'country' => $faker->country(),
]);

$factory->state(Location::class, 'with-application', []);

$factory
    ->state(Location::class, 'null', fn () => [])
    ->afterMakingState(Location::class, 'null', function (Location $location) {
        foreach (array_keys($location->getAttributes()) as $attribute) {
            $location->setAttribute($attribute, null);
        }
    });
