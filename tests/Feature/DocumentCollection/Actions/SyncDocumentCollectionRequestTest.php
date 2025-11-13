<?php

declare(strict_types=1);

use App\DocumentCollection\Actions\SyncDocumentCollectionRequest;
use App\DocumentCollection\Data\Requests\SubjectData;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    test()->travelTo('2025-09-28 15:53:00');
});

describe(SyncDocumentCollectionRequest::class, function () {
    it('syncs subjects to an empty document collection request', function () {
        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application = Application::factory()
                ->consumerIndividual()
                ->create()
            )
            ->withRecipient($individual = $application->primaryApplicant())
            ->create();

        $newIndividual = SubjectData::fromPersistDocumentCollectionRequest([
            'id' => $individual->id,
            'requestedDocuments' => [
                [
                    'type' => DocumentType::DriversLicence->value,
                ],
            ],
        ]);

        expect(app(SyncDocumentCollectionRequest::class)
            ->__invoke(
                documentCollectionRequest: $documentCollectionRequest,
                individuals: collect([$newIndividual]),
                entities: collect(),
                sentToPhone: false,
            ))
            ->toBeInstanceOf(DocumentCollectionRequest::class)
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($individual)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::DriversLicence);
    });

    it('removes any subjects of an existing document collection request', function () {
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
            ->create();

        $application->people()->save($newPerson = Person::factory()->create());

        $newIndividual = SubjectData::fromPersistDocumentCollectionRequest([
            'id' => $newPerson->id,
            'requestedDocuments' => [
                [
                    'type' => DocumentType::DriversLicence->value,
                ],
            ],
        ]);

        expect(app(SyncDocumentCollectionRequest::class)
            ->__invoke(
                documentCollectionRequest: $documentCollectionRequest,
                individuals: collect([$newIndividual]),
                entities: collect(),
                sentToPhone: false
            ))
            ->toBeInstanceOf(DocumentCollectionRequest::class)
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($newPerson)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::DriversLicence);
    });

    it('allows an update viaPhone on existing document collection request when for an individual', function () {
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
                'via_phone' => false,
            ]);

        $application->people()->save($newPerson = Person::factory()->create());

        $newIndividual = SubjectData::fromPersistDocumentCollectionRequest([
            'id' => $newPerson->id,
            'requestedDocuments' => [
                [
                    'type' => DocumentType::DriversLicence->value,
                ],
            ],
        ]);

        expect(app(SyncDocumentCollectionRequest::class)
            ->__invoke(
                documentCollectionRequest: $documentCollectionRequest,
                individuals: collect([$newIndividual]),
                entities: collect(),
                sentToPhone: true
            ))
            ->toBeInstanceOf(DocumentCollectionRequest::class)
            ->via_phone->toBeTrue()
            ->subjects->count()->toBe(1)
            ->subjects->first()->isForPerson($newPerson)->toBeTrue()
            ->subjects->first()->documents->count()->toBe(1)
            ->subjects->first()->documents->first()->type->toBe(DocumentType::DriversLicence);
    });
});
