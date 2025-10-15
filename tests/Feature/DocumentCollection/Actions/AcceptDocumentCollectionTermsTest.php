<?php

declare(strict_types=1);

use App\DocumentCollection\Actions\AcceptDocumentCollectionTerms;
use App\Enums\TermSlug;
use App\Models\Application\Business;
use App\Models\Application\Commitment;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use App\Models\Application\Term;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    test()->travelTo('2025-09-28 15:53:00');
});

it('does not accept terms if the flag is false', function () {
    $request = DocumentCollectionRequest::factory()->create();

    app(AcceptDocumentCollectionTerms::class)->__invoke(
        documentCollectionRequest: $request,
        isTermsAccepted: false,
    );

    expect($request->refresh()->commitments)->toHaveCount(0);
});

it('does not accept terms if there are no people on the request', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness(Business::factory()->create())
            ->create()
        )
        ->create();

    app(AcceptDocumentCollectionTerms::class)->__invoke(
        documentCollectionRequest: $request,
        isTermsAccepted: true,
    );

    expect($request->refresh()->commitments)->toHaveCount(0);
});

it('does not change anything if the terms are already accepted', function () {
    $term = Term::forSlug(TermSlug::DocumentCollection)->first();

    $commitment = Commitment::factory()->create([
        'id' => '123',
    ]);
    $commitment->terms()->attach($term);

    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson(Person::factory()->create())
            ->create()
        )
        ->create();

    $request->commitments()->save($commitment);

    app(AcceptDocumentCollectionTerms::class)->__invoke(
        documentCollectionRequest: $request,
        isTermsAccepted: true,
    );

    expect($request->refresh()->commitments)
        ->toHaveCount(1)
        ->get(0)->id->toBe('123');
});

it('fails if the terms have not been seeded', function () {
    $term = Term::forSlug(TermSlug::DocumentCollection)->first();
    $term->delete();

    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson(Person::factory()->create())
            ->create()
        )
        ->create();

    app(AcceptDocumentCollectionTerms::class)->__invoke(
        documentCollectionRequest: $request,
        isTermsAccepted: true,
    );
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'Terms of use have not been created for the Documents Collection feature in this environment.',
);

it('creates the commitment to the terms for the documents collection request', function () {
    $request = DocumentCollectionRequest::factory()
        ->withApplication()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson(Person::factory()->create())
            ->create()
        )
        ->create();

    app(AcceptDocumentCollectionTerms::class)->__invoke(
        documentCollectionRequest: $request,
        isTermsAccepted: true,
    );

    expect($request->refresh()->commitments)
        ->toHaveCount(1)
        ->get(0)->committer_user_id->toBe($request->application->owner_id)
        ->get(0)->application_id->toBe($request->application->id)
        ->get(0)->terms->first()->slug->toBe(TermSlug::DocumentCollection->value);
});
