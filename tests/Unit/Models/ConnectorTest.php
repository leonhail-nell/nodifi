<?php

declare(strict_types=1);

use App\Enums\ConnectorTypeSlug;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('LenderConnectors');

it('encrypts the connector credentials', function () {
    /** @var \App\Models\Application\Connector $connector */
    $connector = Connector::factory()->nowFinance()->create([
        'settings' => NowFinance::make($settings = [
            'token-key' => 'the-super-secret-key',
        ]),
    ]);

    $this->assertNotSame($settings, $connector->getOriginal('settings'));
});

it('decrypts the connector credentials', function () {
    /** @var \App\Models\Application\Connector $connector */
    $connector = Connector::factory()->create([
        'settings' => NowFinance::make([
            'token-key' => 'the-super-secret-key',
        ]),
    ]);

    $this->assertInstanceOf(NowFinance::class, $connector->settings);

    $this->assertEqualsCanonicalizing([
        'token_key' => 'the-super-secret-key',
    ], $connector->settings->toArray());
});

it('resolves credentials from a connector', function () {
    /** @var \App\Models\Application\Connector $connector */
    $connector = Connector::factory()->create([
        'settings' => SocietyOne::make([
            'aggregator-id' => 'the-aggregator-id',
            'broker-id' => 'the-broker-id',
            'api-key' => 'the-super-secret-key',
        ]),
    ]);
    $connector->type()->associate(ConnectorType::firstWhere('slug', 'connector-submission-society-one'))->save();

    $this->assertInstanceOf(SocietyOne::class, $connector->settings);

    $this->assertSame('the-aggregator-id', $connector->settings->aggregatorId);
    $this->assertSame('the-broker-id', $connector->settings->brokerId);
    $this->assertSame('the-super-secret-key', $connector->settings->apiKey);
});

it('filters by connector type', function () {
    /** @var \App\Models\Application\Connector $connector */
    $connector = Connector::factory()->societyOne()->create();

    expect($connector)
        ->isType(ConnectorType::where('slug', ConnectorTypeSlug::SocietyOne)->value('id'))->toBeTrue()
        ->isType(ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne))->toBeTrue()
        ->isType(ConnectorTypeSlug::SocietyOne)->toBeTrue()
        ->isType(ConnectorType::where('slug', ConnectorTypeSlug::FinanceOne)->value('id'))->toBeFalse()
        ->isType(ConnectorType::firstWhere('slug', ConnectorTypeSlug::FinanceOne))->toBeFalse()
        ->isType(ConnectorTypeSlug::FinanceOne)->toBeFalse();
});
