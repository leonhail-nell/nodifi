<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Lender;
use Faker\Generator as Faker;

$factory->define(Lender::class, function (Faker $faker) {
    return [
        'name' => $faker->name(),
        'slug' => $faker->unique()->slug(),
        'logo' => 'lender-logo-'.$faker->name()
    ];
});

$factory
    ->state(Lender::class, 'with-lenderSubmissions', fn () => [])
    ->afterCreatingState(Lender::class, 'with-lenderSubmissions', function (Lender $lender) {
        $lender->lenderSubmissions()->save(
            FactoryHelpers::factory('lender-submissions')->make()
        );
    });
    
$factory
    ->state(Lender::class, 'with-lenderQuoteAlgorithms', fn () => [])
    ->afterCreatingState(Lender::class, 'with-lenderQuoteAlgorithms', function (Lender $lender) {
        $lender->lenderQuoteAlgorithms()->save(
            FactoryHelpers::factory('lender-quote-algorithms')->make()
        );
    });
