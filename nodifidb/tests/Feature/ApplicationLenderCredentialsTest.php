<?php

namespace Tests\Feature;

use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\NowFinance;
use App\Nodifi\Lenders\Credentials\Plenti\Asset as PlentiAsset;
use App\Nodifi\Lenders\Credentials\Plenti\Personal as PlentiPersonal;
use App\Nodifi\Lenders\Credentials\SocietyOne;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ApplicationLenderCredentialsTest extends TenantedTestCase
{
    /**
     * @test
     * @dataProvider assisterSubmissionProvider
     */
    public function it_can_resolve_default_lender_credentials_for_an_assister_application(
        string $lender,
        array $defaults,
        string $applicationState,
        string $credentialsClass,
        array $resolved
    ) {
        config(["services.{$lender}" => $defaults]);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('target-assister', $applicationState)
            ->create();

        /** @var \App\Nodifi\Lenders\Credentials\Credentials $credentials */
        $credentials = Credentials::forApplication($application);

        $this->assertInstanceOf($credentialsClass, $credentials);

        foreach ($resolved as $property => $value) {
            $this->assertSame($value, $credentials->{$property});
        }
    }

    public function assisterSubmissionProvider(): iterable
    {
        yield 'Now Finance' => [
            'now-finance',
            ['token-key' => 'the-token-key'],
            'with-loan-selected-lender-now-finance',
            NowFinance::class,
            ['tokenKey' => 'the-token-key'],
        ];

        yield 'Plenti - Asset' => [
            'plenti',
            ['partner-asset-id' => 'the partner asset id'],
            'with-loan-selected-lender-plenti-asset',
            PlentiAsset::class,
            ['partnerId' => 'the partner asset id'],
        ];

        yield 'Plenti - Personal' => [
            'plenti',
            ['partner-personal-id' => 'the partner personal id'],
            'with-loan-selected-lender-plenti-personal',
            PlentiPersonal::class,
            ['partnerId' => 'the partner personal id'],
        ];

        yield 'Society One' => [
            'society-one',
            ['aggregator-id' => 'the aggregator id', 'broker-id' => 'the broker id', 'api-key' => 'the api key'],
            'with-loan-selected-lender-society-one',
            SocietyOne::class,
            ['aggregatorId' => 'the aggregator id', 'brokerId' => 'the broker id', 'apiKey' => 'the api key'],
        ];
    }
}
