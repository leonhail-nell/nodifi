<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('authorises the endpoint', function () {
    $application = Application::factory()->withLoan()->create();

    DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    getJson(route('api.v2.applications.customer.document-collection.show', [
        'application' => $application->guid,
    ]))->assertUnauthorized();
});

it('prevents access if user not linked to the application', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    getJson(route('api.v2.applications.customer.document-collection.show', [
        'application' => $application->guid,
    ]))->assertForbidden();
});

it('prevents returning the request if the user is not associated with an active document collection request', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    getJson(route('api.v2.applications.customer.document-collection.show', [
        'application' => $application->guid,
    ]))->assertForbidden();
});

it('prevents returning the request if the users document collection request is not active in customer portal', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->create([
            'is_enabled_in_client_portal' => false,
        ]);

    getJson(route('api.v2.applications.customer.document-collection.show', [
        'application' => $application->guid,
    ]))->assertForbidden();
});

it('returns an existing request if the users document collection request if active in customer portal', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $activeRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->create([
            'is_enabled_in_client_portal' => true,
        ]);

    getJson(route('api.v2.applications.customer.document-collection.show', [
        'application' => $application->guid,
    ]))->assertOk()
        ->tap(function (TestResponse $response) use ($activeRequest) {
            expect($response->json())
                ->id->toBe($activeRequest->id);
        });
});
