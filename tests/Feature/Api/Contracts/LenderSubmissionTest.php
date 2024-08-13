<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\LenderSubmission;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of lender submissions', function (): void {
    /** @var \App\Models\Application\LenderSubmission $lenderSubmission */
    $lenderSubmission = LenderSubmission::factory()->times(2)->create();

    $this
        ->withResourceType('lender-submissions')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($lenderSubmission)
        ->assertJsonSchema('schemas/lender-submission.index.json');
});

it('sets valid status enum values for lender submission', function (?string $status): void {
    /** @var \App\Models\Application\LenderSubmission $lead */
    $lead = LenderSubmission::factory()->create([
        'status' => $status,
    ]);

    $this
        ->withResourceType('lender-submissions')
        ->doRead($lead->getKey())
        ->assertOk()
        ->assertFetchedOne($lead)
        ->assertJsonSchema('schemas/lender-submission.show.json');
})->with('statusDataProvider');

it('sets valid active enum values for lender submission', function (?string $active): void {
    /** @var \App\Models\Application\LenderSubmission $lead */
    $lead = LenderSubmission::factory()->create([
        'active' => $active,
    ]);

    $this
        ->withResourceType('lender-submissions')
        ->doRead($lead->getKey())
        ->assertOk()
        ->assertFetchedOne($lead)
        ->assertJsonSchema('schemas/lender-submission.show.json');
})->with('activeDataProvider');

dataset('statusDataProvider', function () {
    yield 'Lender Submission Dispatched' => ['Lender Submission Dispatched'];

    yield 'Lender Submission Successful' => ['Lender Submission Successful'];

    yield 'Lender Submission Failed' => ['Lender Submission Failed'];

    yield 'Null' => [null];
});

dataset('activeDataProvider', function () {
    yield 'One' => ['1'];

    yield 'Zero' => ['0'];

    yield 'Null' => [null];
});
