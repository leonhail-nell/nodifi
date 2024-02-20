<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use App\Models\Application\Loan;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('LenderConnectors');

it('can resolve default credentials for an assister application', function (
    string $lender,
    array $defaults,
    string $applicationState,
    string $credentialsClass,
    array $resolved,
): void {
    config(["services.{$lender}" => $defaults]);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->targetAssister()
        ->withCreditOfficer()
        ->{$applicationState}()
        ->create();

    /** @var \App\Lenders\Credentials\Credentials $credentials */
    $credentials = Credentials::forApplication($application);

    $this->assertInstanceOf($credentialsClass, $credentials);

    foreach ($resolved as $property => $value) {
        $this->assertSame($value, $credentials->{$property});
    }
})->with('assisterSubmissionProvider');

it('can resolve the connector credentials for a lender application', function (
    LenderSlug $lenderSlug,
    array $defaults,
    string $applicationState,
    string $credentialsClass,
    array $resolved,
    string $connectorSlug,
): void {
    /** @var \App\User $owner */
    $owner = User::factory()->create();
    $owner->ownedConnectors()->forceCreate([
        'connector_type_id' => ConnectorType::where('slug', $connectorSlug)->value('id'),
        'settings' => call_user_func_array([$credentialsClass, 'make'], [$defaults]),
    ]);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetLender()->{$applicationState}()->create();

    $application->owner()->associate($owner)->save();

    /** @var \App\Lenders\Credentials\Credentials $credentials */
    $credentials = Credentials::forApplication($application);

    $this->assertInstanceOf($credentialsClass, $credentials);

    foreach ($resolved as $property => $value) {
        $this->assertSame($value, $credentials->{$property});
    }
})->with('lenderSubmissionProvider');

it('errors when there are no active connectors for the selected lender', function (
    LenderSlug $lenderSlug,
    array $defaults,
    string $applicationState,
    string $credentialsClass,
    array $resolved,
    string $connectorSlug,
): void {
    /** @var \App\User $owner */
    $owner = User::factory()->create();

    /** @var \App\Models\Application\Connector $connector */
    $connector = $owner->ownedConnectors()->forceCreate([
        'deleted_at' => Date::now(),
    ]);

    $connector->type()->associate(ConnectorType::firstWhere('slug', $connectorSlug))->save();

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetLender()->{$applicationState}()->withOwner()->create();

    $application->owner()->associate($owner)->save();

    $this->expectException(CredentialsException::class);

    Credentials::forApplication($application);
})->with('lenderSubmissionProvider');

it('errors when there is no selected lender', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->targetLender()->withOwner()->create();

    $application->loan()->save(
        Loan::factory()->create([
            'actual_lender_id' => null,
        ])
    );

    $this->expectException(CredentialsException::class);
    $this->expectExceptionMessage(CredentialsException::noLenderSelected()->getMessage());

    Credentials::forApplication($application);
});

dataset('assisterSubmissionProvider', function () {
    yield 'Now Finance' => [
        'now-finance',
        ['token-key' => 'the-token-key'],
        'withLoanSelectedLenderNowFinance',
        NowFinance::class,
        ['tokenKey' => 'the-token-key'],
    ];

    yield 'Plenti - Asset' => [
        'plenti',
        ['partner-asset-id' => 'the partner asset id', 'email' => 'plenti.asset@nodifi.test'],
        'withLoanSelectedLenderPlentiAsset',
        PlentiSecured::class,
        ['partnerId' => 'the partner asset id', 'brokerEmail' => 'plenti.asset@nodifi.test'],
    ];

    yield 'Plenti - Personal' => [
        'plenti',
        ['partner-personal-id' => 'the partner personal id', 'email' => 'plenti.personal@nodifi.test'],
        'withLoanSelectedLenderPlentiPersonal',
        PlentiUnsecured::class,
        ['partnerId' => 'the partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
    ];

    yield 'Society One' => [
        'society-one',
        ['aggregator-id' => 'the aggregator id', 'broker-id' => 'the broker id', 'api-key' => 'the api key'],
        'withLoanSelectedLenderSocietyOne',
        SocietyOne::class,
        ['aggregatorId' => 'the aggregator id', 'brokerId' => 'the broker id', 'apiKey' => 'the api key'],
    ];
});

dataset('lenderSubmissionProvider', function () {
    yield 'Now Finance' => [
        LenderSlug::NowFinance,
        ['token-key' => 'connector token key'],
        'withLoanSelectedLenderNowFinance',
        NowFinance::class,
        ['tokenKey' => 'connector token key'],
        'connector-submission-now-finance',
    ];

    yield 'Plenti - Unsecured' => [
        LenderSlug::Plenti,
        ['partner-id' => 'connector partner personal id', 'broker-email' => 'plenti.personal@nodifi.test'],
        'withLoanSelectedLenderPlentiPersonal',
        PlentiUnsecured::class,
        ['partnerId' => 'connector partner personal id', 'brokerEmail' => 'plenti.personal@nodifi.test'],
        'connector-submission-plenti-unsecured',
    ];

    yield 'Society One' => [
        LenderSlug::SocietyOne,
        ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
        'withLoanSelectedLenderSocietyOne',
        SocietyOne::class,
        ['aggregatorId' => 'connector aggregator id', 'brokerId' => 'connector broker id', 'apiKey' => 'connector api key'],
        'connector-submission-society-one',
    ];
});
