<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Lenders\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Lenders\Wisr\Credentials\Secured as WisrSecured;
use App\Lenders\Wisr\Credentials\Unsecured as WisrUnsecured;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Morris\Asset as MorrisAsset;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal as NowFinancePersonal;
use App\Nodifi\Lenders\Credentials\Plenti\Asset;
use App\Nodifi\Lenders\Credentials\Plenti\Personal;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;

class ConnectorFactory extends Factory
{
    public function definition()
    {
        return [];
    }

    public function plentiSecured()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_ASSET)->value('id'),
            'settings' => Asset::make([
                'partner-id' => Config::get('services.plenti.partner-asset-id'),
                'broker-email' => Config::get('services.plenti.email'),
            ]),
        ];
    }

    public function plentiUnsecured()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_UNSECURED)->value('id'),
            'settings' => Personal::make([
                'partner-id' => config('services.plenti.partner-personal-id'),
                'broker-email' => config('services.plenti.email'),
            ]),
        ];
    }

    public function nowFinance()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE_PERSONAL)->value('id'),
            'settings' => NowFinancePersonal::make([
                'token-key' => 'now-finance-factory-key',
            ]),
        ];
    }

    public function societyOne()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE_UNSECURED)->value('id'),
            'settings' => SocietyOneUnsecured::make([
                'aggregator-id' => Config::get('services.society-one.aggregator-id'),
                'broker-id' => Config::get('services.society-one.broker-id'),
                'api-key' => Config::get('services.society-one.api-key'),
            ]),
        ];
    }

    public function morris()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MORRIS_ASSET)->value('id'),
            'settings' => MorrisAsset::make([
                'broker-name' => 'morris factory broker name',
                'broker-email' => 'morris factory broker email',
                'broker-phone' => 'morris factory broker phone',
            ]),
        ];
    }

    public function active()
    {
        return [
            'active' => true,
        ];
    }

    public function wisrAuto()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_SECURED)->value('id'),
            'settings' => WisrSecured::make([
                'subscription-key' => Config::get('services.wisr.subscription-key'),
                'partner-company-id' => Config::get('services.wisr.partner-company-id'),
                'partner-id' => Config::get('services.wisr.partner-id'),
            ]),
        ];
    }

    public function wisrPersonal()
    {
        return [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_UNSECURED)->value('id'),
            'settings' => WisrUnsecured::make([
                'subscription-key' => Config::get('services.wisr.subscription-key'),
                'partner-company-id' => Config::get('services.wisr.partner-company-id'),
                'partner-id' => Config::get('services.wisr.partner-id'),
            ]),
        ];
    }
}

//$factory
//    ->state(Connector::class, 'with-type', fn () => [])
//    ->afterMakingState(Connector::class, 'with-type', function (Connector $connector) {
//        $connector->type()->associate(factory(ConnectorType::class)->create([
//            'slug' => 'the-first-connector',
//            'name' => 'The First Connector',
//            'description' => 'The First Connector lets you connect to The First Lender',
//        ]));
//    });
