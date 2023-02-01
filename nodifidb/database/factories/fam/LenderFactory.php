<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(Lender::class, fn (Faker $faker) => [
    'name' => $faker->name(),
    'slug' => Str::slug($faker->sentence(nbWords: 9, variableNbWords: true)),
    'logo' => 'lender-logo-'.$faker->name(),
]);

$factory
    ->state(Lender::class, 'with-lenderSubmissions', fn () => [])
    ->afterCreatingState(Lender::class, 'with-lenderSubmissions', function (Lender $lender) {
        $lender->lenderSubmissions()->save(
            factory(LenderSubmission::class)->make()
        );
    });

$factory
    ->state(Lender::class, 'with-lenderQuoteAlgorithms', fn () => [])
    ->afterCreatingState(Lender::class, 'with-lenderQuoteAlgorithms', function (Lender $lender) {
        $lender->lenderQuoteAlgorithms()->save(
            factory(LenderQuoteAlgorithm::class)->make()
        );
    });
