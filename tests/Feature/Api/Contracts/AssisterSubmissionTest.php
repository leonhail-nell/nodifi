<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\AssisterSubmission;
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

it('returns the paginated list of assister submission', function (): void {
    /** @var \App\Models\Application\AssisterSubmission $assister_submission */
    $assister_submission = AssisterSubmission::factory()->times(2)->setSfOpportunityId()->create();

    $this
        ->withResourceType('assister-submissions')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($assister_submission)
        ->assertJsonSchema('schemas/assister-submission.index.json');
});

it('checks the schema format of a single assister submission', function (): void {
    /** @var \App\Models\Application\AssisterSubmission $assister_submission */
    $assister_submission = AssisterSubmission::factory()->setSfOpportunityId()->create();

    $this
        ->withResourceType('assister-submissions')
        ->doRead($assister_submission->getKey())
        ->assertOk()
        ->assertFetchedOne($assister_submission)
        ->assertJsonSchema('schemas/assister-submission.show.json');
});

it('sets valid active enum values', function (?string $active): void {
    /** @var \App\Models\Application\AssisterSubmission $assister_submission */
    $assister_submission = AssisterSubmission::factory()->setSfOpportunityId()->create([
        'active' => $active,
    ]);

    $this
        ->withResourceType('assister-submissions')
        ->doRead($assister_submission->getKey())
        ->assertOk()
        ->assertFetchedOne($assister_submission)
        ->assertJsonSchema('schemas/assister-submission.show.json');
})->with('activeProvider');

dataset('activeProvider', function () {
    yield 'One' => ['1'];

    yield 'Zero' => ['0'];

    yield 'Null' => [null];
});
