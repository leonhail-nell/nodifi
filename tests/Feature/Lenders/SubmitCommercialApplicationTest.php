<?php

use App\Lenders\Integrations\FinanceOne\Requests as FinanceOne;
use App\Lenders\Integrations\Macquarie\Requests as Macquarie;
use App\Lenders\Integrations\Pepper\Requests\Commercial as Pepper;
use App\Lenders\Integrations\Westpac\Requests as Westpac;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Services\LenderSubmitService;
use Database\Seeders\Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Database\Seeders\Scenarios\SubmissionScenarioSeeder;
use Database\Seeders\Tests\Applications\Commercial;
use Database\Seeders\Tests\SubmittableCommercialApplicationsTestSeeder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Slow', 'Lenders', 'Lenders-FinanceOne', 'Lenders-Macquarie', 'Lenders-Money3', 'Lenders-MoneyPlace', 'Lenders-Pepper', 'Lenders-SocietyOne', 'Lenders-Wisr', 'Lender-Integration', 'SubmitApplication', 'SubmitApplicationRequests');

/**
 * These tests *should not* hit lender sandbox environments.
 */
beforeEach(function () {
    $this->seed(Commercial\FinanceOneSeeder::class);
    $this->seed(Commercial\MacquarieSeeder::class);
    $this->seed(Commercial\PepperSeeder::class);

    Storage::fake();
});

it('submits a commercial application', function (
    string $applicationGuid,
    array $fixture,
    ?string $fileName = null,
) {
    Saloon::fake($fixture);

    if (is_subclass_of($applicationGuid, SubmissionScenarioSeeder::class)) {
        if (blank(config('services.westpac.url'))) {
            $this->markTestSkipped('Westpac is not configured to submit applications in this environment.');
        }

        $application = $this->seedScenario($applicationGuid);
    } else {
        $application = Application::firstWhere('guid', $applicationGuid);
    }

    if ($fileName) {
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create("{$fileName}.pdf", $fileName), "{$fileName}.pdf");
    }

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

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

    $this->assertSame(200, $service->responseStatus);
    $response = (string) ($service->responseData['message'] ?? '');

    // Check the message to determine success/failure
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
})->with([
    'Capital Secured' => [
        IndividualTrusteeWithYellowGoods::class,
        [
            Westpac\SubmitApplicationRequest::class => MockResponse::fixture('lenders/commercial/capital/secured-submission'),
        ],
    ],

    'Westpac Secured' => [
        IndividualPartnershipWithPrivateToolsOfTradeSale::class,
        [
            Westpac\SubmitApplicationRequest::class => MockResponse::fixture('lenders/commercial/westpac/secured-submission'),
        ],
    ],

    'Pepper Commercial Secured' => [
        SubmittableCommercialApplicationsTestSeeder::APPLICATION_SECURED_PEPPER,
        [
            Pepper\SubmitApplicationRequest::class => MockResponse::fixture('lenders/commercial/pepper/secured-submission'),
        ],
    ],

    'Macquarie Commercial Secured' => [
        SubmittableCommercialApplicationsTestSeeder::APPLICATION_SECURED_MACQUARIE,
        [
            Macquarie\AuthenticateRequest::class => MockResponse::fixture('lenders/commercial/macquarie/authenticate-request'),
            Macquarie\SubmitQuoteRequest::class => MockResponse::fixture('lenders/commercial/macquarie/quote-request'),
            Macquarie\SubmitApplicationRequest::class => MockResponse::fixture('lenders/commercial/macquarie/secured-submission'),
        ],
    ],

    'Finance One Commercial Secured' => [
        SubmittableCommercialApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE,
        [
            FinanceOne\SubmitDocumentRequest::class => MockResponse::fixture('lenders/commercial/finance-one/submit-document'),
            FinanceOne\Commercial\SubmitApplicationRequest::class => MockResponse::fixture('lenders/commmercial/finance-one/secured-submission'),
        ],
        'finance-one_privacy_consent',
    ],
]);
