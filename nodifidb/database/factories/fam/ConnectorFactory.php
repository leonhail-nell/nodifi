<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Morris\Asset as MorrisAsset;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal as NowFinancePersonal;
use App\Nodifi\Lenders\Credentials\Plenti\Asset;
use App\Nodifi\Lenders\Credentials\Plenti\Personal;
use App\Nodifi\Lenders\Credentials\SocietyOne\Personal as SocietyOnePersonal;
use App\Nodifi\Lenders\Credentials\Wisr\Asset as WisrAsset;
use App\Nodifi\Lenders\Credentials\Wisr\Personal as WisrPersonal;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Config;

$factory->define(Connector::class, function (Faker $faker) {
    return [];
});

$factory->state(Connector::class, 'plenti-personal', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_PERSONAL)->value('id'),
    'settings' => Personal::make([
        'partner-id' => Config::get('services.plenti.partner-personal-id'),
        'broker-email' => Config::get('services.plenti.email'),
    ]),
]);

$factory->state(Connector::class, 'plenti-asset', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_ASSET)->value('id'),
    'settings' => Asset::make([
        'partner-id' => Config::get('services.plenti.partner-asset-id'),
        'broker-email' => Config::get('services.plenti.email'),
    ]),
]);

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

$factory->state(Connector::class, 'society-one-uat', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE_PERSONAL)->value('id'),
    'settings' => SocietyOnePersonal::make([
        'aggregator-id' => Config::get('services.society-one.aggregator-id'),
        'broker-id' => Config::get('services.society-one.broker-id'),
        'api-key' => Config::get('services.society-one.api-key'),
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

$factory->state(Connector::class, 'morris', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::MORRIS_ASSET)->value('id'),
    'settings' => MorrisAsset::make([
        'broker-name' => 'morris factory broker name',
        'broker-email' => 'morris factory broker email',
        'broker-phone' => 'morris factory broker phone',
    ]),
]);

$factory->state(Connector::class, 'wisr-auto', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_ASSET)->value('id'),
    'settings' => WisrAsset::make([
        'subscription-key' => Config::get('services.wisr.subscription-key'),
        'partner-company-id' => Config::get('services.wisr.partner-company-id'),
        'partner-id' => Config::get('services.wisr.partner-id'),
    ]),
]);

$factory->state(Connector::class, 'wisr-personal', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_PERSONAL)->value('id'),
    'settings' => WisrPersonal::make([
        'subscription-key' => Config::get('services.wisr.subscription-key'),
        'partner-company-id' => Config::get('services.wisr.partner-company-id'),
        'partner-id' => Config::get('services.wisr.partner-id'),
    ]),
]);
