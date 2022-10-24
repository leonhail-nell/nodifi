<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Reference;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Reference::class, function (Faker $faker) {
    return [
        'name'          => $faker->name(),
        'business_name' => $faker->name(),
        'email'         => $faker->email(),
        'is_business'   => $faker->randomElement(config('values.boolean')),
        'phone'         => $faker->phoneNumber(),
        'date'          => $faker->date(),
        'relationship'  => $faker->randomElement(config('values.relationships')),
    ];
});

$factory->state(Reference::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Reference::class, 'null', [])
    ->afterMakingState(Reference::class, 'null', function (Reference $reference) {
        foreach (array_keys($reference->getAttributes()) as $attribute) {
            $reference->setAttribute($attribute, null);
        }
    });
