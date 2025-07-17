<?php

declare(strict_types=1);

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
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

it('returns previously uploaded file names with the existing request data', function () {
    Storage::fake();

    $application = Application::factory()->create();

    $person = Person::factory()->create();

    $business = Business::factory()->create();

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withFile(DocumentCollectionFile::factory()
            ->withUploadedFile('foo.txt')
            ->withPerson($person)
            ->create([
                'type' => DocumentType::Custom,
                'custom_name' => 'My Custom Document',
            ])
        )
        ->withFile(DocumentCollectionFile::factory()
            ->withUploadedFile('bar.pdf')
            ->withPerson($person)
            ->create([
                'type' => DocumentType::Custom,
                'custom_name' => 'My Custom Document',
            ])
        )
        ->withFile(DocumentCollectionFile::factory()
            ->withUploadedFile('baz.png')
            ->withBusiness($business)
            ->create([
                'type' => DocumentType::Payslip,
            ])
        )
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person)
            ->withDocument(DocumentCollectionDocument::factory()
                ->create([
                    // This one will have the custom file attached.
                    'type' => DocumentType::Custom,
                    'name' => 'My Custom Document',
                ])
            )
            ->withDocument(DocumentCollectionDocument::factory()
                ->create([
                    'type' => DocumentType::Custom,
                    'name' => 'My Other Custom Document',
                ])
            )
            ->withDocument(DocumentCollectionDocument::factory()
                ->create([
                    'type' => DocumentType::Payslip,
                ])
            )
            ->create()
        )
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness($business)
            ->withDocument(DocumentCollectionDocument::factory()
                ->create([
                    // This one will have the payslip file attached.
                    'type' => DocumentType::Payslip,
                ])
            )
            ->create()
        )
        ->create();

    getJson(route('api.v2.document-collection.details', [
        'hashId' => $request->hashed_id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->existingRequest->subjects->{0}->requestedDocuments->{0}->files->toBe([
                'foo.txt',
                'bar.pdf',
            ])
            ->existingRequest->subjects->{0}->requestedDocuments->{1}->files->toBe([])
            ->existingRequest->subjects->{0}->requestedDocuments->{2}->files->toBe([])
            ->existingRequest->subjects->{1}->requestedDocuments->{0}->files->toBe([
                'baz.png',
            ])
        );
});
