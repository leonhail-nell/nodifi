<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\LenderSub;
use Faker\Generator as Faker;
use Illuminate\Support\Str;
use Tests\Concerns\FactoryHelpers;

$factory->define(LenderSub::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'name' => $faker->company(),
        'external_reference' => Str::random(20),
    ];
});

$factory->state(LenderSub::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(LenderSub::class, 'null', [])
    ->afterMakingState(LenderSub::class, 'null', function (LenderSub $lenderSub) {
        foreach (array_keys($lenderSub->getAttributes()) as $attribute) {
            $lenderSub->setAttribute($attribute, null);
        }
    });
