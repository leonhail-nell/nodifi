<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Part;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Part::class, function (Faker $faker) {
    return [
        // no fillable columns
    ];
});

$factory->afterCreating(Part::class, function ($resource) {

    // belongsTo
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->kind()->associate(Helper::makeResource('kinds'));

    $randomResource = CommonHelpers::randomize([
        ['loans' => ['parent']],
        ['businesses' => ['parent', 'child']],
        ['people' => ['child']],
        ['references' => ['child']],
    ], 1);

    $randomResource = array_pop($randomResource);

    foreach($randomResource as $relatedResource => $relationships) {
        foreach($relationships as $relation) {
            $resource->$relation()->associate(Helper::makeResource($relatedResource));
        }
    }

    $resource->save();
});