<?php

namespace Tests\Unit;

use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Credentials;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ConnectorTypeTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_only_active_connector_types()
    {
        factory(ConnectorType::class)->state('active')->create([
            'name' => 'The active one',
        ]);

        factory(ConnectorType::class)->state('inactive')->create([
            'name' => 'The inactive one',
        ]);

        $this->assertTrue(
            ConnectorType::active()->where('name', 'The active one')->exists()
        );

        $this->assertTrue(
            ConnectorType::active()->where('name', 'The inactive one')->doesntExist()
        );
    }

    /** @test */
    public function it_identifies_a_connector_type_from_a_lender_quote_algorithm()
    {
        /** @var \App\Models\Application\ConnectorType $connectorType */
        $connectorType = factory(ConnectorType::class)->state('active')->create([
            'name' => 'The LQA connector type',
        ]);

        /** @var \App\Models\Application\LenderQuoteAlgorithm $lenderQuoteAlgorithm */
        $lenderQuoteAlgorithm = FactoryHelpers::factory('lender-quote-algorithms')->create([
            'slug' => 'the-lender-quote-algorithm',
        ]);
        $lenderQuoteAlgorithm->lenderSubmissionConnectorType()->associate($connectorType)->save();

        $this->assertTrue(
            ConnectorType::forLenderQuoteAlgorithm($lenderQuoteAlgorithm)->is($connectorType)
        );
    }

    /** @test */
    public function it_identifies_a_connector_type_from_a_lender_quote_algorithm_slug_string()
    {
        /** @var \App\Models\Application\ConnectorType $connectorType */
        $connectorType = factory(ConnectorType::class)->state('active')->create([
            'name' => 'The LQA connector type',
        ]);

        $lenderQuoteAlgorithm = FactoryHelpers::factory('lender-quote-algorithms')->create([
            'slug' => 'the-lender-quote-algorithm',
        ]);
        $lenderQuoteAlgorithm->lenderSubmissionConnectorType()->associate($connectorType)->save();

        $this->assertTrue(
            ConnectorType::forLenderQuoteAlgorithm('the-lender-quote-algorithm')->is($connectorType)
        );
    }

    /** @test */
    public function it_makes_credentials()
    {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_ASSET);
        $credentials = $connectorType->makeCredentials([
            'partner-id' => 'lorem',
            'broker-email' => 'dolor@sit',
        ]);

        $this->assertInstanceOf(Credentials::class, $credentials);
    }
}
