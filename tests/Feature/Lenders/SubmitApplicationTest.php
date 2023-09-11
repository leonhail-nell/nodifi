<?php

namespace Tests\Feature\Lenders;

use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Database\Seeders\Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Database\Seeders\Scenarios\SubmissionScenarioSeeder;
use Database\Seeders\Tests\SubmittableCommercialApplicationsTestSeeder;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Http\UploadedFile;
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
 * @group Lenders-FinanceOne
 * @group Lenders-Macquarie
 * @group Lenders-Money3
 * @group Lenders-MoneyPlace
 * @group Lenders-Pepper
 * @group Lenders-Plenti
 * @group Lenders-SocietyOne
 * @group Lenders-Wisr
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class SubmitApplicationTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);
        $this->seed(SubmittableCommercialApplicationsTestSeeder::class);

        Storage::fake();
    }

    /**
     * @test
     *
     * @param  (callable(): \App\Nodifi\Enum\Values\ApplicationTarget)  $target
     *
     * @dataProvider consumerLenderProvider
     */
    public function it_submits_a_consumer_application(
        string $applicationGuid,
        string $connectorTypeSlug,
        callable $target,
        string $credentialOwner,
        ?string $fileName = null
    ): void {
        $application = Application::firstWhere('guid', $applicationGuid);

        // When submitting to lender, we need to use the application owner's credentials.
        // If submitting to assister, we need to use the credit officer's credentials.
        // Removing the alternate ensures the correct owner details are being used.
        $application->forceFill([
            'target' => $target(),
            'owner_user_id' => $credentialOwner === 'owner' ? $application->owner_user_id : null,
            'credit_officer_user_id' => $credentialOwner === 'credit_officer' ? $application->owner_user_id : null,
        ])->save();
        $application->lenderSubmissions()->delete();

        if ($fileName) {
            Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create("$fileName.pdf", $fileName), "$fileName.pdf");
        }

        rescue(function () use ($application) {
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
        },
            fn () => $this->markTestSkipped("{$application->lenderSubmissions->last()->lender->name} is likely not responding at this time."),
            report: false
        );

        /** @var \App\Models\Application\LenderSubmission */
        $submission = $application->lenderSubmissions()->latest()->first();

        // The submission is recorded in the DB.
        tap($application->fresh(), function (Application $application) use ($target, $connectorTypeSlug, $submission) {
            $isLenderSubmission = $target()->equals(ApplicationTarget::lender());

            // Application status is only updated for lender-direct submissions
            if ($isLenderSubmission) {
                EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
                EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);
            }

            EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

            $this->assertNotNull($application->submitted_to_lender_date);

            // When application target is is assister, we need to look at the credit officer's credentials
            $owner = $isLenderSubmission ? 'owner' : 'creditOfficer';

            // Ensure that we have recorded the correct connector against the lender submission
            $this->assertSame(
                $application->{$owner}->ownedConnectors->first(
                    fn (Connector $connector) => $connector->type->slug === $connectorTypeSlug
                )->id,
                $submission->connector_id
            );
        });

        $this->assertNotEmpty(Storage::files("traces/{$submission->external_identifier}/"));
    }

    /**
     * @test
     *
     * @dataProvider invalidConsumerLenderProvider
     */
    public function it_fails_with_invalid_request(string $applicationGuid, string $validationError): void
    {
        $application = Application::firstWhere('guid', $applicationGuid);
        $application->lenderSubmissions()->delete();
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
     * @dataProvider consumerLenderProvider
     */
    public function it_fails_when_sent_with_invalid_request(string $applicationGuid): void
    {
        $application = Application::firstWhere('guid', $applicationGuid);
        $application->lenderSubmissions()->delete();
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

    /**
     * @test
     *
     * @dataProvider commercialLenderProvider
     */
    public function it_submits_a_commercial_application(
        string $applicationGuid,
        ?string $fileName = null
    ): void {
        if (is_subclass_of($applicationGuid, SubmissionScenarioSeeder::class)) {
            if (blank(config('services.westpac.url'))) {
                $this->markTestSkipped('Westpac is not configured to submit applications in this environment.');
            }

            $application = $this->seedScenario($applicationGuid);
        } else {
            $application = Application::firstWhere('guid', $applicationGuid);
        }

        if ($fileName) {
            Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create("$fileName.pdf", $fileName), "$fileName.pdf");
        }

        rescue(function () use ($application) {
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
        },
            fn () => $this->markTestSkipped("{$application->lenderSubmissions->last()->lender->name} is likely not responding at this time."),
            report: false
        );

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

    public function consumerLenderProvider(): iterable
    {
        yield 'Wisr Secured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_WISR,
            ConnectorType::WISR,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Wisr Secured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_WISR,
            ConnectorType::WISR,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];

        yield 'Wisr Unsecured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR,
            ConnectorType::WISR,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Wisr Unsecured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR,
            ConnectorType::WISR,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];

        yield 'Pepper Consumer Secured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER,
            ConnectorType::PEPPER,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Pepper Consumer Secured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER,
            ConnectorType::PEPPER,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];

        yield 'Plenti Secured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI,
            ConnectorType::PLENTI_SECURED,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Plenti Secured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI,
            ConnectorType::PLENTI_SECURED,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];

        yield 'Macquarie Consumer - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_MACQUARIE,
            ConnectorType::MACQUARIE,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Macquarie Consumer - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_MACQUARIE,
            ConnectorType::MACQUARIE,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];

        yield 'Finance One Secured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE,
            ConnectorType::FINANCE_ONE,
            fn () => ApplicationTarget::lender(),
            'owner',
            'finance-one_privacy_consent',
        ];

        yield 'Finance One Secured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE,
            ConnectorType::FINANCE_ONE,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
            'finance-one_privacy_consent',
        ];

        yield 'Plenti Unsecured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI,
            ConnectorType::PLENTI_UNSECURED,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Plenti Unsecured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI,
            ConnectorType::PLENTI_UNSECURED,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];

        yield 'Money Place Unsecured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_MONEY_PLACE,
            ConnectorType::MONEY_PLACE,
            fn () => ApplicationTarget::lender(),
            'owner',
        ];

        yield 'Money Place Unsecured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_MONEY_PLACE,
            ConnectorType::MONEY_PLACE,
            fn () => ApplicationTarget::assister(),
            'credit_officer',
        ];
    }

    public function invalidConsumerLenderProvider(): iterable
    {
        yield 'Society One Unsecured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE,
            'firstName',
        ];

        yield 'Wisr Secured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_WISR,
            'firstName',
        ];

        yield 'Wisr Unsecured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_WISR,
            'firstName',
        ];

        yield 'Plenti Unsecured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI,
            'firstName',
        ];

        yield 'Plenti Secured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI,
            'firstName',
        ];
    }

    public function commercialLenderProvider(): iterable
    {
        yield 'Capital Secured' => [
            IndividualTrusteeWithYellowGoods::class,
        ];

        yield 'Westpac Secured' => [
            IndividualPartnershipWithPrivateToolsOfTradeSale::class,
        ];

        yield 'Pepper Commercial Secured' => [
            SubmittableCommercialApplicationsTestSeeder::APPLICATION_SECURED_PEPPER,
        ];

        yield 'Finance One Commercial Secured' => [
            SubmittableCommercialApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE,
            'finance-one_privacy_consent',
        ];

        yield 'Macquarie Commercial Secured' => [
            SubmittableCommercialApplicationsTestSeeder::APPLICATION_SECURED_MACQUARIE,
        ];
    }
}
