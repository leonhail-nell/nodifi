<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Lenders\Integrations\FinanceOne\Requests\GetBrokerPermissionRequest;
use App\Models\Application\ConnectorType;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns list of allowed brokers', function (array $credentials) {
    Saloon::fake([
        GetBrokerPermissionRequest::class => MockResponse::fixture("returns-list-of-brokers-{$credentials['broker-id']}"),
    ]);

    $connectorType = ConnectorType::firstWhere('slug', ConnectorType::FINANCE_ONE);
    $connector = $connectorType->makeCredentials($credentials);

    $request = GetBrokerPermissionRequest::make($connector)->send();

    expect($connector->aggregator)->toBeInstanceOf(Aggregator::class);
    expect($request->json())->toMatchSnapshot();
})->with('aggregatorProvider');

dataset('aggregatorProvider', function () {
    yield 'Nodifi' => [
        ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
    ];

    yield 'LMG' => [
        ['aggregator' => 'lmg', 'broker-id' => 'BE-ATHO'],
    ];
});
