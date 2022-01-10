<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use App\Models\Application\Part;
use Faker\Generator as Faker;

$factory->define(Part::class, function (Faker $faker) {
    return [
        'priority' => mt_rand(0, 4),
    ];
});

$factory->afterCreating(Part::class, function ($resource) {

    // belongsTo
    $resource->application()->associate(Helper::makeResource('applications'));
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'parts'],
        ['parent_kind_id', '<>', null],
    ]));

    $parent = CommonHelpers::randomize(['loans', 'businesses'], 1);
    $child = CommonHelpers::randomize(['businesses', 'people', 'references'], 1);

    $resource->parent()->associate(Helper::makeResource(array_pop($parent)));
    $resource->child()->associate(Helper::makeResource(array_pop($child)));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
