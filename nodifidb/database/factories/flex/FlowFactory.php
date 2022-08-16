<?php

use App\Models\Flex\Flow;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Flow::class, function (Faker $faker) {
    return [
        'slug' => $faker->slug,
        'description' => $faker->sentence,
        'controller' => $faker->word,
        // 'config' => 'N/A' // not fillable.
    ];
});

$factory->state(Flow::class, 'flow-marketing', function (Faker $faker) {
    return [
        'slug' => 'flow-marketing',
    ];
});

$factory
    ->state(Flow::class, 'b2c-consumer-flow-with-tag', fn () => [
        'slug' => 'b2c-consumer-asset-4',
    ])
    ->afterCreatingState(Flow::class, 'b2c-consumer-flow-with-tag', function (Flow $flow) {
        $flow->tags()->save(
            FactoryHelpers::factory('tags')->state('invite')->make()
        );
    });
