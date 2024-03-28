<?php

namespace Database\Factories\Application;

use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Integrations\Macquarie\Credentials\Macquarie;
use App\Lenders\Integrations\Money3\Credentials\Money3;
use App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace;
use App\Lenders\Integrations\Morris\Credentials\Morris;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Pepper\Credentials\Commercial\Pepper as PepperCommercial;
use App\Lenders\Integrations\Pepper\Credentials\Consumer\Pepper as PepperConsumer;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Lenders\Integrations\Westpac\Credentials\Westpac;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;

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

    public function nowFinance()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'settings' => NowFinance::make([
                'token-key' => 'now-finance-factory-key',
            ]),
        ]);
    }

    public function societyOne()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::SOCIETY_ONE)->value('id'),
            'settings' => SocietyOne::make([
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

    public function westpac()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::WESTPAC)->value('id'),
            'settings' => Westpac::make([
                'client-id' => Config::get('services.westpac.client_id'),
                'client-password' => Config::get('services.westpac.client_password'),
                'user-id' => Config::get('services.westpac.user_id'),
            ]),
        ]);
    }

    public function capital()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::CAPITAL)->value('id'),
            'settings' => Westpac::make([
                'client-id' => Config::get('services.capital.client_id'),
                'client-password' => Config::get('services.capital.client_password'),
                'user-id' => Config::get('services.capital.user_id'),
            ]),
        ]);
    }

    public function active()
    {
        return $this->state(fn () => [
            'deleted_at' => null,
        ]);
    }

    public function inactive()
    {
        return $this->state(fn () => [
            'deleted_at' => Date::now(),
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

    public function morrisDirect()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MORRIS)->value('id'),
            'settings' => Morris::make([
                'broker-name' => 'Morris Direct Submit',
                'broker-email' => 'direct_broker+email@morris.nodifi.test',
                'broker-phone' => '0412345678',
            ]),
        ]);
    }

    public function morrisAssister()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MORRIS)->value('id'),
            'settings' => Morris::make([
                'broker-name' => 'Morris Assister Submit',
                'broker-email' => 'assister_broker+email@morris.nodifi.test',
                'broker-phone' => '0498765432',
            ]),
        ]);
    }

    public function wisr()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::WISR)->value('id'),
            'settings' => Wisr::make([
                'subscription-key' => Config::get('services.wisr.subscription-key'),
                'partner-company-id' => Config::get('services.wisr.partner-company-id'),
                'partner-id' => Config::get('services.wisr.partner-id'),
            ]),
        ]);
    }

    public function pepperConsumer()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PEPPER)->value('id'),
            'settings' => PepperConsumer::make([
                'loan-writer' => Config::get('services.pepper.loan-writer'),
                'merchant' => Config::get('services.pepper.merchant'),
            ]),
        ]);
    }

    public function pepperCommercial()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::PEPPER)->value('id'),
            'settings' => PepperCommercial::make([
                'loan-writer' => Config::get('services.pepper.loan-writer'),
                'merchant' => Config::get('services.pepper.merchant'),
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

    public function money3()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MONEY3)->value('id'),
            'settings' => Money3::make([
                'broker-id' => Config::get('services.money-3.broker-id'),
                'company-id' => Config::get('services.money-3.company-id'),
                'company-name' => Config::get('services.money-3.company-name'),
                'secret' => Config::get('services.money-3.secret'),
            ]),
        ]);
    }

    public function financeOne()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::FINANCE_ONE)->value('id'),
            'settings' => FinanceOne::make([
                'aggregator' => 'nodifi',
                'broker-id' => Config::get('services.finance-one.broker-id'),
            ]),
        ]);
    }

    public function macquarie()
    {
        return $this->state(fn () => [
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::MACQUARIE)->value('id'),
            'settings' => Macquarie::make([
                'access-token' => Config::get('services.macquarie.access-token'),
            ]),
        ]);
    }
}
