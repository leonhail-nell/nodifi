<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal as NowFinancePersonal;
use App\Nodifi\Lenders\Credentials\SocietyOne\Personal as SocietyOnePersonal;
use Faker\Generator as Faker;

$factory->define(Connector::class, function (Faker $faker) {
    return [];
});

$factory->state(Connector::class, 'now-finance', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE_PERSONAL)->value('id'),
    'settings' => NowFinancePersonal::make([
        'token-key' => 'now-finance-factory-key',
    ]),
]);

$factory->state(Connector::class, 'society-one', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE_PERSONAL)->value('id'),
    'settings' => SocietyOnePersonal::make([
        'aggregator-id' => 'society one factory aggregator',
        'broker-id' => 'society one factory broker',
        'api-key' => 'society one factory api key',
    ]),
]);

$factory->state(Connector::class, 'active', fn () => [
    'active' => true,
]);

$factory
    ->state(Connector::class, 'with-type', fn () => [])
    ->afterMakingState(Connector::class, 'with-type', function (Connector $connector) {
        $connector->type()->associate(factory(ConnectorType::class)->create([
            'slug' => 'the-first-connector',
            'name' => 'The First Connector',
            'description' => 'The First Connector lets you connect to The First Lender',
        ]));
    });
