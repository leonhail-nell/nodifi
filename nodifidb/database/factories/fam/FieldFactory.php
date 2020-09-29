<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Field;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Field::class, function (Faker $faker) {
    return [
        'record_type' => $faker->name,
        'name'        => $faker->name,
        'label'       => $faker->name,
    ];
});

$factory->afterCreating(Field::class, function ($resource) {

    // hasMany
    $resource->validations()->save(Helper::makeResource('validations'));
    $resource->validationRules()->save(Helper::makeResource('validation-rules'));
    $resource->flows()->save(Helper::makeResource('flows'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
