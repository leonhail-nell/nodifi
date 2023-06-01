<?php

namespace Database\Factories\Application;

use App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace;
use App\Lenders\Integrations\Morris\Credentials\Secured as MorrisSecured;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\Pepper\Credentials\Commercial\Secured as PepperCommercialSecured;
use App\Lenders\Integrations\Pepper\Credentials\Consumer\Secured as PepperConsumerSecured;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Lenders\Integrations\Wisr\Credentials\Secured as WisrSecured;
use App\Lenders\Integrations\Wisr\Credentials\Unsecured as WisrUnsecured;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;

class ConnectorFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [];
    }

    public function plentiUnsecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_UNSECURED)->value('id'),
            'settings' => PlentiUnsecured::make([
                'partner-id' => Config::get('services.plenti.partner-personal-id'),
                'broker-email' => Config::get('services.plenti.email'),
            ]),
        ]);
    }

    public function plentiSecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PLENTI_SECURED)->value('id'),
            'settings' => PlentiSecured::make([
                'partner-id' => Config::get('services.plenti.partner-asset-id'),
                'broker-email' => Config::get('services.plenti.email'),
            ]),
        ]);
    }

    public function nowFinanceUnsecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE_UNSECURED)->value('id'),
            'settings' => NowFinanceUnsecured::make([
                'token-key' => 'now-finance-factory-key',
            ]),
        ]);
    }

    public function societyOneUnsecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE_UNSECURED)->value('id'),
            'settings' => SocietyOneUnsecured::make([
                'aggregator-id' => Config::get('services.society-one.aggregator-id'),
                'broker-id' => Config::get('services.society-one.broker-id'),
                'api-key' => Config::get('services.society-one.api-key'),
            ]),
        ]);
    }

    public function simpleKyc()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::SIMPLE_KYC)->value('id'),
            'settings' => SimpleKyc::make([
                'username' => Config::get('services.simplekyc.verify_api.username'),
                'password' => Config::get('services.simplekyc.verify_api.password'),
                'subscription-key' => Config::get('services.simplekyc.verify_api.subscription_key'),
            ]),
        ]);
    }

    public function active()
    {
        return $this->state(fn () => [
            'active' => true,
        ]);
    }

    public function withType()
    {
        return $this->afterMaking(function (Connector $connector) {
            $connector->type()->associate(ConnectorType::factory()->create([
                'slug' => 'the-first-connector',
                'name' => 'The First Connector',
                'description' => 'The First Connector lets you connect to The First Lender',
            ]));
        });
    }

    public function morrisSecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MORRIS_SECURED)->value('id'),
            'settings' => MorrisSecured::make([
                'broker-name' => 'morris factory broker name',
                'broker-email' => 'morris factory broker email',
                'broker-phone' => 'morris factory broker phone',
            ]),
        ]);
    }

    public function wisrSecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_SECURED)->value('id'),
            'settings' => WisrSecured::make([
                'subscription-key' => Config::get('services.wisr.subscription-key'),
                'partner-company-id' => Config::get('services.wisr.partner-company-id'),
                'partner-id' => Config::get('services.wisr.partner-id'),
            ]),
        ]);
    }

    public function wisrUnsecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR_UNSECURED)->value('id'),
            'settings' => WisrUnsecured::make([
                'subscription-key' => Config::get('services.wisr.subscription-key'),
                'partner-company-id' => Config::get('services.wisr.partner-company-id'),
                'partner-id' => Config::get('services.wisr.partner-id'),
            ]),
        ]);
    }

    public function pepperConsumerSecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PEPPER_SECURED)->value('id'),
            'settings' => PepperConsumerSecured::make([
                'loan-writer' => Config::get('services.pepper.consumer.loan-writer'),
                'merchant' => Config::get('services.pepper.consumer.merchant'),
            ]),
        ]);
    }

    public function pepperCommercialSecured()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PEPPER_SECURED)->value('id'),
            'settings' => PepperCommercialSecured::make([
                'loan-writer' => Config::get('services.pepper.commercial.loan-writer'),
                'merchant' => Config::get('services.pepper.commercial.merchant'),
            ]),
        ]);
    }

    public function moneyPlace()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MONEY_PLACE)->value('id'),
            'settings' => MoneyPlace::make([
                'broker-code' => Config::get('services.money-place.broker-code'),
            ]),
        ]);
    }
}
