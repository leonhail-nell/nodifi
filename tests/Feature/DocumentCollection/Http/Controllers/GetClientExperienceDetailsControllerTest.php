<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\User;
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
