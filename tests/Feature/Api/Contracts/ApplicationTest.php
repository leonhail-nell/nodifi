<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Commitment;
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

it('returns an individual application', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('applications')
        ->doRead($application->getKey())
        ->assertOk()
        ->assertFetchedOne($application)
        ->assertJsonSchema('schemas/application.show.json');
});

it('sets valid target enum values', function (?string $target): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create([
        'target' => $target,
    ]);

    $this
        ->withResourceType('applications')
        ->doRead($application->getKey())
        ->assertOk()
        ->assertFetchedOne($application)
        ->assertJsonSchema('schemas/application.show.json');
})->with('applicationTargetProvider');

it('identifies invalid target enum value', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = tap(Application::factory()->make()->setRawAttributes([
        'target' => 'Invalid',
    ]), fn (Application $application) => $application->disableLogging()->save());

    $this->expectException(BadMethodCallException::class);

    $this
        ->withoutExceptionHandling()
        ->withResourceType('applications')
        ->doRead($application->getKey());
});

it('sets valid status enum values', function (?string $status): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create([
        'status' => $status,
    ]);

    $this
        ->withResourceType('applications')
        ->doRead($application->getKey())
        ->assertOk()
        ->assertFetchedOne($application)
        ->assertJsonSchema('schemas/application.show.json');
})->with('applicationStatusProvider');

it('identifies invalid status enum value', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = tap(
        Application::factory()->create(),
        fn (Application $application) => $application->setRawAttributes([
            'status' => 'Invalid',
        ])->save()
    );

    $this
        ->withoutExceptionHandling()
        ->withResourceType('applications')
        ->doRead($application->getKey());
})->throws(BadMethodCallException::class);

it('sets valid stage enum values', function (?string $stage): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create([
        'stage' => $stage,
    ]);

    $this
        ->withResourceType('applications')
        ->doRead($application->getKey())
        ->assertOk()
        ->assertFetchedOne($application)
        ->assertJsonSchema('schemas/application.show.json');
})->with('applicationStageProvider');

it('identifies invalid stage enum value', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = tap(
        Application::factory()->create(),
        fn (Application $application) => $application->setRawAttributes([
            'stage' => 'Invalid',
        ])->disableLogging()->save()
    );

    $this->expectException(BadMethodCallException::class);

    $this
        ->withoutExceptionHandling()
        ->withResourceType('applications')
        ->doRead($application->getKey());
});

it('returns the paginated list of applications', function (): void {
    /** @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
    $applications = Application::factory()->create();

    $this
        ->withResourceType('applications')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($applications)
        ->assertJsonSchema('schemas/application.index.json');
});

it('should delete an application without commitment relation', function (): void {
    /** @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
    $application = Application::factory()->create();

    $this
        ->withResourceType('applications')
        ->doDelete($application->getKey())
        ->assertNoContent();
});

it('should return forbidden access when deleting an application with commitment relation', function (): void {
    /** @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
    $application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('admin')->id,
    ]);

    /** @var \App\Models\Application\Commitment $commitment */
    $application->commitments()->save(
        Commitment::factory()->make([
            'committer_user_id' => $application->owner_user_id,
            'application_id' => $application->id,
        ])
    );
    $this
        ->withResourceType('applications')
        ->doDelete($application->getKey())
        ->assertForbidden();
});

dataset('applicationTargetProvider', function () {
    yield 'Lender' => ['Lender'];

    yield 'Assister' => ['Assister'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('applicationStatusProvider', function () {
    yield 'Draft' => ['Draft'];

    yield 'Review' => ['Review'];

    yield 'Submitted' => ['Submitted'];

    yield 'Approved' => ['Approved'];

    yield 'Committed' => ['Committed'];

    yield 'Closed - Lost' => ['Closed - Lost'];

    yield 'Closed - Won' => ['Closed - Won'];

    yield 'Null' => [null];
});

dataset('applicationStageProvider', function () {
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
});
