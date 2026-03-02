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
use App\Nodifi\Services\LenderSubmitService;
use Illuminate\Http\Request;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

abstract class ActualSubmission extends TenantedTestCase
{
    public function it_submits_the_application(
        Application $application,
    ): void {
        $admin = $this->resolveActor('admin');
        Passport::actingAs($admin);

        $application->lenderSubmissions()->delete();

        $request = Request::create('/');
        $request->setUserResolver(fn () => $admin);

        LenderSubmitService::$routeName = 'lender-submit';
        LenderSubmitService::$request = $request;

        $service = new LenderSubmitService([
            'data' => [
                'application' => $application->guid,
            ],
        ], false);

        $service->run();

        $response = (string) ($service->responseData['message'] ?? '');

        $this->assertSame(200, $service->responseStatus);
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
