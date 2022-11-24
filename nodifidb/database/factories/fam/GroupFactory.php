<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Group;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Group::class, function (Faker $faker) {
    return [
        'name' => $faker->name(),
        'slug' => $faker->slug(),
        'active_theme_id' => $faker->numberBetween(1, 100),
    ];
});

$factory->state(Group::class, 'can-own-applications', fn () => [
    'can_own_applications' => 1,
    'name' => 'Nodifi',
]);

$factory->state(Group::class, 'cannot-own-applications', fn () => [
    'can_own_applications' => 0,
]);

$factory->state(Group::class, 'with-email-theme', fn ($faker) => [
    'active_email_theme_id' => FactoryHelpers::factory('themes')->create(['id' => $faker->numerify('#######')]),
]);
