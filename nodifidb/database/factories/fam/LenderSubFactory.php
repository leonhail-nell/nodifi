<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\LenderSub;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(LenderSub::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'name' => $faker->company,
        'external_reference' => Str::random(20),
    ];
});
