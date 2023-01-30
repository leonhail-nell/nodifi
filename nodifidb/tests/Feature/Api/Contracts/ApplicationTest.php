<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Application;
use App\Models\Application\Commitment;
use BadMethodCallException;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_an_individual_application()
    {
        /* @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey())
            ->assertOk()
            ->assertFetchedOne($application)
            ->assertJsonSchema('schemas/application.show.json');
    }

    /**
     * @test
     *
     * @dataProvider applicationTargetProvider
     */
    public function it_sets_valid_target_enum_values(?string $target)
    {
        /* @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'target' => $target,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey())
            ->assertOk()
            ->assertFetchedOne($application)
            ->assertJsonSchema('schemas/application.show.json');
    }

    /** @test */
    public function it_identifies_invalid_target_enum_value()
    {
        /* @var \App\Models\Application\Application $application */
        $application = tap(FactoryHelpers::factory('applications')->make()->setRawAttributes([
            'target' => 'Invalid',
        ]), fn (Application $application) => $application->save());

        $this->expectException(BadMethodCallException::class);

        $this
            ->withoutExceptionHandling()
            ->withResourceType('applications')
            ->doRead($application->getKey());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusProvider
     */
    public function it_sets_valid_status_enum_values(?string $status)
    {
        /* @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'status' => $status,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey())
            ->assertOk()
            ->assertFetchedOne($application)
            ->assertJsonSchema('schemas/application.show.json');
    }

    /** @test */
    public function it_identifies_invalid_status_enum_value()
    {
        /* @var \App\Models\Application\Application $application */
        $application = tap(
            FactoryHelpers::factory('applications')->create(),
            fn (Application $application) => $application->setRawAttributes([
                'status' => 'Invalid',
            ])->save()
        );

        $this->expectException(BadMethodCallException::class);

        $this
            ->withoutExceptionHandling()
            ->withResourceType('applications')
            ->doRead($application->getKey());
    }

    /**
     * @test
     *
     * @dataProvider applicationStageProvider
     */
    public function it_sets_valid_stage_enum_values(?string $stage)
    {
        /* @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'stage' => $stage,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey())
            ->assertOk()
            ->assertFetchedOne($application)
            ->assertJsonSchema('schemas/application.show.json');
    }

    /** @test */
    public function it_identifies_invalid_stage_enum_value()
    {
        /* @var \App\Models\Application\Application $application */
        $application = tap(
            FactoryHelpers::factory('applications')->create(),
            fn (Application $application) => $application->setRawAttributes([
                'stage' => 'Invalid',
            ])->save()
        );

        $this->expectException(BadMethodCallException::class);

        $this
            ->withoutExceptionHandling()
            ->withResourceType('applications')
            ->doRead($application->getKey());
    }

    /** @test */
    public function it_returns_the_paginated_list_of_applications()
    {
        /* @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
        $applications = FactoryHelpers::factory('applications', 2)->create();

        $this
            ->withResourceType('applications')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($applications)
            ->assertJsonSchema('schemas/application.index.json');
    }

    /** @test */
    public function it_should_delete_an_application_without_commitment_relation()
    {
        /* @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('applications')
            ->doDelete($application->getKey())
            ->assertNoContent();
    }

    /** @test */
    public function it_should_return_forbidden_access_when_deleting_an_application_with_commitment_relation()
    {
        /* @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
        $application = FactoryHelpers::factory('applications')->create([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);
        /* @var \App\Models\Application\Commitment $commitment */
        $application->commitments()->save(
            factory(Commitment::class)->make([
                'committer_user_id' => $application->owner_user_id,
                'application_id' => $application->id,
            ])
        );
        $this
            ->withResourceType('applications')
            ->doDelete($application->getKey())
            ->assertForbidden();
    }

    public function applicationTargetProvider(): iterable
    {
        yield 'Lender' => ['Lender'];
        yield 'Assister' => ['Assister'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function applicationStatusProvider(): iterable
    {
        yield 'Draft' => ['Draft'];
        yield 'Review' => ['Review'];
        yield 'Submitted' => ['Submitted'];
        yield 'Approved' => ['Approved'];
        yield 'Committed' => ['Committed'];
        yield 'Closed - Lost' => ['Closed - Lost'];
        yield 'Closed - Won' => ['Closed - Won'];
        yield 'Null' => [null];
    }

    public function applicationStageProvider(): iterable
    {
        yield 'Active' => ['Active'];
        yield 'Submitting to Target' => ['Submitting to Target'];
        yield 'Submission to Target Failed' => ['Submission to Target Failed'];
        yield 'Open' => ['Open'];
        yield 'Owner Assigned' => ['Owner Assigned'];
        yield 'Application Review' => ['Application Review'];
        yield 'Application Forms Sent' => ['Application Forms Sent'];
        yield 'Waiting on Docs' => ['Waiting on Docs'];
        yield 'App Docs Received - Not Checked' => ['App Docs Received - Not Checked'];
        yield 'Ready for Submission' => ['Ready for Submission'];
        yield 'Submitted to Lender' => ['Submitted to Lender'];
        yield 'Deferred by Lender' => ['Deferred by Lender'];
        yield 'Referred by Lender' => ['Referred by Lender'];
        yield 'Approved with Conditions' => ['Approved with Conditions'];
        yield 'Tax Invoice Requested' => ['Tax Invoice Requested'];
        yield 'Insurance Offering Sent' => ['Insurance Offering Sent'];
        yield 'Final Modifications - RFS' => ['Final Modifications - RFS'];
        yield 'Final Modifications - WOAA' => ['Final Modifications - WOAA'];
        yield 'Final Modifications - Approved' => ['Final Modifications - Approved'];
        yield 'Loan Docs Requested' => ['Loan Docs Requested'];
        yield 'Documents Sent to Client' => ['Documents Sent to Client'];
        yield 'Part Docs Received' => ['Part Docs Received'];
        yield 'Docs Received - Not Checked' => ['Docs Received - Not Checked'];
        yield 'Sent for Settlement' => ['Sent for Settlement'];
        yield 'Suspended Settlement' => ['Suspended Settlement'];
        yield 'Won' => ['Won'];
        yield 'Lost' => ['Lost'];
        yield 'Referred Out' => ['Referred Out'];
        yield 'Committed Rework Required' => ['Committed Rework Required'];
        yield 'Null' => [null];
    }
}
