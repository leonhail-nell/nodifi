<?php

declare(strict_types=1);

use App\Enums\TermSlug;
use App\Models\Application\Commitment;
use App\Models\Application\Term;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can identify when a term is missing', function () {
    $commitment = Commitment::factory()->create();

    $term = Term::forSlug(TermSlug::BidDocumentManuallySigned)->first();

    $commitment->terms()->attach($term);

    expect($commitment->hasTerm(
        TermSlug::PrivacyAndCreditGuideQuoteManuallySigned,
    ))->toBeFalse();
});

it('can identify one term out of many', function () {
    $commitment = Commitment::factory()->create();

    $term1 = Term::forSlug(TermSlug::BidDocumentManuallySigned)->first();
    $term2 = Term::forSlug(TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)->first();
    $term3 = Term::forSlug(TermSlug::PrivacyManuallySigned)->first();

    $commitment->terms()->attach([$term1->id, $term2->id, $term3->id]);

    expect($commitment->hasTerm(
        TermSlug::PrivacyManuallySigned,
    ))->toBeTrue();
});

it('can identify many terms', function () {
    $commitment = Commitment::factory()->create();

    $term = Term::forSlug(TermSlug::DocumentCollection)->first();

    $commitment->terms()->attach($term);

    expect($commitment->hasTerm(
        TermSlug::BidDocumentManuallySigned,
        TermSlug::DocumentCollection,
        TermSlug::PrivacyManuallySigned,
    ))->toBeTrue();
});
