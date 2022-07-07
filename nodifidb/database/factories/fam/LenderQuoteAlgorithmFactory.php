<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Lender;
use Faker\Generator as Faker;

$factory->define(LenderQuoteAlgorithm::class, function (Faker $faker) {
    return [
        'lender_id' => factory(Lender::class),
        'slug' => $faker->unique()->randomElement(['macquarie', 'pepper', 'first-mac', 'now-finance'])
    ];
});

$factory
    ->state(LenderQuoteAlgorithm::class, 'null', [])
    ->afterMakingState(LenderQuoteAlgorithm::class, 'null', function (LenderQuoteAlgorithm $lenderQuoteAlgorithm) {
        foreach (array_keys($lenderQuoteAlgorithm->getAttributes()) as $attribute) {
            $lenderQuoteAlgorithm->setAttribute($attribute, null);
        }
    });
