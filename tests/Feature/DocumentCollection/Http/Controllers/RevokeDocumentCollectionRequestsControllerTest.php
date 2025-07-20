<?php

declare(strict_types=1);

use App\DocumentCollection\Http\Controllers\RevokeDocumentCollectionRequestsController;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(RevokeDocumentCollectionRequestsController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()
            ->owned(User::factory()->create())
            ->consumerIndividual()
            ->create();

        postJson(route('api.v2.applications.enablement.document-collection.store', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('admin'))
            ->consumerIndividual()
            ->create();

        postJson(route('api.v2.applications.enablement.document-collection.store', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('can revoke an existing document collection request', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient()
            ->create();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.revoke', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
        )->assertNoContent();

        expect($documentCollectionRequest->refresh()->is_revoked)->toBeTrue();
    });
});
