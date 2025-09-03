<?php

declare(strict_types=1);

use App\DocumentCollection\Actions\AcceptDocumentCollectionTerms;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Storage::fake();
    Queue::fake();
    Notification::fake();
});

it('uploads a file', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->create();

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => UploadedFile::fake()->create('test.pdf', 2048),
        'type' => DocumentType::Payslips,
        'personId' => $person->id,
        'isTermsAccepted' => true,
    ])->assertNoContent();

    expect(DocumentCollectionFile::count())->toBeOne();

    $file = DocumentCollectionFile::first();

    expect($file)
        ->type->toBe(DocumentType::Payslips)
        ->person_id->toBe($person->id)
        ->business_id->toBeNull()
        ->custom_name->toBe('')
        ->getFile()->toBe("document-collection-files/{$file->id}/test.pdf");

    Storage::assertExists("document-collection-files/{$file->id}/test.pdf");
});

it('uploads a custom document', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness($business = Business::factory()->create())
            ->create()
        )
        ->create();

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => UploadedFile::fake()->create('test.pdf', 2048),
        'type' => DocumentType::Custom,
        'businessId' => $business->id,
        'name' => 'Foo Bar',
        'isTermsAccepted' => true,
    ])->assertNoContent();

    expect(DocumentCollectionFile::count())->toBeOne();

    $file = DocumentCollectionFile::first();

    expect($file)
        ->type->toBe(DocumentType::Custom)
        ->person_id->toBeNull()
        ->business_id->toBe($business->id)
        ->custom_name->toBe('Foo Bar')
        ->getFile()->toBe("document-collection-files/{$file->id}/test.pdf");

    Storage::assertExists("document-collection-files/{$file->id}/test.pdf");
});

it('returns not found if the document is void', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->expired()
        ->create();

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => UploadedFile::fake()->create('test.pdf', 2048),
        'type' => DocumentType::Custom,
        'personId' => $person->id,
        'name' => 'Foo Bar',
        'isTermsAccepted' => true,
    ])->assertNotFound();

    expect(DocumentCollectionFile::count())->toBe(0);

    Storage::assertDirectoryEmpty('document-collection-files');
});

it('validates the file', function (?UploadedFile $file) {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->create();

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => $file,
        'type' => DocumentType::Custom,
        'personId' => $person->id,
        'name' => 'Foo Bar',
        'isTermsAccepted' => true,
    ])->assertJsonValidationErrors(['file']);
})->with([
    'Missing' => fn () => null,
    'Too big' => fn () => UploadedFile::fake()->create('toobig.pdf', 20480),
    'Bad Type' => fn () => UploadedFile::fake()->create('test.html', 2048, 'text/html'),
]);

it('validates the name', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->create();

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => UploadedFile::fake()->create('test.pdf', 2048),
        'type' => DocumentType::Custom,
        'personId' => $person->id,
        'name' => '',
        'isTermsAccepted' => true,
    ])->assertJsonValidationErrors(['name']);
});

it('fails if the terms are not accepted', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->create();

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => UploadedFile::fake()->create('test.pdf', 2048),
        'type' => DocumentType::Payslips,
        'personId' => $person->id,
        'isTermsAccepted' => false,
    ])->assertJsonValidationErrors(['isTermsAccepted']);
});

it('accepts the terms', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->create();

    AcceptDocumentCollectionTerms::shouldBeInvoked()
        ->once()
        ->withArgs(fn ($documentCollectionRequest, $isTermsAccepted) => $documentCollectionRequest->is($request) && $isTermsAccepted);

    postJson(route('api.v2.document-collection.upload', [
        'hashId' => $request->hashed_id,
    ]), [
        'file' => UploadedFile::fake()->create('test.pdf', 2048),
        'type' => DocumentType::Payslips,
        'personId' => $person->id,
        'isTermsAccepted' => true,
    ])->assertNoContent();
});
