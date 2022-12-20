<?php

namespace Tests\Feature\LenderIntegrations\Morris;

use App\Http\Controllers\BoxController;
use App\Models\Application\Connector;
use App\Models\Mail\SendMail;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mockery\MockInterface;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 */
class SubmitApplicationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set(['services.morris' => [
            'broker-name' => 'Test Broker Name',
            'broker-email' => 'test+broker@morris.nodifi.test',
            'broker-phone' => '0498765432',
            'morris-submission-email' => 'test+submission@morris.no[difi.test',
        ]]);

        Storage::fake();
        Mail::fake();
    }

    /** @test */
    public function should_be_able_to_send_email_with_correct_contents_when_submitting_morris_lender()
    {
        Date::setTestNow('2022-12-02 10:00:00');

        /** @var \App\User */
        $user = $this->resolveActor('user');

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
        ]);

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($user)
            )
            ->assertOk();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
            $mail->build();

            $attachments = collect($mail->attachments);

            return $mail->data->body['calculationAppName'] == 'Jane Smith'
                && $mail->data->body['brokerName'] == 'Test Broker Name'
                && $mail->data->body['brokerEmail'] == 'test+broker@morris.nodifi.test'
                && $mail->data->body['brokerPhone'] == '0498765432'
                && $mail->data->template == 'emails/templates/morris'
                && $mail->data->subject == 'Submission - Jane Smith'
                && $mail->hasCc('testing.user@nodifi.com.au')
                && $mail->hasTo('test+submission@morris.no[difi.test')
                && $attachments->count() === 9
                // Ensure that the generated PDF document was included, along with the original 8 files
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['file'], '/morris_application_jane_smith_20221202100000.pdf');
                })
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['file'], '/application-pdf.pdf');
                });
        });
    }

    /** @test */
    public function should_have_correct_lender_submission_external_reference_after_successful_submission_morris_lender()
    {
        Date::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
        ]);

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk()
            ->assertJsonPath('data.external-reference', 'morris_application_jane_smith_20221202100000.pdf');
    }

    /** @test */
    public function should_be_able_to_have_external_data_after_successful_submission_morris_lender()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
        ]);

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();

        $this->assertTrue($application->lenderSubmissions()->active()->whereNotNull('external_data')->exists());
    }

    /** @test */
    public function should_be_able_to_delete_uploaded_files_to_box_when_submitting_morris_lender()
    {
        Date::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
        ]);

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('smorris_ample.json'), 'morris_sample.json');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('smorris_ample.docx'), 'morris_sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this->partialMock(BoxController::class, function (MockInterface $mock) {
            $mock->shouldReceive('getFilesInFolder')
                ->andReturn([
                    'entries' => [
                        [
                            'name' => 'morris_sample.txt',
                        ],
                        [
                            'name' => 'morris_sample.json',
                        ],
                        [
                            'name' => 'morris_sample.docx',
                        ],
                        [
                            'name' => 'morris_sample.pdf',
                        ],
                        [
                            'name' => 'morris_sample.png',
                        ],
                        [
                            'name' => 'morris_sample.jpeg',
                        ],
                        [
                            'name' => 'morris_sample.jpg',
                        ],
                        [
                            'name' => 'morris_application_jane_smith_20221202100000.pdf',
                        ],
                        [
                            'name' => 'application-pdf.pdf',
                        ],
                    ],
                ]);
        });

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();

        Storage::assertMissing("files/{$application->guid}/morris_sample.txt");
        Storage::assertMissing("files/{$application->guid}/morris_sample.json");
        Storage::assertMissing("files/{$application->guid}/morris_sample.docx");
        Storage::assertMissing("files/{$application->guid}/morris_sample.pdf");
        Storage::assertMissing("files/{$application->guid}/morris_sample.png");
        Storage::assertMissing("files/{$application->guid}/morris_sample.jpeg");
        Storage::assertMissing("files/{$application->guid}/morris_sample.jpg");
        Storage::assertMissing("files/{$application->guid}/morris_application_jane_smith_20221202100000.pdf");
        Storage::assertMissing("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    /** @test */
    public function should_not_delete_uploaded_files_when_uploading_is_incomplete_when_submitting_morris_lender()
    {
        Date::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
        ]);

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this->partialMock(BoxController::class, function (MockInterface $mock) {
            $mock->shouldReceive('getFilesInFolder')
                ->andReturn([
                    'entries' => [
                        [
                            'name' => 'morris_sample.txt',
                        ],
                    ],
                ]);
        });

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();

        Storage::assertExists("files/{$application->guid}/morris_sample.txt");
        Storage::assertExists("files/{$application->guid}/morris_sample.json");
        Storage::assertExists("files/{$application->guid}/morris_sample.docx");
        Storage::assertExists("files/{$application->guid}/morris_sample.pdf");
        Storage::assertExists("files/{$application->guid}/morris_sample.png");
        Storage::assertExists("files/{$application->guid}/morris_sample.jpeg");
        Storage::assertExists("files/{$application->guid}/morris_sample.jpg");
        Storage::assertExists("files/{$application->guid}/morris_application_jane_smith_20221202100000.pdf");
        Storage::assertExists("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    /**
     * @test
     * @dataProvider applicationDataProvider
     */
    public function should_be_able_to_submit_morris_lender_with_application_target(Closure $prepareApplication, bool $requiresConnector)
    {
        Date::setTestNow('2022-12-02 10:00:00');

        /** @var \App\User */
        $user = $this->resolveActor('user');

        /** @var \App\Models\Application\Application */
        $application = $prepareApplication();

        $this->partialMock(BoxController::class, function (MockInterface $mock) use ($application) {
            $mock->shouldReceive('getFilesInFolder')
                ->andReturn([
                    'entries' => [
                        [
                            'name' => 'morris_application_jane_smith_20221202100000.pdf',
                        ],
                        [
                            'name' => 'application-pdf.pdf',
                        ],
                    ],
                ]);
        });

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($user->fresh())
            )
            ->assertOk();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($requiresConnector, $application) {
            $mail->build();

            $attachments = collect($mail->attachments);

            return $mail->data->body['calculationAppName'] == 'Jane Smith'
                && $mail->data->body['brokerName'] == ($requiresConnector ? 'morris factory broker name' : 'Test Broker Name')
                && $mail->data->body['brokerEmail'] == ($requiresConnector ? 'morris factory broker email' : 'test+broker@morris.nodifi.test')
                && $mail->data->body['brokerPhone'] == ($requiresConnector ? 'morris factory broker phone' : '0498765432')
                && $mail->data->template == 'emails/templates/morris'
                && $mail->data->subject == 'Submission - Jane Smith'
                && $mail->hasCc('testing.user@nodifi.com.au')
                && $mail->hasTo('test+submission@morris.no[difi.test')
                && $attachments->count() === 2
                // Ensure that the generated PDF document was attached
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['file'], '/morris_application_jane_smith_20221202100000.pdf');
                })
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['file'], '/application-pdf.pdf');
                });
        });

        Storage::assertMissing("files/{$application->guid}/morris_application_jane_smith_20221202100000.pdf");
        Storage::assertMissing("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    /** @test */
    public function should_not_request_from_box_when_box_folder_is_blank_upon_submitting_morris_lender()
    {
        Date::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
        ]);

        $application->box()->update(['folder' => null]);

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this->partialMock(BoxController::class, function (MockInterface $mock) {
            $mock->shouldNotReceive('upload');
            $mock->shouldNotReceive('getFolderItems');
        });

        $this
            ->postJson(
                route('run-service', 'lender-submit'),
                [
                    'data' => [
                        'application' => $application->guid,
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();

        Storage::assertExists("files/{$application->guid}/morris_sample.txt");
        Storage::assertExists("files/{$application->guid}/morris_sample.json");
        Storage::assertExists("files/{$application->guid}/morris_sample.docx");
        Storage::assertExists("files/{$application->guid}/morris_sample.pdf");
        Storage::assertExists("files/{$application->guid}/morris_sample.png");
        Storage::assertExists("files/{$application->guid}/morris_sample.jpeg");
        Storage::assertExists("files/{$application->guid}/morris_sample.jpg");
        Storage::assertExists("files/{$application->guid}/morris_application_jane_smith_20221202100000.pdf");
        Storage::assertExists("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    public function applicationDataProvider(): iterable
    {
        yield 'Lender' => [
            function () {
                $user = $this->resolveActor('user');

                /** @var \App\Models\Application\Connector */
                $connector = factory(Connector::class)->states('active', 'morris')->create();
                $connector->owner()->associate($user)->save();

                $application = FactoryHelpers::factory('applications')->states([
                    'target-lender',
                    'with-flowStatuses',
                    'consumer-individual',
                ])->create([
                    'owner_user_id' => $user,
                ]);

                $application->loan()->update([
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
                ]);

                return $application;
            },
            true,
        ];
        yield 'Assister' => [
            function () {
                $application = FactoryHelpers::factory('applications')->states([
                    'target-assister',
                    'with-flowStatuses',
                    'consumer-individual',
                ])->create();

                $application->loan()->update([
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
                ]);

                return $application;
            },
            false,
        ];
        yield 'null' => [
            function () {
                $user = $this->resolveActor('user');

                /** @var \App\Models\Application\Connector */
                $connector = factory(Connector::class)->states('active', 'morris')->create();
                $connector->owner()->associate($user)->save();

                $application = FactoryHelpers::factory('applications')->states([
                    'with-flowStatuses',
                    'consumer-individual',
                ])->create([
                    'owner_user_id' => $user,
                ]);

                $application->loan()->update([
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
                ]);

                return $application;
            },
            true,
        ];
    }
}
