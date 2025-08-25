<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\User;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    config(['services.bank_statements' => [
        'domain' => 'nodifi.test',
        'multibank' => [
            'iframe_url' => 'https://testing-multibank.test/',
            'referral_code_90_days' => 'foo',
            'referral_code_180_days' => 'bar',
            'referral_code_365_days' => 'baz',
        ],
        'centrelink' => [
            'iframe_url' => 'https://testing-centrelink.test/',
            'referral_code' => 'lorem',
        ],
    ]]);
});

it('returns 404 if a bank statement request is void', function () {
    $request = BankStatementRequest::factory()
        ->withRecipient()
        ->withApplication()
        ->expired()
        ->create();

    getJson(route('api.v2.bank-statements.details', [
        'hashId' => Hashids::encode($request->id),
    ]))
        ->assertNotFound();
});

it('returns broker details if not void', function () {
    $application = Application::factory()
        ->grouped([
            'name' => 'Test Group',
        ])
        ->owned(User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'Name',
            'email' => 'test@email.test',
            'phone' => '0400000000',
        ]))
        ->create();

    $request = BankStatementRequest::factory()
        ->withRecipient()
        ->forApplication($application)
        ->create([
            'statement_period' => StatementPeriod::NinetyDays,
        ]);

    getJson(route('api.v2.bank-statements.details', [
        'hashId' => Hashids::encode($request->id),
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->centrelinkIframeUrl->toBe('https://testing-centrelink.test/lorem-'.Hashids::encode($request->id))
            ->multibankIframeUrl->toBe('https://testing-multibank.test/foo-'.Hashids::encode($request->id))
            ->brandColour->toBe('#009CDE')
            ->brandLogo->toBe('')
            ->brokerName->toBe('Test Name')
            ->brokerEmail->toBe('test@email.test')
            ->brokerPhone->toBe('0400 000 000')
            ->groupName->toBe('Test Group')
            ->existingRequest->not->toBeNull()
        );
});
