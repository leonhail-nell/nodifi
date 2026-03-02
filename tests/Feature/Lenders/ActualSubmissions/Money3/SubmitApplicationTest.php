<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Money3\Requests\SubmitDocumentRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Services\LenderSubmitService;
use Database\Seeders\Tests\Money3ActualApplicationSubmissionTest;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Lenders-Money3-ActualSubmission');

beforeEach(function () {
    $this->travelTo(Date::now());

    $this->seed(Money3ActualApplicationSubmissionTest::class);

    Storage::fake();
});

it('submits an application', function () {
    Saloon::fake([
        SubmitApplicationRequest::class => MockResponse::fixture('lenders/money3/consumer/submit-application-request'),
        SubmitDocumentRequest::class => MockResponse::fixture('lenders/money3/consumer/submit-document-final'),
    ]);

    $application = Application::latest()->first();

    Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('money-3_sample.txt', 'this is just a test.'), 'money-3_sample.txt');
    Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('money-3_sample.docx', 'this is just a test.'), 'money-3_sample.docx');
    Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('money-3_sample.pdf', 'this is just a test.'), 'money-3_sample.pdf');
    Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('money-3_sample.png'), 'money-3_sample.png');
    Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('money-3_sample.jpeg'), 'money-3_sample.jpeg');
    Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('money-3_sample.jpg'), 'money-3_sample.jpg');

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

    $this->assertNotEquals('Lender Submission Failed', $response);

    // The submission is recorded in the DB.
    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);
        $this->assertNotNull($application->submitted_to_lender_date);
    });
});

it('fails when sent with invalid request', function () {
    $application = Application::latest()->first();
    Saloon::fake([
        '*' => MockResponse::make([], 400),
    ]);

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

    $this->assertEquals('Lender Submission Failed', $response);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
});
