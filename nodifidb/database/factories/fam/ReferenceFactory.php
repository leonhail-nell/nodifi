<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Reference;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Person;
use App\Models\Application\Address;
use Faker\Generator as Faker;

$factory->define(Reference::class, function (Faker $faker) {
    return [
        'business_name' => $faker->name,
        'email' => $faker->email,
        'is_business' => $faker->randomElement(['yes', 'no']),
        'phone' => $faker->phoneNumber,
        'date' => $faker->dateTime(),
        'relationship' => $faker->word,
    ];
});

$factory->afterCreating(Reference::class, function ($resource) {
    $resource->application()->associate(factory(Application::class)->create());
    $resource->kind()->associate(factory(Kind::class)->create());
    $resource->person()->associate(factory(Person::class)->create());
    $resource->address()->associate(factory(Address::class)->create());

    $resource->save();
});