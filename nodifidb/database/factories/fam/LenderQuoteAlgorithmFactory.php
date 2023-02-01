<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(LenderQuoteAlgorithm::class, fn (Faker $faker) => [
    'lender_id' => factory(Lender::class),
    'slug' => 'nod-asset-'.Str::slug($faker->sentence(nbWords: 6, variableNbWords: true)),
]);
