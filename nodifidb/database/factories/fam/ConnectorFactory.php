<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Connector;
use Faker\Generator as Faker;

$factory->define(Connector::class, function (Faker $faker) {
    return [
        'settings' => [
            'key' => 'super-secret-stuff',
        ],
    ];
});
