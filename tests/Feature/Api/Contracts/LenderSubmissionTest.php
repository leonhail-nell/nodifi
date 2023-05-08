<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\LenderSubmission;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class LenderSubmissionTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_lender_submissions(): void
    {
        /** @var \App\Models\Application\LenderSubmission $lenderSubmission */
        $lenderSubmission = LenderSubmission::factory()->times(2)->create();

        $this
            ->withResourceType('lender-submissions')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($lenderSubmission)
            ->assertJsonSchema('schemas/lender-submission.index.json');
    }

    /**
     * @test
     *
     * @dataProvider statusDataProvider
     */
    public function it_sets_valid_status_enum_values_for_lender_submission(?string $status): void
    {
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
    }

    /**
     * @test
     *
     * @dataProvider activeDataProvider
     */
    public function it_sets_valid_active_enum_values_for_lender_submission(?string $active): void
    {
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
    }

    public function statusDataProvider(): iterable
    {
        yield 'Lender Submission Dispatched' => ['Lender Submission Dispatched'];
        yield 'Lender Submission Successful' => ['Lender Submission Successful'];
        yield 'Lender Submission Failed' => ['Lender Submission Failed'];
        yield 'Null' => [null];
    }

    public function activeDataProvider(): iterable
    {
        yield 'One' => ['1'];
        yield 'Zero' => ['0'];
        yield 'Null' => [null];
    }
}
