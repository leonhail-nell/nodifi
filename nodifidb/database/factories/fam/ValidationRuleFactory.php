<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\ValidationRule;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(ValidationRule::class, function (Faker $faker) {
    return [
        'resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'strict' => $faker->randomElement([0, 1]),
        'level' => $faker->randomElement(['record', 'field']),
        'name' => $faker->name,
        'value' => $faker->sentence(),
        'validator' => $faker->sentence(),
        'data' => json_encode([
            'name' => 'rule'
        ])
    ];
});

$factory->afterCreating(ValidationRule::class, function ($resource) {

    // hasMany
    $resource->validations()->save(Helper::makeResource('validations'));

    // belongsTo
    $resource->field()->associate(Helper::makeResource('fields'));

    // belongsToMany
    $resource->flows()->save(Helper::makeResource('flows'));

    $resource->save();
});
