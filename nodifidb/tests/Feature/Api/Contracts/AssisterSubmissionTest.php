<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssisterSubmissionTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_assister_submission()
    {
        /** @var \App\Models\Application\AssisterSubmission $assister_submission */
        $assister_submission = FactoryHelpers::factory('assister-submissions', 2)->state('set-sf-opportunity-id')->create();

        $this
            ->withResourceType('assister-submissions')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($assister_submission)
            ->assertJsonSchema('schemas/assister-submission.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_assister_submission()
    {
        /* @var \App\Models\Application\AssisterSubmission $assister_submission */
        $assister_submission = FactoryHelpers::factory('assister-submissions')->state('set-sf-opportunity-id')->create();

        $this
            ->withResourceType('assister-submissions')
            ->doRead($assister_submission->getKey())
            ->assertOk()
            ->assertFetchedOne($assister_submission)
            ->assertJsonSchema('schemas/assister-submission.show.json');
    }

    /**
     * @test
     *
     * @dataProvider activeProvider
     */
    public function it_sets_valid_active_enum_values(?string $active)
    {
        /* @var \App\Models\Application\AssisterSubmission $assister_submission */
        $assister_submission = FactoryHelpers::factory('assister-submissions')->state('set-sf-opportunity-id')->create([
            'active' => $active,
        ]);

        $this
            ->withResourceType('assister-submissions')
            ->doRead($assister_submission->getKey())
            ->assertOk()
            ->assertFetchedOne($assister_submission)
            ->assertJsonSchema('schemas/assister-submission.show.json');
    }

    public function activeProvider(): iterable
    {
        yield 'One' => ['1'];
        yield 'Zero' => ['0'];
        yield 'Null' => [null];
    }
}
