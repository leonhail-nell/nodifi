<?php

namespace Tests\Feature;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\User;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ApplicationLenderQuoteCredentialsTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider defaultQuoteCredentialsProvider
     */
    public function it_correctly_gets_default_lender_quote_credentials(
        string $lender,
        array $defaults,
        string $credentialsClass,
        array $resolved,
        string $connectorSlug
    ): void {
        config(["services.{$lender}" => $defaults]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        /** @var \App\Lenders\Credentials\Credentials $credentials */
        $credentials = Credentials::forApplicationQuote(
            $application,
            ConnectorType::firstWhere('slug', $connectorSlug)
        );

        $this->assertInstanceOf($credentialsClass, $credentials);

        foreach ($resolved as $property => $value) {
            $this->assertSame($value, $credentials->{$property});
        }
    }

    /**
     * @test
     *
     * @dataProvider lenderQuoteCredentialsProvider
     */
    public function it_correctly_gets_app_owner_lender_quote_credentials(
        array $defaults,
        string $credentialsClass,
        array $resolved,
        string $connectorSlug
    ): void {
        /** @var \App\User $owner */
        $owner = User::factory()->create();

        /** @var \App\Models\Application\ConnectorType $connectorType */
        $connectorType = ConnectorType::firstWhere('slug', $connectorSlug);

        /** @var \App\Models\Application\Connector $connector */
        $connector = $owner->ownedConnectors()->create([
            'active' => true,
            'settings' => call_user_func_array([$credentialsClass, 'make'], [$defaults]),
        ]);

        $connector->type()->associate($connectorType)->save();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $application->owner()->associate($owner)->save();

        /** @var \App\Lenders\Credentials\Credentials $credentials */
        $credentials = Credentials::forApplicationQuote(
            $application,
            $connectorType
        );

        $this->assertNotEmpty($application->owner->ownedConnectors->first());

        $this->assertInstanceOf($credentialsClass, $credentials);

        foreach ($resolved as $property => $value) {
            $this->assertSame($value, $credentials->{$property});
        }
    }

    /**
     * @test
     *
     * @dataProvider lenderQuoteCredentialsProvider
     */
    public function it_correctly_gets_app_credit_officer_lender_quote_credentials(
        array $defaults,
        string $credentialsClass,
        array $resolved,
        string $connectorSlug
    ): void {
        /** @var \App\User $creditOfficer */
        $creditOfficer = User::factory()->create();

        /** @var \App\Models\Application\ConnectorType $connectorType */
        $connectorType = ConnectorType::firstWhere('slug', $connectorSlug);

        /** @var \App\Models\Application\Connector $connector */
        $connector = $creditOfficer->ownedConnectors()->create([
            'active' => true,
            'settings' => call_user_func_array([$credentialsClass, 'make'], [$defaults]),
        ]);

        $connector->type()->associate($connectorType)->save();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->targetAssister()->create();

        $application->creditOfficer()->associate($creditOfficer)->save();

        /** @var \App\Lenders\Credentials\Credentials $credentials */
        $credentials = Credentials::forApplicationQuote(
            $application,
            $connectorType
        );

        $this->assertNotEmpty($application->creditOfficer->ownedConnectors->first());

        $this->assertInstanceOf($credentialsClass, $credentials);

        foreach ($resolved as $property => $value) {
            $this->assertSame($value, $credentials->{$property});
        }
    }

    public function defaultQuoteCredentialsProvider(): iterable
    {
        yield 'Society One' => [
            'society-one',
            ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
            SocietyOneUnsecured::class,
            ['aggregatorId' => 'connector aggregator id', 'brokerId' => 'connector broker id', 'apiKey' => 'connector api key'],
            'connector-submission-personal-society-one',
        ];
        yield 'Now Finance' => [
            'now-finance',
            ['token-key' => 'connector token key'],
            NowFinanceUnsecured::class,
            ['tokenKey' => 'connector token key'],
            'connector-submission-personal-now-finance',
        ];
        yield 'Plenti - Personal' => [
            'plenti',
            ['partner-personal-id' => 'connector partner personal id', 'email' => 'plenti.personal@nodifi.test'],
            PlentiUnsecured::class,
            ['partnerId' => 'connector partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
            'connector-submission-personal-plenti',
        ];
    }

    public function lenderQuoteCredentialsProvider(): iterable
    {
        yield 'Society One' => [
            ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
            SocietyOneUnsecured::class,
            ['aggregatorId' => 'connector aggregator id', 'brokerId' => 'connector broker id', 'apiKey' => 'connector api key'],
            'connector-submission-personal-society-one',
        ];
        yield 'Now Finance' => [
            ['token-key' => 'connector token key'],
            NowFinanceUnsecured::class,
            ['tokenKey' => 'connector token key'],
            'connector-submission-personal-now-finance',
        ];
        yield 'Plenti - Personal' => [
            ['partner-id' => 'connector partner personal id', 'broker-email' => 'plenti.personal@nodifi.test'],
            PlentiUnsecured::class,
            ['partnerId' => 'connector partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
            'connector-submission-personal-plenti',
        ];
    }
}
