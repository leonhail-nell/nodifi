<?php

declare(strict_types=1);

use App\DocumentCollection\Actions\AcceptDocumentCollectionTerms;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use App\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;

use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Storage::fake();
    Queue::fake();
    Notification::fake();
});

it('authorises the endpoint', function () {
    $application = Application::factory()->withLoan()->create();
    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]),
    )->assertUnauthorized();
});

it('prevents uploading a file if the document collection request is not for this application', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->create())
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]),
        data: [
            'file' => UploadedFile::fake()->create('test.pdf', 2048),
            'type' => DocumentType::Payslips,
            'personId' => $person->id,
            'isTermsAccepted' => true,
        ])->assertForbidden();
});

it('prevents sending the notification if the user is not associated with the provided document collection request', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()->consumerIndividual()->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $documentCollectionRequest = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]),
        data: [
            'file' => UploadedFile::fake()->create('test.pdf', 2048),
            'type' => DocumentType::Payslips,
            'personId' => $person->id,
            'isTermsAccepted' => true,
        ])->assertForbidden();
});

it('returns not found if the active document is no longer enabled in client portal', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
            'file' => UploadedFile::fake()->create('test.pdf', 2048),
            'type' => DocumentType::Custom,
            'personId' => $person->id,
            'name' => 'Foo Bar',
            'isTermsAccepted' => true,
        ])->assertForbidden();

    expect(DocumentCollectionFile::count())->toBe(0);

    Storage::assertDirectoryEmpty('document-collection-files');
});

it('uploads a file', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->create();

    postJson(route('api.v2.applications.customer.document-collection.upload', [
        'application' => $request->application,
        'documentCollectionRequest' => $request,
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
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness($business = Business::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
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
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->revoked()
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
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
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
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
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
            'file' => UploadedFile::fake()->create('test.pdf', 2048),
            'type' => DocumentType::Custom,
            'personId' => $person->id,
            'name' => '',
            'isTermsAccepted' => true,
        ])->assertJsonValidationErrors(['name']);
});

it('fails if the terms are not accepted', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->create();

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
            'file' => UploadedFile::fake()->create('test.pdf', 2048),
            'type' => DocumentType::Payslips,
            'personId' => $person->id,
            'isTermsAccepted' => false,
        ])->assertJsonValidationErrors(['isTermsAccepted']);
});

it('accepts the terms', function () {
    $actor = User::factory()->active()->customer()->create();
    actingAs($actor);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $person = Person::factory()->create();
    $application->users()->attach($actor, ['person_id' => $person->id, 'fact_find_enabled' => true]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withRecipient($person)
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->create()
        )
        ->isEnabledInClientPortal()
        ->create();

    AcceptDocumentCollectionTerms::shouldBeInvoked()
        ->once()
        ->withArgs(fn ($documentCollectionRequest, $isTermsAccepted) => $documentCollectionRequest->is($request) && $isTermsAccepted);

    postJson(
        uri: route('api.v2.applications.customer.document-collection.upload', [
            'application' => $application->guid,
            'documentCollectionRequest' => $request->id,
        ]),
        data: [
            'file' => UploadedFile::fake()->create('test.pdf', 2048),
            'type' => DocumentType::Payslips,
            'personId' => $person->id,
            'isTermsAccepted' => true,
        ])->assertNoContent();
});
