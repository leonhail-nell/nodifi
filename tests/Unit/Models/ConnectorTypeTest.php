<?php

declare(strict_types=1);

use App\Lenders\Credentials\Credentials;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('LenderConnectors');

it('returns only active connector types', function () {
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
});

it('identifies a connector type from a lender quote algorithm', function () {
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
});

it('identifies a connector type from a lender quote algorithm slug string', function () {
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
});

it('makes credentials', function () {
    $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_SECURED);
    $credentials = $connectorType->makeCredentials([
        'partner-id' => 'lorem',
        'broker-email' => 'dolor@sit',
    ]);

    $this->assertInstanceOf(Credentials::class, $credentials);
});
