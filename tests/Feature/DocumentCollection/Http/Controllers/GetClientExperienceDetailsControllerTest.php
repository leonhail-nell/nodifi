<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns 404 if a document collection request is void', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->expired()
        ->create();

    getJson(route('api.v2.document-collection.details', [
        'hashId' => $request->hashed_id,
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

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    getJson(route('api.v2.document-collection.details', [
        'hashId' => $request->hashed_id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->brandColour->toBe('#009CDE')
            ->brandLogo->toBe('')
            ->brokerName->toBe('Test Name')
            ->brokerEmail->toBe('test@email.test')
            ->brokerPhone->toBe('0400 000 000')
            ->groupName->toBe('Test Group')
        );
});

it('throws an error when exceeds request limit', function () {
    config(['app.requests_per_minute' => 5]);
    $this->withMiddleware([
        ThrottleRequests::class,
    ]);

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

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    for ($i = 1; $i <= 5; $i++) {
        $response = getJson(route('api.v2.document-collection.details', [
            'hashId' => $request->hashed_id,
        ]))->assertOk();

        $response->assertHeader('X-RateLimit-Remaining', 5 - $i);
    }

    $response = getJson(route('api.v2.document-collection.details', [
        'hashId' => $request->hashed_id,
    ]))->assertStatus(Response::HTTP_TOO_MANY_REQUESTS);
});

it('allows sending multiple requests exceeding the rate limit with different hash IDs', function () {
    config(['app.requests_per_minute' => 2]);
    $this->withMiddleware([
        ThrottleRequests::class,
    ]);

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

    for ($i = 1; $i <= 3; $i++) {
        $request = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->create();

        getJson(route('api.v2.document-collection.details', [
            'hashId' => $request->hashed_id,
        ]))->assertOk();
    }
});
