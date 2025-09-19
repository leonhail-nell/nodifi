<?php

declare(strict_types=1);

use App\Models\Application\Commitment;
use App\Models\Application\Term;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can identify when a term is missing', function () {
    $commitment = Commitment::factory()->create();

    $term = Term::firstWhere(['slug' => Term::DOCUMENTS_COLLECTION_TERM_SLUG]);

    $commitment->terms()->attach($term);

    expect($commitment->hasTerm(
        Term::PRIVACY_MANUALLY_SIGNED_SLUG
    ))->toBeFalse();
});

it('can identify one term out of many', function () {
    $commitment = Commitment::factory()->create();

    $term1 = Term::firstWhere(['slug' => Term::DOCUMENTS_COLLECTION_TERM_SLUG]);
    $term2 = Term::firstWhere(['slug' => Term::PRIVACY_MANUALLY_SIGNED_SLUG]);
    $term3 = Term::firstWhere(['slug' => Term::PRIVACY_AND_CREDIT_GUIDE_QUOTE_MANUALLY_SIGNED_SLUG]);

    $commitment->terms()->attach([$term1->id, $term2->id, $term3->id]);

    expect($commitment->hasTerm(
        Term::PRIVACY_MANUALLY_SIGNED_SLUG
    ))->toBeTrue();
});

it('can identify many terms', function () {
    $commitment = Commitment::factory()->create();

    $term = Term::firstWhere(['slug' => Term::PRIVACY_MANUALLY_SIGNED_SLUG]);

    $commitment->terms()->attach($term);

    expect($commitment->hasTerm(
        Term::PRIVACY_AND_CREDIT_GUIDE_QUOTE_MANUALLY_SIGNED_SLUG,
        Term::PRIVACY_MANUALLY_SIGNED_SLUG,
        Term::DOCUMENTS_COLLECTION_TERM_SLUG
    ))->toBeTrue();
});
