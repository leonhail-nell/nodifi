<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Lender;
use Faker\Generator as Faker;

$factory->define(Lender::class, function (Faker $faker) {
    return [
        'name' => $faker->randomElement(['Macquarie', 'Pepper', 'First Mac', 'Now Finance']),
        'slug' => $faker->unique()->randomElement(['macquarie', 'pepper', 'first-mac', 'now-finance'])
    ];
});

$factory
    ->state(Lender::class, 'with-lenderQuoteAlgorithms', fn () => [])
    ->afterCreatingState(Lender::class, 'with-lenderQuoteAlgorithms', function (Lender $lender) {
        $lender->lenderQuoteAlgorithms()->save(
            Lender::factory('lender-quote-algorithms')->make()
        );
    });
    
$factory
    ->state(Lender::class, 'with-lenderSubmissions', fn () => [])
    ->afterCreatingState(Lender::class, 'with-lenderSubmissions', function (Lender $lender) {
        $lender->lenderSubmissions()->save(
            Lender::factory('lender-submissions')->make()
        );
    });
