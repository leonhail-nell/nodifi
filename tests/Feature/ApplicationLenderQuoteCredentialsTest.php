<?php

declare(strict_types=1);

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('LenderConnectors');

it('correctly gets default lender quote credentials', function (
    string $lender,
    array $defaults,
    string $credentialsClass,
    array $resolved,
    string $connectorSlug,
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
})->with('defaultQuoteCredentialsProvider');

it('correctly gets app owner lender quote credentials', function (
    array $defaults,
    string $credentialsClass,
    array $resolved,
    string $connectorSlug,
): void {
    /** @var \App\User $owner */
    $owner = User::factory()->create();

    /** @var \App\Models\Application\ConnectorType $connectorType */
    $connectorType = ConnectorType::firstWhere('slug', $connectorSlug);

    /** @var \App\Models\Application\Connector $connector */
    $connector = $owner->ownedConnectors()->create([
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
})->with('lenderQuoteCredentialsProvider');

/**
 * @dataProvider lenderQuoteCredentialsProvider
 */
it('correctly gets app credit officer lender quote credentials', function (
    array $defaults,
    string $credentialsClass,
    array $resolved,
    string $connectorSlug,
): void {
    /** @var \App\User $creditOfficer */
    $creditOfficer = User::factory()->create();

    /** @var \App\Models\Application\ConnectorType $connectorType */
    $connectorType = ConnectorType::firstWhere('slug', $connectorSlug);

    /** @var \App\Models\Application\Connector $connector */
    $connector = $creditOfficer->ownedConnectors()->create([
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
})->with('lenderQuoteCredentialsProvider');

dataset('defaultQuoteCredentialsProvider', function () {
    yield 'Society One' => [
        'society-one',
        ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
        SocietyOne::class,
        ['aggregatorId' => 'connector aggregator id', 'brokerId' => 'connector broker id', 'apiKey' => 'connector api key'],
        'connector-submission-society-one',
    ];

    yield 'Now Finance' => [
        'now-finance',
        ['token-key' => 'connector token key'],
        NowFinance::class,
        ['tokenKey' => 'connector token key'],
        'connector-submission-now-finance',
    ];

    yield 'Plenti - Unsecured' => [
        'plenti',
        ['partner-personal-id' => 'connector partner personal id', 'email' => 'plenti.personal@nodifi.test'],
        PlentiUnsecured::class,
        ['partnerId' => 'connector partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
        'connector-submission-plenti-unsecured',
    ];
});

dataset('lenderQuoteCredentialsProvider', function () {
    yield 'Society One' => [
        ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
        SocietyOne::class,
        ['aggregatorId' => 'connector aggregator id', 'brokerId' => 'connector broker id', 'apiKey' => 'connector api key'],
        'connector-submission-society-one',
    ];

    yield 'Now Finance' => [
        ['token-key' => 'connector token key'],
        NowFinance::class,
        ['tokenKey' => 'connector token key'],
        'connector-submission-now-finance',
    ];

    yield 'Plenti - Unsecured' => [
        ['partner-id' => 'connector partner personal id', 'broker-email' => 'plenti.personal@nodifi.test'],
        PlentiUnsecured::class,
        ['partnerId' => 'connector partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
        'connector-submission-plenti-unsecured',
    ];
});
