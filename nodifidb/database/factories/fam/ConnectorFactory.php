<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Lenders\Integrations\Morris\Credentials\Secured as MorrisSecured;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Lenders\Integrations\Wisr\Credentials\Secured as WisrSecured;
use App\Lenders\Integrations\Wisr\Credentials\Unsecured as WisrUnsecured;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Support\Facades\Config;

$factory->define(Connector::class, fn () => []);

$factory->state(Connector::class, 'plenti-personal', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_UNSECURED)->value('id'),
    'settings' => PlentiUnsecured::make([
        'partner-id' => Config::get('services.plenti.partner-personal-id'),
        'broker-email' => Config::get('services.plenti.email'),
    ]),
]);

$factory->state(Connector::class, 'plenti-asset', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_SECURED)->value('id'),
    'settings' => PlentiSecured::make([
        'partner-id' => Config::get('services.plenti.partner-asset-id'),
        'broker-email' => Config::get('services.plenti.email'),
    ]),
]);

$factory->state(Connector::class, 'now-finance', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE_UNSECURED)->value('id'),
    'settings' => NowFinanceUnsecured::make([
        'token-key' => 'now-finance-factory-key',
    ]),
]);

$factory->state(Connector::class, 'society-one', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE_UNSECURED)->value('id'),
    'settings' => SocietyOneUnsecured::make([
        'aggregator-id' => 'society one factory aggregator',
        'broker-id' => 'society one factory broker',
        'api-key' => 'society one factory api key',
    ]),
]);

$factory->state(Connector::class, 'society-one-uat', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE_UNSECURED)->value('id'),
    'settings' => SocietyOneUnsecured::make([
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
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::MORRIS_SECURED)->value('id'),
    'settings' => MorrisSecured::make([
        'broker-name' => 'morris factory broker name',
        'broker-email' => 'morris factory broker email',
        'broker-phone' => 'morris factory broker phone',
    ]),
]);

$factory->state(Connector::class, 'wisr-auto', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_SECURED)->value('id'),
    'settings' => WisrSecured::make([
        'subscription-key' => Config::get('services.wisr.subscription-key'),
        'partner-company-id' => Config::get('services.wisr.partner-company-id'),
        'partner-id' => Config::get('services.wisr.partner-id'),
    ]),
]);

$factory->state(Connector::class, 'wisr-personal', fn () => [
    'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_UNSECURED)->value('id'),
    'settings' => WisrUnsecured::make([
        'subscription-key' => Config::get('services.wisr.subscription-key'),
        'partner-company-id' => Config::get('services.wisr.partner-company-id'),
        'partner-id' => Config::get('services.wisr.partner-id'),
    ]),
]);
