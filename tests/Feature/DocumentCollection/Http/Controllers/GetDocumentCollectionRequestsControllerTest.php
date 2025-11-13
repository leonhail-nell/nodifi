<?php

declare(strict_types=1);

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns structured document collection request data', function () {
    $application = Application::factory()
        ->owned($actor = User::factory()->create())
        ->consumerIndividual()
        ->create();

    $request1 = DocumentCollectionRequest::factory()
        ->viaEmail()
        ->withApplication($application)
        ->withRecipient($application->primaryApplicant())
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($application->primaryApplicant())
            ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
            ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
            ->withDocument(DocumentCollectionDocument::factory()->customDocument()->create())
            ->create()
        )
        ->create();

    $request2 = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withCustomEmailRecipient('foo@bar.com')
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person = Person::factory()->create())
            ->withDocument(DocumentCollectionDocument::factory()->customDocument()->create())
            ->create()
        )
        ->create();

    $request3 = DocumentCollectionRequest::factory()
        ->withApplication($application)
        ->withCustomPhoneRecipient('0400000000')
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness($business = Business::factory()->create())
            ->withDocument(DocumentCollectionDocument::factory()->customDocument()->create())
            ->create()
        )
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.document-collection.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(3)
            ->{0}->id->toBe($application->primaryApplicant()->id)
            ->{0}->name->toBe('Jane Smith')
            ->{0}->phone->toBe('0413 688 492')
            ->{0}->email->toBe('johnsmith@emailaddress.com')
            ->{0}->hasRequestsViaEmail->toBeTrue()
            ->{0}->hasRequestsViaPhone->toBeFalse()
            ->{0}->existingRequest->id->toBe($request1->id)
            ->{0}->existingRequest->subjects->toHaveCount(1)
            ->{0}->existingRequest->subjects->{0}->id->toBe($application->primaryApplicant()->id)
            ->{0}->existingRequest->subjects->{0}->name->toBe('Jane Smith')
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->toHaveCount(3)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{0}->type->toBe(DocumentType::TaxReturn->value)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{1}->type->toBe(DocumentType::Payslips->value)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{2}->type->toBe(DocumentType::Custom->value)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{2}->name->toBe('My Custom Document')
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{2}->description->toBe('Please upload "My Custom Document" for record-keeping purposes.')
            ->{1}->id->toBe('foo@bar.com')
            ->{1}->name->toBe('foo@bar.com')
            ->{1}->phone->toBe('')
            ->{1}->email->toBe('foo@bar.com')
            ->{1}->hasRequestsViaEmail->toBeTrue()
            ->{1}->hasRequestsViaPhone->toBeFalse()
            ->{1}->existingRequest->id->toBe($request2->id)
            ->{1}->existingRequest->subjects->toHaveCount(1)
            ->{1}->existingRequest->subjects->{0}->id->toBe($person->id)
            ->{1}->existingRequest->subjects->{0}->name->toBe($person->display_name)
            ->{1}->existingRequest->subjects->{0}->requestedDocuments->toHaveCount(1)
            ->{2}->id->toBe('0400000000')
            ->{2}->name->toBe('0400000000')
            ->{2}->phone->toBe('0400 000 000')
            ->{2}->email->toBe('')
            ->{2}->hasRequestsViaEmail->toBeFalse()
            ->{2}->hasRequestsViaPhone->toBeTrue()
            ->{2}->existingRequest->id->toBe($request3->id)
            ->{2}->existingRequest->subjects->toHaveCount(1)
            ->{2}->existingRequest->subjects->{0}->id->toBe($business->id)
            ->{2}->existingRequest->subjects->{0}->name->toBe($business->display_name)
            ->{2}->existingRequest->subjects->{0}->requestedDocuments->toHaveCount(1)
        );
});

it('returns the most recent non-void document collection request for a single recipient', function () {
    $application = Application::factory()
        ->owned($actor = User::factory()->create())
        ->consumerIndividual()
        ->create();

    DocumentCollectionRequest::factory()
        ->viaPhone()
        ->withApplication($application)
        ->withRecipient($application->primaryApplicant())
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($application->primaryApplicant())
            ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
            ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
            ->withDocument(DocumentCollectionDocument::factory()->customDocument()->create())
            ->create()
        )
        ->create([
            'created_at' => now()->subDays(2),
        ]);

    DocumentCollectionRequest::factory()
        ->viaPhone()
        ->expired()
        ->withApplication($application)
        ->withRecipient($application->primaryApplicant())
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($application->primaryApplicant())
            ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
            ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
            ->withDocument(DocumentCollectionDocument::factory()->customDocument()->create())
            ->create()
        )
        ->create([
            'created_at' => now()->addDays(2),
        ]);

    $newerRequest = DocumentCollectionRequest::factory()
        ->viaEmail()
        ->withApplication($application)
        ->withRecipient($application->primaryApplicant())
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($application->primaryApplicant())
            ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
            ->withDocument(DocumentCollectionDocument::factory()->payslip()->create())
            ->withDocument(DocumentCollectionDocument::factory()->customDocument()->create())
            ->create()
        )
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.document-collection.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->id->toBe($application->primaryApplicant()->id)
            ->{0}->name->toBe('Jane Smith')
            ->{0}->phone->toBe('0413 688 492')
            ->{0}->email->toBe('johnsmith@emailaddress.com')
            ->{0}->hasRequestsViaEmail->toBeTrue()
            ->{0}->hasRequestsViaPhone->toBeFalse()
            ->{0}->existingRequest->id->toBe($newerRequest->id)
            ->{0}->existingRequest->subjects->toHaveCount(1)
            ->{0}->existingRequest->subjects->{0}->id->toBe($application->primaryApplicant()->id)
            ->{0}->existingRequest->subjects->{0}->name->toBe('Jane Smith')
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->toHaveCount(3)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{0}->type->toBe(DocumentType::TaxReturn->value)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{1}->type->toBe(DocumentType::Payslips->value)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{2}->type->toBe(DocumentType::Custom->value)
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{2}->name->toBe('My Custom Document')
            ->{0}->existingRequest->subjects->{0}->requestedDocuments->{2}->description->toBe('Please upload "My Custom Document" for record-keeping purposes.')
        );
});
