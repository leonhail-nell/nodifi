<?php

declare(strict_types=1);

use App\DocumentCollection\Actions\CreateDocumentCollectionFile;
use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Jobs\UploadDocumentCollectionFileToBox;
use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Queue::fake();
    Storage::fake();
    Notification::fake();
});

it('creates the record', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    $collectedFile = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
    );

    expect($collectedFile)
        ->id->not->toBeNull()
        ->document_collection_request_id->toBe($request->id)
        ->type->toBe(DocumentType::Payslip)
        ->custom_name->toBe('')
        ->person_id->toBeNull()
        ->business_id->toBeNull();
});

it('stores the uploaded files against the record', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    $collectedFile = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
    );

    expect($collectedFile)
        ->getFile()
        ->toBe("document-collection-files/{$collectedFile->id}/test.png");
});

it('dispatches a notification if required', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()
            ->owned()
            ->create()
        )
        ->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
    );

    Notification::assertSentTo(
        notifiable: $request->application->owner,
        notification: DocumentsReceived::class
    );
});

it('dispatches the job to upload files to Box', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
    );

    Queue::assertPushed(UploadDocumentCollectionFileToBox::class);
});

it('only saves names for custom documents', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    $payslip = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
        name: 'My Custom Payslip'
    );

    $custom = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Custom,
        name: 'My Custom Payslip'
    );

    expect($payslip->custom_name)->toBe('');
    expect($custom->custom_name)->toBe('My Custom Payslip');
});

it('attaches a business', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    $collectedFile = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
        businessId: ($business = Business::factory()->create())->id,
    );

    expect($collectedFile)
        ->person_id->toBeNull()
        ->business_id->toBe($business->id);
});

it('attaches a person', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    $collectedFile = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
        personId: ($person = Person::factory()->create())->id,
    );

    expect($collectedFile)
        ->person_id->toBe($person->id)
        ->business_id->toBeNull();
});

it('does not attach both a person and a business', function () {
    $request = DocumentCollectionRequest::factory()->create();

    $file = UploadedFile::fake()->create('test.png', 2048);

    $collectedFile = app(CreateDocumentCollectionFile::class)->__invoke(
        documentCollectionRequest: $request,
        uploadedFile: $file,
        type: DocumentType::Payslip,
        personId: ($person = Person::factory()->create())->id,
        businessId: Business::factory()->create()->id,
    );

    expect($collectedFile)
        ->person_id->toBe($person->id)
        ->business_id->toBeNull();
});
