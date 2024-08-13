<?php

declare(strict_types=1);

use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Terms\TermSeeder;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('should be able to read all terms', function () {
    $this->seed(TermSeeder::class);

    $terms = $this
        ->withResourceType('terms')
        ->doSearch()
        ->assertOk()
        ->assertJsonFragment([
            'slug' => 'plenti-balloon-001',
            'description' => 'Plenti Asset where there is a balloon',
            'content' => 'I have explained the operation of the balloon payment option to my client and confirm it meets their requirements and objectives',
        ])
        ->assertJsonFragment([
            'slug' => 'now-discretionary-expenses-001',
            'description' => '*single application',
            'content' => 'I agree that my discretionary expenses may be reduced to accommodate the repayment of this personal loan',
        ])
        ->assertJsonSchema('schemas/term.index.json');

    expect(count($terms->json('data')))->toEqual($terms->json('meta.page.to'));
});

it('should be able to create term group when creating a term', function () {
    $termResource = $this
        ->withResourceType('terms')
        ->doCreate([
            'type' => 'terms',
            'attributes' => [
                'content' => 'Content for term here',
            ],
        ]);

    expect($termResource->json('data.relationships.term-groups'))->not->toBeEmpty();
});

it('should be able to read specific terms using id', function () {
    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('terms')
        ->doRead($term->getKey())
        ->assertOk()
        ->assertFetchedOne($term)
        ->assertJson([
            'data' => [
                'id' => (string) $term->getKey(),
            ],
        ]);
});

it('should be able to read specific terms using group term slug', function () {
    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('terms')
        ->doRead($term->getKey(), [
            'key' => [
                'slug' => $term->getOriginal('slug'),
            ],
        ])
        ->assertFetchedOne($term);
});

it('should not be able to update terms', function () {
    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('terms')
        ->doUpdate([
            'type' => 'terms',
            'id' => (string) $term->getKey(),
            'attributes' => [
                'content' => 'Update content for term here',
            ],
        ])
        ->assertForbidden();
});

it('should not be able to delete terms', function () {
    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $this
        ->withResourceType('terms')
        ->doDelete($term->getKey())
        ->assertForbidden();
});

it('should be able to read all term groups', function () {
    $termGroups = $this
        ->withResourceType('term-groups')
        ->doSearch()
        ->assertOk()
        ->assertJsonFragment([
            'slug' => 'plenti-personal-submission',
            'description' => 'Used for all Plenti Personal submissions',
            'source' => 'seed',
        ])
        ->assertJsonFragment([
            'slug' => 'society-pl-submission',
            'description' => 'Used for Society One Personal Loan submission',
            'source' => 'seed',
        ])
        ->assertJsonSchema('schemas/term-group.index.json');

    expect(count($termGroups->json('data')))->toEqual($termGroups->json('meta.page.to'));
});

it('should be able to create term group', function () {
    $this
        ->withResourceType('term-groups')
        ->doCreate([
            'type' => 'term-groups',
            'attributes' => [
                'slug' => 'plenti-for-applicaton',
            ],
        ])
        ->assertStatus(201);

    $this->assertDatabaseHas(TermGroup::class, [
        'slug' => 'plenti-for-applicaton',
    ]);
});

it('should not be able to create term group with existing slug', function () {
    $this
        ->withResourceType('term-groups')
        ->doCreate([
            'type' => 'term-groups',
            'attributes' => [
                'slug' => 'plenti-personal-submission',
            ],
        ])
        ->assertStatus(422);
});

it('should not be able to update term group with existing slug', function () {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->withoutSource()->create();

    $this
        ->withResourceType('term-groups')
        ->doUpdate([
            'type' => 'term-groups',
            'id' => (string) $termGroup->getKey(),
            'attributes' => [
                'slug' => 'plenti-personal-submission',
                'source' => 'seed',
            ],
        ])
        ->assertStatus(422);
});

it('should not be able to update term group source equals to seed', function () {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->create([
        'source' => 'seed',
    ]);

    $this
        ->withResourceType('term-groups')
        ->doUpdate([
            'type' => 'term-groups',
            'id' => (string) $termGroup->getKey(),
            'attributes' => [
                'slug' => 'not so plenti',
                'source' => 'seed',
            ],
        ])
        ->assertForbidden();
});

it('should not be able to delete term group source equals to seed', function () {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->create([
        'source' => 'seed',
    ]);

    $this
        ->withResourceType('term-groups')
        ->doDelete($termGroup->getKey())
        ->assertForbidden();
});

it('should be able associate terms to the term group', function () {
    $this->seed(TermSeeder::class);

    $term = Term::firstWhere('slug', 'b2c-summary-equifax-002');

    $termGroup = $this
        ->withResourceType('term-groups')
        ->doCreate([
            'type' => 'term-groups',
            'attributes' => [
                'slug' => 'plenti-submission-terms-1',
                'description' => 'Plenti Submission Terms',
            ],
            'relationships' => [
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                ],
            ],
        ])
        ->assertJsonFragment([
            'terms' => [
                'data' => [
                    [
                        'type' => 'terms',
                        'id' => (string) $term->getKey(),
                    ],
                ],
            ],
        ]);

    expect($termGroup->json('data.relationships.terms.data'))->not->toBeEmpty();
});

it('should not duplicate terms when running the seeder multiple times', function () {
    $this->seed(TermSeeder::class);
    $term = Term::where('slug', 'b2c-summary-equifax-002')->get();
    $initialCount = $term->count();

    $this->seed(TermSeeder::class);
    $term1 = Term::where('slug', 'b2c-summary-equifax-002')->get();
    $finalCount = $term1->count();

    expect($initialCount)->toEqual($finalCount);
});

it('should not duplicate term group when running the seeder multiple times', function () {
    $this->seed(TermSeeder::class);

    $termGroup = TermGroup::where('slug', 'plenti-personal-submission')->get();
    $initialCount = $termGroup->count();

    $this->seed(TermSeeder::class);
    $termGroup1 = TermGroup::where('slug', 'plenti-personal-submission')->get();
    $finalCount = $termGroup1->count();

    expect($initialCount)->toEqual($finalCount);
});

it('should not duplicate term group relationship to terms when running the seeder multiple times', function () {
    $this->seed(TermSeeder::class);

    $termGroup = TermGroup::firstWhere('slug', 'plenti-personal-submission');
    $initialCount = $termGroup->terms->count();

    $this->seed(TermSeeder::class);

    $termGroup1 = TermGroup::firstWhere('slug', 'plenti-personal-submission');
    $finalCount = $termGroup1->terms->count();

    expect($initialCount)->toEqual($finalCount);
});

it('should be able remove terms to the term group', function () {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->withoutSource()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $termGroup->terms()->sync([$term->getKey()]);

    $termGroupUpdate = $this
        ->withResourceType('term-groups')
        ->doUpdate([
            'type' => 'term-groups',
            'id' => (string) $termGroup->getKey(),
            'attributes' => [
                'source' => 'seed',
            ],
            'relationships' => [
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $term->getKey(),
                        ],
                    ],
                    'meta' => [
                        'strategy' => 'detach',
                    ],
                ],
            ],
        ]);

    expect($termGroupUpdate->json('data.relationships.terms.data'))->toBeEmpty();
});

it('should be able to add new terms to the term group', function () {
    /** @var \App\Models\Application\TermGroup $termGroup */
    $termGroup = TermGroup::factory()->withoutSource()->create();

    /** @var \App\Models\Application\Term $term */
    $term = Term::factory()->create();

    $termGroup->terms()->sync([$term->getKey()]);

    $secondTerm = Term::firstWhere('slug', 'b2c-summary-equifax-002');

    $this
        ->withResourceType('term-groups')
        ->doUpdate([
            'type' => 'term-groups',
            'id' => (string) $termGroup->getKey(),
            'attributes' => [
                'source' => 'seed',
            ],
            'relationships' => [
                'terms' => [
                    'data' => [
                        [
                            'type' => 'terms',
                            'id' => (string) $secondTerm->getKey(),
                        ],
                    ],
                ],
            ],
        ]);

    expect($termGroup->terms->count())->toEqual(2);
});

test('seeded term group should have seed value for source field', function (string $slug) {
    $this->seed(TermSeeder::class);

    $termGroup = TermGroup::firstWhere('slug', $slug);

    expect('seed')->toBe($termGroup->getOriginal('source'));
})->with('termGroupProvider');

dataset('termGroupProvider', function () {
    yield 'term-group-test-1' => ['term-group-test-1'];

    yield 'term-group-test-2' => ['term-group-test-2'];

    yield 'plenti-asset-submission' => ['plenti-asset-submission'];

    yield 'now-pl-submission-individual' => ['now-pl-submission-individual'];

    yield 'now-pl-submission-joint' => ['now-pl-submission-joint'];

    yield 'society-pl-submission' => ['society-pl-submission'];

    yield 'b2c-summary-individual' => ['b2c-summary-individual'];

    yield 'b2c-summary-joint' => ['b2c-summary-joint'];

    yield 'plenti-personal-submission' => ['plenti-personal-submission'];
});
