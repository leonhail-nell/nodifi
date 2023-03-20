<?php

namespace Tests\Feature\Lenders;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Database\Seeders\Tests\SubmittableApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

/**
 * These tests will hit lender sandbox environments.
 *
 * @group Slow
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class SubmitApplicationTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubmittableApplicationsTestSeeder::class);

        Storage::fake();
    }

    /**
     * @test
     *
     * @dataProvider lenderProvider
     */
    public function it_submits_an_application(string $applicationGuid)
    {
        Carbon::setTestNow('2022-12-16 00:00:00');

        $application = Application::firstWhere('guid', $applicationGuid);

        $response = $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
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
            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);
            $this->assertEquals('2022-12-16 00:00:00', $application->submitted_to_lender_date);
        });
    }

    /**
     * @test
     *
     * @dataProvider invalidLenderProvider
     */
    public function it_fails_with_invalid_request(string $applicationGuid, string $validationError)
    {
        $application = Application::firstWhere('guid', $applicationGuid);
        $application->getPrimaryPerson()->update([
            'first_name' => '',
        ]);

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    $validationError,
                ],
            ]);

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
            $this->assertNotEquals(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);
            $this->assertNull($application->submitted_to_lender_date);
        });
    }

    /**
     * @test
     *
     * @dataProvider lenderProvider
     */
    public function it_fails_when_sent_with_invalid_request(string $applicationGuid)
    {
        $application = Application::firstWhere('guid', $applicationGuid);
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

    public function lenderProvider(): iterable
    {
        yield 'Wisr Secured' => [
            '804808be-ced7-4fdb-b7f8-c8ceb6466e55',
        ];

        yield 'Wisr Unsecured' => [
            'eda3cd0f-bfed-4ee0-94bb-2e0d848342c6',
        ];

        yield 'Plenti Personal' => [
            '8a96dbf7-0b21-41c3-a51f-233d6c6f4802',
        ];

        yield 'Plenti Asset' => [
            '62553a2f-a5e7-4fa2-81e5-1c9372e6bbf4',
        ];

        // Temporarily disable the Soc One as per Sam until we sort this out
        // yield 'Society One' => [
        //     '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2',
        // ];

        // This lender API cannot be tested as it requires
        // IP whitelisting.
        // yield 'Now Finance' => [
        //     '4c31dfd9-4347-479a-9faa-d367fc731765',
        // ];
    }

    public function invalidLenderProvider(): iterable
    {
        yield 'Wisr Secured' => [
            '804808be-ced7-4fdb-b7f8-c8ceb6466e55',
            'firstName',
        ];

        yield 'Wisr Unsecured' => [
            'eda3cd0f-bfed-4ee0-94bb-2e0d848342c6',
            'firstName',
        ];

        yield 'Plenti Personal' => [
            '8a96dbf7-0b21-41c3-a51f-233d6c6f4802',
            'firstName',
        ];

        yield 'Plenti Asset' => [
            '62553a2f-a5e7-4fa2-81e5-1c9372e6bbf4',
            'firstName',
        ];

        yield 'Society One' => [
            '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2',
            'firstName',
        ];
    }
}
