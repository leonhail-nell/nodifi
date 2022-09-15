<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Faker\Generator as Faker;

$factory->define(Connector::class, function (Faker $faker) {
    return [
        'settings' => [
            'key' => 'super-secret-stuff',
        ],
    ];
});

$factory
    ->state(Connector::class, 'with-type', [])
    ->afterMakingState(Connector::class, 'with-type', function (Connector $connector) {
        $connector->type()->associate(factory(ConnectorType::class)->create([
            'slug' => 'the-first-connector',
            'name' => 'The First Connector',
            'description' => 'The First Connector lets you connect to The First Lender',
        ]));
    });
