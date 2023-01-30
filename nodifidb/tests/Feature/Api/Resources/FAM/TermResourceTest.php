<?php

namespace Tests\Feature\Api\Resources\FAM;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use TermSeeder;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class TermResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_should_be_able_to_read_all_terms()
    {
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

        $this->assertEquals($terms->json('meta.page.to'), count($terms->json('data')));
    }

    /** @test */
    public function it_should_be_able_to_create_term_group_when_creating_a_term()
    {
        $termResource = $this
            ->withResourceType('terms')
            ->doCreate([
                'type' => 'terms',
                'attributes' => [
                    'content' => 'Content for term here',
                ],
            ]);

        $this->assertNotEmpty($termResource->json('data.relationships.term-groups'));
    }

    /** @test */
    public function it_should_be_able_to_read_specific_terms_using_id()
    {
        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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
    }

    /** @test */
    public function it_should_be_able_to_read_specific_terms_using_group_term_slug()
    {
        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

        $this
            ->withResourceType('terms')
            ->doRead($term->getKey(), [
                'key' => [
                    'slug' => $term->getOriginal('slug'),
                ],
            ])
            ->assertFetchedOne($term);
    }

    /** @test */
    public function it_should_not_be_able_to_update_terms()
    {
        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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
    }

    /** @test */
    public function it_should_not_be_able_to_delete_terms()
    {
        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

        $this
            ->withResourceType('terms')
            ->doDelete($term->getKey())
            ->assertForbidden();
    }

    /** @test */
    public function it_should_be_able_to_read_all_term_groups()
    {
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

        $this->assertEquals($termGroups->json('meta.page.to'), count($termGroups->json('data')));
    }

    /** @test */
    public function it_should_be_able_to_create_term_group()
    {
        $this
            ->withResourceType('term-groups')
            ->doCreate([
                'type' => 'term-groups',
                'attributes' => [
                    'slug' => 'plenti-for-applicaton',
                ],
            ])
            ->assertStatus(201);

        $this->assertTrue(Resources::getModel('term-groups')->where('slug', 'plenti-for-applicaton')->exists());
    }

    /** @test */
    public function it_should_not_be_able_to_create_term_group_with_existing_slug()
    {
        $this
            ->withResourceType('term-groups')
            ->doCreate([
                'type' => 'term-groups',
                'attributes' => [
                    'slug' => 'plenti-personal-submission',
                ],
            ])
            ->assertStatus(422);
    }

    /** @test */
    public function it_should_not_be_able_to_update_term_group_with_existing_slug()
    {
        /** @var \App\Models\Application\TermGroup $termGroup */
        $termGroup = FactoryHelpers::factory('term-groups')->state('without-source')->create();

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
    }

    /** @test */
    public function it_should_not_be_able_to_update_term_group_source_equals_to_seed()
    {
        /** @var \App\Models\Application\TermGroup $termGroup */
        $termGroup = FactoryHelpers::factory('term-groups')->create([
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
    }

    /** @test */
    public function it_should_not_be_able_to_delete_term_group_source_equals_to_seed()
    {
        /** @var \App\Models\Application\TermGroup $termGroup */
        $termGroup = FactoryHelpers::factory('term-groups')->create([
            'source' => 'seed',
        ]);

        $this
            ->withResourceType('term-groups')
            ->doDelete($termGroup->getKey())
            ->assertForbidden();
    }

    /** @test */
    public function it_should_be_able_associate_terms_to_the_term_group()
    {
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

        $this->assertNotEmpty($termGroup->json('data.relationships.terms.data'));
    }

    /** @test */
    public function it_should_not_duplicate_terms_when_running_the_seeder_multiple_times()
    {
        $this->seed(TermSeeder::class);
        $term = Term::where('slug', 'b2c-summary-equifax-002')->get();
        $initialCount = $term->count();

        $this->seed(TermSeeder::class);
        $term1 = Term::where('slug', 'b2c-summary-equifax-002')->get();
        $finalCount = $term1->count();

        $this->assertEquals($finalCount, $initialCount);
    }

    /** @test */
    public function it_should_not_duplicate_term_group_when_running_the_seeder_multiple_times()
    {
        $this->seed(TermSeeder::class);

        $termGroup = TermGroup::where('slug', 'plenti-personal-submission')->get();
        $initialCount = $termGroup->count();

        $this->seed(TermSeeder::class);
        $termGroup1 = TermGroup::where('slug', 'plenti-personal-submission')->get();
        $finalCount = $termGroup1->count();

        $this->assertEquals($finalCount, $initialCount);
    }

    /** @test */
    public function it_should_not_duplicate_term_group_relationship_to_terms_when_running_the_seeder_multiple_times()
    {
        $this->seed(TermSeeder::class);

        $termGroup = TermGroup::firstWhere('slug', 'plenti-personal-submission');
        $initialCount = $termGroup->terms->count();

        $this->seed(TermSeeder::class);

        $termGroup1 = TermGroup::firstWhere('slug', 'plenti-personal-submission');
        $finalCount = $termGroup1->terms->count();

        $this->assertEquals($finalCount, $initialCount);
    }

    /** @test */
    public function it_should_be_able_remove_terms_to_the_term_group()
    {
        /** @var \App\Models\Application\TermGroup $termGroup */
        $termGroup = FactoryHelpers::factory('term-groups')->state('without-source')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertEmpty($termGroupUpdate->json('data.relationships.terms.data'));
    }

    /** @test */
    public function it_should_be_able_to_add_new_terms_to_the_term_group()
    {
        /** @var \App\Models\Application\TermGroup $termGroup */
        $termGroup = FactoryHelpers::factory('term-groups')->state('without-source')->create();

        /** @var \App\Models\Application\Term $term */
        $term = FactoryHelpers::factory('terms')->create();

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

        $this->assertEquals(2, $termGroup->terms->count());
    }

    /**
     * @test
     *
     * @dataProvider termGroupProvider
     */
    public function seeded_term_group_should_have_seed_value_for_source_field(string $slug)
    {
        $this->seed(TermSeeder::class);

        $termGroup = Resources::getModel('term-groups')->firstWhere('slug', $slug);

        $this->assertSame($termGroup->getOriginal('source'), 'seed');
    }

    public function termGroupProvider(): iterable
    {
        yield 'term-group-test-1' => ['term-group-test-1'];
        yield 'term-group-test-2' => ['term-group-test-2'];
        yield 'plenti-asset-submission' => ['plenti-asset-submission'];
        yield 'now-pl-submission-individual' => ['now-pl-submission-individual'];
        yield 'now-pl-submission-joint' => ['now-pl-submission-joint'];
        yield 'society-pl-submission' => ['society-pl-submission'];
        yield 'b2c-summary-individual' => ['b2c-summary-individual'];
        yield 'b2c-summary-joint' => ['b2c-summary-joint'];
        yield 'plenti-personal-submission' => ['plenti-personal-submission'];
    }
}
