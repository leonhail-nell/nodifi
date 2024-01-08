<?php

namespace Tests\Feature\Lenders\ActualSubmissions\Money3;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Database\Seeders\Tests\Money3ActualApplicationSubmissionTest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Lenders-Money3-ActualSubmission
 */
class SubmitApplicationTest extends TenantedTestCase
{
    use MocksSnowflakes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(Money3ActualApplicationSubmissionTest::class);

        Storage::fake();
    }

    /** @test */
    public function it_submits_an_application()
    {
        $application = Application::latest()->first();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('money-3_sample.txt', 'this is just a test.'), 'money-3_sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('money-3_sample.docx', 'this is just a test.'), 'money-3_sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('money-3_sample.pdf', 'this is just a test.'), 'money-3_sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('money-3_sample.png'), 'money-3_sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('money-3_sample.jpeg'), 'money-3_sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('money-3_sample.jpg'), 'money-3_sample.jpg');

        rescue(function () use ($application) {
            $response = $this
                ->postJson(route('run-service', 'lender-submit'), [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ], $this->authenticateAs($this->resolveActor('admin')))
                ->assertOk()
                ->json('message');

            $this->assertNotEquals('Lender Submission Failed', $response);
        },
            fn () => $this->markTestSkipped('Money3 is likely not responding at this time.'),
            report: false
        );

        // The submission is recorded in the DB.
        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);
            $this->assertNotNull($application->submitted_to_lender_date);
        });
    }

    /** @test */
    public function it_fails_when_sent_with_invalid_request()
    {
        $application = Application::latest()->first();
        Saloon::fake([
            MockResponse::make('', 400),
            MockResponse::make('', 400),
        ]);

        $response = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], array_merge($this->authenticateAs($this->resolveActor('admin')), [
                'X-Request-ID' => 'test-trace-id',
            ]))
            ->assertOk()
            ->json('message');

        $this->assertEquals('Lender Submission Failed', $response);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submissionToTargetFailed(), $application->stage);
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }
}
