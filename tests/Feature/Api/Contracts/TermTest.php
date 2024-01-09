<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Term;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Terms\TermSeeder;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of terms', function (): void {
    $this->seed(TermSeeder::class);

    $this
        ->withResourceType('terms')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/term.index.json');
});

it('checks the schema format of a single term', function (): void {
    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('terms')
        ->doRead($term->getKey())
        ->assertOk()
        ->assertFetchedOne($term)
        ->assertJsonSchema('schemas/term.show.json');
});
