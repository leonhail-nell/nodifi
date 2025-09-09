<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\User;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)->group('Slow', 'Lenders', 'LenderConnectors');

it('can add a new connector by user id', function (): void {
    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    $this
        ->artisan('app:add-connector')
        ->expectsQuestion('What user are you adding a connector for (id or email)?', $user->id)
        ->expectsQuestion('What connector type are you adding?', 'Now Finance Submission')
        ->expectsQuestion('What is the token-key value?', 'the test token key')
        ->assertExitCode(0);

    tap($user->ownedConnectors, function (Collection $connectors) {
        $this->assertSame(1, $connectors->count());

        $this->assertSame(ConnectorType::NOW_FINANCE, $connectors->first()->type->slug);
        $this->assertEqualsCanonicalizing([
            'token_key' => 'the test token key',
        ], $connectors->first()->settings->toArray());

        $this->assertSame('the test token key', $connectors->first()->settings->tokenKey);
    });
});

it('can add a new connector by user email', function (): void {
    /** @var \App\User $user */
    $user = User::factory()->active()->create([
        'email' => 'user@connector.test',
    ]);

    $this
        ->artisan('app:add-connector')
        ->expectsQuestion('What user are you adding a connector for (id or email)?', 'user@connector.test')
        ->expectsQuestion('What connector type are you adding?', 'Plenti Submission - Unsecured')
        ->expectsQuestion('What is the partner-id value?', 'the test partner id value')
        ->expectsQuestion('What is the broker-email value?', 'michael.dyrynda@nodifi.test')
        ->assertExitCode(0);

    tap($user->refresh()->ownedConnectors, function (Collection $connectors) {
        $this->assertSame(1, $connectors->count());

        tap($connectors->first(), function (Connector $connector) {
            $this->assertSame(ConnectorType::PLENTI_UNSECURED, $connector->type->slug);
            $this->assertEqualsCanonicalizing([
                'partner_id' => 'the test partner id value',
                'experience' => 'PersonalLoanBroker',
                'broker_email' => 'michael.dyrynda@nodifi.test',
            ], $connector->settings->toArray());

            $this->assertSame('PersonalLoanBroker', $connector->settings->experience());
            $this->assertSame('the test partner id value', $connector->settings->partnerId);
            $this->assertSame('michael.dyrynda@nodifi.test', $connector->settings->brokerEmail);
        });
    });
});
