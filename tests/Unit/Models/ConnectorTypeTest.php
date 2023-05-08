<?php

namespace Tests\Unit\Models;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ConnectorTypeTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_only_active_connector_types(): void
    {
        ConnectorType::factory()->active()->create([
            'name' => 'The active one',
        ]);

        ConnectorType::factory()->inactive()->create([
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
    public function it_identifies_a_connector_type_from_a_lender_quote_algorithm(): void
    {
        /** @var \App\Models\Application\ConnectorType $connectorType */
        $connectorType = ConnectorType::factory()->active()->create([
            'name' => 'The LQA connector type',
        ]);

        /** @var \App\Models\Application\LenderQuoteAlgorithm $lenderQuoteAlgorithm */
        $lenderQuoteAlgorithm = LenderQuoteAlgorithm::factory()->create([
            'slug' => 'the-lender-quote-algorithm',
        ]);
        $lenderQuoteAlgorithm->lenderSubmissionConnectorType()->associate($connectorType)->save();

        $this->assertTrue(
            ConnectorType::forLenderQuoteAlgorithm($lenderQuoteAlgorithm)->is($connectorType)
        );
    }

    /** @test */
    public function it_identifies_a_connector_type_from_a_lender_quote_algorithm_slug_string(): void
    {
        /** @var \App\Models\Application\ConnectorType $connectorType */
        $connectorType = ConnectorType::factory()->active()->create([
            'name' => 'The LQA connector type',
        ]);

        $lenderQuoteAlgorithm = LenderQuoteAlgorithm::factory()->create([
            'slug' => 'the-lender-quote-algorithm',
        ]);
        $lenderQuoteAlgorithm->lenderSubmissionConnectorType()->associate($connectorType)->save();

        $this->assertTrue(
            ConnectorType::forLenderQuoteAlgorithm('the-lender-quote-algorithm')->is($connectorType)
        );
    }

    /** @test */
    public function it_makes_credentials(): void
    {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_SECURED);
        $credentials = $connectorType->makeCredentials([
            'partner-id' => 'lorem',
            'broker-email' => 'dolor@sit',
        ]);

        $this->assertInstanceOf(Credentials::class, $credentials);
    }
}
