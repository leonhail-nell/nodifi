<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Date;

$factory->define(Lender::class, function (Faker $faker) {
    return [
        'name' => $faker->company(),
        'logo' => 'https://placehold.co/800x350',
        'categories' => [
            'prime' => $faker->boolean(),
            'midprime' => $faker->boolean(),
            'subprime' => $faker->boolean(),
        ],
        'applicant_types' => [],
        'loan_types' => [],
        'centrelink_only' => false,
        'active_from' => null,
        'active_to' => null,
    ];
});

$factory->state(Lender::class, 'prime', fn () => [
    'categories' => ['prime' => true],
]);

$factory->state(Lender::class, 'midprime', fn () => [
    'categories' => ['midprime' => true],
]);

$factory->state(Lender::class, 'subprime', fn () => [
    'categories' => ['subprime' => true],
]);

$factory->state(Lender::class, 'consumer', fn (Faker $faker) => [
    'applicant_types' => ['Consumer'],
]);

$factory->state(Lender::class, 'commercial', fn (Faker $faker) => [
    'applicant_types' => ['Commercial'],
]);

$factory->state(Lender::class, 'secured', fn () => [
    'loan_types' => ['Secured'],
]);

$factory->state(Lender::class, 'unsecured', fn () => [
    'loan_types' => ['Unsecured'],
]);

$factory->state(Lender::class, 'centrelink-only', fn () => [
    'centrelink_only' => 1,
]);

$factory->state(Lender::class, 'active', fn () => [
    'active_from' => Date::now()->subSecond(),
    'active_to' => null,
]);

$factory->state(Lender::class, 'inactive', fn () => [
    'active_from' => Date::now()->subWeek(),
    'active_to' => Date::now()->subDay(),
]);

$factory
    ->state(Lender::class, 'with-facets', [])
    ->afterCreatingState(Lender::class, 'with-facets', function (Lender $lender) {
        $lender->facets()->save(factory(LenderFacet::class)->make([
            'lender_id' => $lender->id,
        ]));
    });
