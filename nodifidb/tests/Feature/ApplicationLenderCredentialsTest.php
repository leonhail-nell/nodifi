<?php

namespace Tests\Feature;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Loan;
use App\User;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ApplicationLenderCredentialsTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider assisterSubmissionProvider
     */
    public function it_can_resolve_default_credentials_for_an_assister_application(
        string $lender,
        array $defaults,
        string $applicationState,
        string $credentialsClass,
        array $resolved
    ) {
        config(["services.{$lender}" => $defaults]);

        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)
            ->states('target-assister', $applicationState)
            ->create();

        /** @var \App\Lenders\Credentials\Credentials $credentials */
        $credentials = Credentials::forApplication($application);

        $this->assertInstanceOf($credentialsClass, $credentials);

        foreach ($resolved as $property => $value) {
            $this->assertSame($value, $credentials->{$property});
        }
    }

    /**
     * @test
     *
     * @dataProvider lenderSubmissionProvider
     */
    public function it_can_resolve_the_connector_credentials_for_a_lender_application(
        string $lender,
        array $defaults,
        string $applicationState,
        string $credentialsClass,
        array $resolved,
        string $connectorSlug
    ) {
        /** @var \App\User $owner */
        $owner = factory(User::class)->create();

        /** @var \App\Models\Application\Connector $connector */
        $connector = $owner->ownedConnectors()->create([
            'active' => true,
            'settings' => call_user_func_array([$credentialsClass, 'make'], [$defaults]),
        ]);

        $connector->type()->associate(
            ConnectorType::firstWhere('slug', $connectorSlug)
        )->save();

        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)
            ->states('target-lender', $applicationState)
            ->create();

        $application->owner()->associate($owner)->save();

        /** @var \App\Lenders\Credentials\Credentials $credentials */
        $credentials = Credentials::forApplication($application);

        $this->assertInstanceOf($credentialsClass, $credentials);

        foreach ($resolved as $property => $value) {
            $this->assertSame($value, $credentials->{$property});
        }
    }

    /**
     * @test
     *
     * @dataProvider lenderSubmissionProvider
     */
    public function it_errors_when_there_are_no_active_connectors_for_the_selected_lender(
        string $lender,
        array $defaults,
        string $applicationState,
        string $credentialsClass,
        array $resolved,
        string $connectorSlug
    ) {
        /** @var \App\User $owner */
        $owner = factory(User::class)->create();

        /** @var \App\Models\Application\Connector $connector */
        $connector = $owner->ownedConnectors()->create([
            'active' => false,
        ]);

        $connector->type()->associate(ConnectorType::firstWhere('slug', $connectorSlug))->save();

        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)
            ->states('target-lender', $applicationState)
            ->create();

        $application->owner()->associate($owner)->save();

        $this->expectException(CredentialsException::class);

        Credentials::forApplication($application);
    }

    /** @test */
    public function it_errors_when_there_is_no_selected_lender_quote_algorithm()
    {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)
            ->states('target-lender')
            ->create();

        $application->loan()->save(
            factory(Loan::class)->create([
                'selected_lender_quote_algorithm_slug' => null,
            ])
        );

        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage(CredentialsException::noLenderQuoteAlgorithm()->getMessage());

        Credentials::forApplication($application);
    }

    /** @test */
    public function it_errors_when_the_selected_lender_quote_algorithm_has_no_connector_type()
    {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)
            ->states('target-lender')
            ->create();

        factory(LenderQuoteAlgorithm::class)->create([
            'slug' => 'definitely-exists-without-connector-type',
        ]);

        $application->loan()->save(
            factory(Loan::class)->create([
                'selected_lender_quote_algorithm_slug' => 'definitely-exists-without-connector-type',
            ])
        );

        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage(CredentialsException::noAssociatedConnectorType()->getMessage());

        Credentials::forApplication($application);
    }

    public function assisterSubmissionProvider(): iterable
    {
        yield 'Now Finance' => [
            'now-finance',
            ['token-key' => 'the-token-key'],
            'with-loan-selected-lender-now-finance',
            NowFinanceUnsecured::class,
            ['tokenKey' => 'the-token-key'],
        ];

        yield 'Plenti - Asset' => [
            'plenti',
            ['partner-asset-id' => 'the partner asset id', 'email' => 'plenti.asset@nodifi.test'],
            'with-loan-selected-lender-plenti-asset',
            PlentiSecured::class,
            ['partnerId' => 'the partner asset id', 'brokerEmail' => 'plenti.asset@nodifi.test'],
        ];

        yield 'Plenti - Personal' => [
            'plenti',
            ['partner-personal-id' => 'the partner personal id', 'email' => 'plenti.personal@nodifi.test'],
            'with-loan-selected-lender-plenti-personal',
            PlentiUnsecured::class,
            ['partnerId' => 'the partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
        ];

        yield 'Society One' => [
            'society-one',
            ['aggregator-id' => 'the aggregator id', 'broker-id' => 'the broker id', 'api-key' => 'the api key'],
            'with-loan-selected-lender-society-one',
            SocietyOneUnsecured::class,
            ['aggregatorId' => 'the aggregator id', 'brokerId' => 'the broker id', 'apiKey' => 'the api key'],
        ];
    }

    public function lenderSubmissionProvider(): iterable
    {
        yield 'Now Finance' => [
            'now-finance',
            ['token-key' => 'connector token key'],
            'with-loan-selected-lender-now-finance',
            NowFinanceUnsecured::class,
            ['tokenKey' => 'connector token key'],
            'connector-submission-personal-now-finance',
        ];

        yield 'Plenti - Personal' => [
            'plenti',
            ['partner-id' => 'connector partner personal id', 'broker-email' => 'plenti.personal@nodifi.test'],
            'with-loan-selected-lender-plenti-personal',
            PlentiUnsecured::class,
            ['partnerId' => 'connector partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
            'connector-submission-personal-plenti',
        ];

        yield 'Society One' => [
            'society-one',
            ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
            'with-loan-selected-lender-society-one',
            SocietyOneUnsecured::class,
            ['aggregatorId' => 'connector aggregator id', 'brokerId' => 'connector broker id', 'apiKey' => 'connector api key'],
            'connector-submission-personal-society-one',
        ];
    }
}
