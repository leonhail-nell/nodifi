<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\ValidationRule;
use Faker\Generator as Faker;

$factory->define(ValidationRule::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->word().'-'.strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'active' => 1,
        'resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'strict' => $faker->randomElement([0, 1]),
        'level' => $faker->randomElement(['record', 'field']),
        'name' => $faker->name(),
        'value' => $faker->sentence(),
        'validator' => $faker->sentence(),
        'data' => json_encode([
            'name' => 'rule',
        ]),
    ];
});

$factory->state(ValidationRule::class, 'loans', fn () => [
    'resource' => 'loans',
]);

$factory->state(ValidationRule::class, 'lenient', fn () => [
    'strict' => '0',
]);

$factory->state(ValidationRule::class, 'record', fn () => [
    'level' => 'record',
]);

$factory->state(ValidationRule::class, 'laravel', fn () => [
    'validator' => 'Laravel',
]);

$factory->state(ValidationRule::class, 'related-required', fn () => [
    'validator' => 'RelatedRequired',
]);
