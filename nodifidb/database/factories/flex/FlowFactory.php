<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Flex\Flow;
use Faker\Generator as Faker;

$factory->define(Flow::class, function (Faker $faker) {
    return [
        'slug' => $faker->slug,
        'description' => $faker->sentence,
        'controller' => $faker->word,
        // 'config' => 'N/A' // not fillable.
    ];
});

$factory->afterCreating(Flow::class, function ($resource) {

    // hasMany
    $step = Helper::makeResource('steps');
    $resource->steps()->save($step);
    $resource->statuses()->save(Helper::makeResource('flow-statuses'));

    // hasManyThrough
    $step->statuses()->save(Helper::makeResource('step-statuses'));
    $step->save();

    // belongsToMany
    $resource->validationRules()->save(Helper::getRandomRecords('validation-rules'));
    $resource->fields()->save(Helper::getRandomRecords('fields'));

    $resource->save();
});
