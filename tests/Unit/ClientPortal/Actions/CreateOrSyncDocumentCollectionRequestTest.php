<?php

declare(strict_types=1);

use App\ClientPortal\Actions\CreateOrSyncDocumentCollectionRequest;
use App\DocumentCollection\Data\Requests\SubjectData;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    test()->travelTo('2025-06-25 10:00:00');
});

describe(CreateOrSyncDocumentCollectionRequest::class, function () {
    it('creates a new document collection request with subjects if flag is true', function () {
        $documentCollectionRequest = app(CreateOrSyncDocumentCollectionRequest::class)
            ->__invoke(
                application: $application = Application::factory()
                    ->consumerIndividual()
                    ->create(),
                recipient: $individual = $application->primaryApplicant(),
                individuals: collect([
                    SubjectData::fromPersistDocumentCollectionRequest([
                        'id' => $individual->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport->value,
                            ],
                        ],
                    ]),
                ]),
                entities: collect(),
                clientPortalAccessible: true,
            );

        expect($documentCollectionRequest)
            ->toBeInstanceOf(DocumentCollectionRequest::class)
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($individual)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);
    });

    it('will not create a new document collection request with subjects if flag is false', function () {
        $documentCollectionRequest = app(CreateOrSyncDocumentCollectionRequest::class)
            ->__invoke(
                application: $application = Application::factory()
                    ->consumerIndividual()
                    ->create(),
                recipient: $individual = $application->primaryApplicant(),
                individuals: collect([
                    SubjectData::fromPersistDocumentCollectionRequest([
                        'id' => $individual->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport->value,
                            ],
                        ],
                    ]),
                ]),
                entities: collect(),
                clientPortalAccessible: false,
            );

        expect($documentCollectionRequest)
            ->toBeNull();
    });

    it('syncs an existing document collection request when flag is true', function () {
        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application = Application::factory()
                ->consumerIndividual()
                ->create()
            )
            ->withRecipient($individual = $application->primaryApplicant())
            ->create();

        $syncedDocumentCollectionRequest = app(CreateOrSyncDocumentCollectionRequest::class)
            ->__invoke(
                application: $application,
                recipient: $individual,
                individuals: collect([
                    SubjectData::fromPersistDocumentCollectionRequest([
                        'id' => $individual->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport->value,
                            ],
                        ],
                    ]),
                ]),
                entities: collect(),
                clientPortalAccessible: true,
            );

        expect($syncedDocumentCollectionRequest)
            ->toBeInstanceOf(DocumentCollectionRequest::class)
            ->id->toBe($documentCollectionRequest->id)
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($individual)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::Passport);
    });

    it('updates an existing document collection request to not be client portal accessible when flag is false but not the subject documents', function () {
        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application = Application::factory()
                ->consumerIndividual()
                ->create()
            )
            ->withRecipient($individual = $application->primaryApplicant())
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($individual)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
                ->create()
            )
            ->create([
                'is_enabled_in_client_portal' => true,
            ]);

        $updatedDocumentCollectionRequest = app(CreateOrSyncDocumentCollectionRequest::class)
            ->__invoke(
                application: $application,
                recipient: $individual,
                individuals: collect([
                    SubjectData::fromPersistDocumentCollectionRequest([
                        'id' => $individual->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport->value,
                            ],
                        ],
                    ]),
                ]),
                entities: collect(),
                clientPortalAccessible: false,
            );

        expect($updatedDocumentCollectionRequest)
            ->toBeInstanceOf(DocumentCollectionRequest::class)
            ->id->toBe($documentCollectionRequest->id)
            ->is_enabled_in_client_portal->toBeFalse()
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($individual)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(2)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::TaxReturn)
            ->subjects->first()->documents->last()->type->toBe(DocumentType::Payslips);
    });
});
