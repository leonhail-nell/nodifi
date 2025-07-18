<?php

declare(strict_types=1);

use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Http\Controllers\UpdateDocumentCollectionRequestsController;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateDocumentCollectionRequestsController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()
            ->owned(User::factory()->create())
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($application->primaryApplicant())
            ->create();

        patchJson(route('api.v2.applications.enablement.document-collection.update', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]))->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('admin'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($application->primaryApplicant())
            ->create();

        patchJson(route('api.v2.applications.enablement.document-collection.update', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]))->assertForbidden();
    });

    it('can update an existing document collection request with different documents', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('link', 'https://todo.test')
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                        ->where('files', [])
                    ))
            );
    });

    it('fails to update a document collection request when custom document is missing name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                // Missing name and description
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.requestedDocuments.0.name', 'individuals.0.requestedDocuments.0.description');
    });

    it('fails to update a document collection request when custom document is missing name', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                'description' => 'Custom document description',
                                // Missing name
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.requestedDocuments.0.name');
    });

    it('fails to update a document collection request when custom document is missing description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                'name' => 'Custom Document Name',
                                // Missing description
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.requestedDocuments.0.description');
    });
});
