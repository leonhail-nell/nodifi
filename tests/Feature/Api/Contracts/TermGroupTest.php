<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\TermGroup;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Terms\TermSeeder;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class TermGroupTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_term_groups(): void
    {
        $this->seed(TermSeeder::class);

        $this
            ->withResourceType('term-groups')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/term-group.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_term_group(): void
    {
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
    }

    /**
     * @test
     *
     * @dataProvider termGroupSourceProvider
     */
    public function it_sets_valid_source_enum_values(?string $source): void
    {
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
    }

    /** @test */
    public function it_identifies_invalid_source_enum_value(): void
    {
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
    }

    public function termGroupSourceProvider(): iterable
    {
        yield 'Seed' => ['seed'];
        yield 'Api' => ['api'];
    }
}
