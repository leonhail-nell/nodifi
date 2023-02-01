<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Group;
use App\Models\Application\Theme;
use Faker\Generator as Faker;

$factory->define(Group::class, fn (Faker $faker) => [
    'name' => $faker->name(),
    'slug' => $faker->slug(),
    'active_theme_id' => $faker->numberBetween(1, 100),
]);

$factory->state(Group::class, 'can-own-applications', fn () => [
    'can_own_applications' => 1,
    'name' => 'Nodifi',
]);

$factory->state(Group::class, 'cannot-own-applications', fn () => [
    'can_own_applications' => 0,
]);

$factory->state(Group::class, 'with-email-theme', fn (Faker $faker) => [
    'active_email_theme_id' => factory(Theme::class)->create(['id' => $faker->numerify('#######')]),
]);
