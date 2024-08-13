<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\TermGroup;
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

it('returns the paginated list of term groups', function () {
    $this->seed(TermSeeder::class);

    $this
        ->withResourceType('term-groups')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/term-group.index.json');
});

it('checks the schema format of a single term group', function () {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->create([
        'source' => 'api',
    ]);

    $this
        ->withResourceType('term-groups')
        ->doRead($termGroup->getKey())
        ->assertOk()
        ->assertFetchedOne($termGroup)
        ->assertJsonSchema('schemas/term-group.show.json');
});

it('sets valid source enum values', function (?string $source) {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->create([
        'source' => $source,
    ]);

    $this
        ->withResourceType('term-groups')
        ->doRead($termGroup->getKey())
        ->assertOk()
        ->assertFetchedOne($termGroup)
        ->assertJsonSchema('schemas/term-group.show.json');
})->with('termGroupSourceProvider');

it('identifies invalid source enum value', function () {
    $this
        ->withResourceType('term-groups')
        ->doCreate([
            'type' => 'term-groups',
            'attributes' => [
                'slug' => 'plenti-for-applicaton',
                'description' => 'plenti description',
                'source' => 'Invalid',
            ],
        ])
        ->assertStatus(422);
});

dataset('termGroupSourceProvider', function () {
    yield 'Seed' => ['seed'];

    yield 'Api' => ['api'];
});
