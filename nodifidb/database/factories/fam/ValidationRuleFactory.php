<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Faker\Generator as Faker;

$factory->define(ValidationRule::class, function (Faker $faker) {
    return [
        'id' => $faker->unique()->word.'-'.strval(mt_rand(1, 29) + mt_rand(1, 29)),
        'active' => 1,
        'resource' => $faker->randomElement(['applications', 'loans', 'addresses']),
        'strict' => $faker->randomElement([0, 1]),
        'level' => $faker->randomElement(['record', 'field']),
        'name' => $faker->name,
        'value' => $faker->sentence(),
        'validator' => $faker->sentence(),
        'data' => json_encode([
            'name' => 'rule',
        ]),
    ];
});

$factory->state(ValidationRule::class, 'loans', [
    'resource' => 'loans',
]);

$factory->state(ValidationRule::class, 'lenient', [
    'strict' => '0',
]);

$factory->state(ValidationRule::class, 'record', [
    'level' => 'record',
]);

$factory->state(ValidationRule::class, 'individual-loan', function (Faker $faker) {
    return [
        'data' => [
            'validatable' => [
                'required' => [
                    [
                        'kinds' => ['2-5'], // Indivial (Loan)
                        'min' => 2,
                        'max' => null,
                    ],
                ],
                'optional' => [
                    [
                        'kinds' => ['2-6'], // Sole Trader (Loan)
                    ],
                ],
            ],
        ],
    ];
});

$factory->state(ValidationRule::class, 'personal-reference-part', function (Faker $faker) {
    return [
        'data' => [
            'related' => [
                'relationship' => 'childParts',
                'kinds' => ['3-12'], // Reference - Personal (Part)
            ],
        ],
    ];
});

//$factory->afterCreating(ValidationRule::class, function ($resource) {

    //// hasMany
    //$validation = Helper::makeResource('validations');

    //$validatableResources = ValidationEngine::getValidatableResources();
    //$validatableResource = CommonHelpers::randomize($validatableResources, 1);
    //$validatableResource = array_pop($validatableResource);

    //$validation->validatable()->associate(Helper::makeResource($validatableResource));
    //$validation->save();

    //$resource->validations()->save($validation);

    //// belongsTo
    //$resource->field()->associate(Helper::getRandomRecords('fields'));

    //// belongsToMany
    //$resource->flows()->save(Helper::makeResource('flows'));

    //$resource->save();
//});
