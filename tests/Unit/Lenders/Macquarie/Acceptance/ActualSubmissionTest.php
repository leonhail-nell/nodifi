<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Acceptance;

use App\Lenders\Integrations\Macquarie\Requests\AuthenticateRequest;
use App\Lenders\Integrations\Macquarie\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Macquarie\Requests\SubmitQuoteRequest;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

abstract class ActualSubmissionTest extends TenantedTestCase
{
    public function it_submits_the_application(
        Application $application,
    ): void {
        $application->lenderSubmissions()->delete();

        $response = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->tap(fn ($r) => ray($r->json()))
            ->assertOk()
            ->json('message');

        // The run-service route doesn't do failure http codes so
        // we have to check the message instead :(
        $this->assertNotEquals('Lender Submission Failed', $response);

        // The submission is recorded in the DB.
        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);
            $this->assertNotNull($application->submitted_to_lender_date);

            tap($application->lenderSubmissions->last(), function (LenderSubmission $lenderSubmission) {
                $this->assertNotNull($lenderSubmission->external_reference);

                EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $lenderSubmission->status);
            });
        });
    }

    protected function setupFake(string $method): void
    {
        Saloon::fake([
            AuthenticateRequest::class => MockResponse::fixture(sprintf('macquarie-%s-auth', $method)),
            SubmitQuoteRequest::class => MockResponse::fixture(sprintf('macquarie-%s-quote', $method)),
            SubmitApplicationRequest::class => MockResponse::fixture(sprintf('macquarie-%s-submit', $method)),
        ]);
    }
}
