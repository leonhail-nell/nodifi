<?php

use App\Models\Flex\Flow;
use App\Models\Flex\Tag;
use Faker\Generator as Faker;

$factory->define(Flow::class, fn (Faker $faker) => [
    'slug' => $faker->slug(),
    'description' => $faker->sentence(),
    'controller' => $faker->word(),
]);

$factory->state(Flow::class, 'flow-marketing', fn () => [
    'slug' => 'flow-marketing',
]);

$factory
    ->state(Flow::class, 'b2c-consumer-flow-with-tag', fn () => [
        'slug' => 'b2c-consumer-asset-4',
    ])
    ->afterCreatingState(Flow::class, 'b2c-consumer-flow-with-tag', function (Flow $flow) {
        $flow->tags()->save(
            factory(Tag::class)->state('invite')->make()
        );
    });
