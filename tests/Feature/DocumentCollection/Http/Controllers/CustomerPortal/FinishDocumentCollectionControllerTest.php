<?php

declare(strict_types=1);

use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use App\User;
use Illuminate\Support\Facades\Notification;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('authorises the endpoint', function () {
    $application = Application::factory()->withLoan()->create();
    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.finish', ['application' => $application->guid, 'documentCollectionRequest' => $documentCollectionRequest->id]),
    )->assertUnauthorized();
});

it('prevents sending the notification if the user if the user document collection request is not for this application', function () {
    Notification::fake();

    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->create())
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.finish', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest,
        ]),
    )->assertForbidden();

    Notification::assertNothingSent();
});

it('prevents sending the notification if the user is not associated with the document collection request', function () {
    Notification::fake();

    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.finish', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest,
        ]),
    )->assertForbidden();

    Notification::assertNothingSent();
});

it('prevents sending the notification if the request is not enabled in client portal', function () {
    Notification::fake();

    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.finish', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest,
        ]),
    )->assertForbidden();

    Notification::assertNothingSent();
});

it('sends a notification', function () {
    Notification::fake();

    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->isEnabledInClientPortal()
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.finish', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest,
        ]),
    )->assertNoContent();

    Notification::assertSentTo($application->owner, function (DocumentsReceived $notification) use ($documentCollectionRequest) {
        return $notification instanceof DocumentsReceived && $notification->request->id === $documentCollectionRequest->id;
    });
});
