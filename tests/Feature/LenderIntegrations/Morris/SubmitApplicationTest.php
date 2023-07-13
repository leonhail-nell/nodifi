<?php

namespace Tests\Feature\LenderIntegrations\Morris;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Enums\LenderSlug;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mockery\MockInterface;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Morris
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
            'morris-submission-email' => 'test+submission@morris.nodifi.test',
        ]]);

        Storage::fake();
        Mail::fake();
    }

    /** @test */
    public function should_be_able_to_send_email_with_correct_contents_when_submitting_morris_lender(): void
    {
        Carbon::setTestNow('2022-12-02 10:00:00');

        /** @var \App\User */
        $user = $this->resolveActor('user');

        /** @var \App\Models\Application\Application */
        $application = Application::factory()
            ->targetAssister()
            ->withFlowStatuses()
            ->commercialEntity()
            ->withCreditOfficer()
            ->create();

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
        ]);

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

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

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            $mail->build();

            $attachments = collect($mail->diskAttachments);

            return $mail->data->body['calculationAppName'] == "Vianca's Corporation"
                && $mail->data->body['brokerName'] == 'Test Broker Name'
                && $mail->data->body['brokerEmail'] == 'test+broker@morris.nodifi.test'
                && $mail->data->body['brokerPhone'] == '0498765432'
                && $mail->data->template == 'emails/templates/morris'
                && $mail->data->subject == "Submission - Vianca's Corporation"
                && $mail->hasCc('testing.user@nodifi.com.au')
                && $mail->hasTo('test+submission@morris.nodifi.test')
                && $attachments->count() === 9
                // Ensure that the generated PDF document was included, along with the original 8 files
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['path'], "/morris_application_vianca's_corporation_20221202.pdf");
                })
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['path'], '/application-pdf.pdf');
                });
        });
    }

    /** @test */
    public function should_have_correct_lender_submission_external_reference_after_successful_submission_morris_lender(): void
    {
        Carbon::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->withCreditOfficer()->create();

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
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
            ->assertJsonPath('data.external-reference', "morris_application_vianca's_corporation_20221202.pdf");
    }

    /** @test */
    public function should_be_able_to_have_external_data_after_successful_submission_morris_lender(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->withCreditOfficer()->create();

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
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
    public function should_be_able_to_delete_uploaded_files_to_box_when_submitting_morris_lender(): void
    {
        Carbon::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->withCreditOfficer()->create();

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
        ]);

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('smorris_ample.json'), 'morris_sample.json');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('smorris_ample.docx'), 'morris_sample.docx');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this->partialMock(Box::class, function (MockInterface $mock) {
            $mock->shouldReceive('uploadFromStorage')->andReturn(new File(['id' => '1', 'name' => 'file.jpg']));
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

        Storage::assertMissing("{$application->file_path}/morris_sample.txt");
        Storage::assertMissing("{$application->file_path}/morris_sample.json");
        Storage::assertMissing("{$application->file_path}/morris_sample.docx");
        Storage::assertMissing("{$application->file_path}/morris_sample.pdf");
        Storage::assertMissing("{$application->file_path}/morris_sample.png");
        Storage::assertMissing("{$application->file_path}/morris_sample.jpeg");
        Storage::assertMissing("{$application->file_path}/morris_sample.jpg");
        Storage::assertMissing("{$application->file_path}/morris_application_vianca's_application_20221202.pdf");
        Storage::assertMissing("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    /** @test */
    public function should_not_delete_uploaded_files_when_uploading_is_incomplete_when_submitting_morris_lender(): void
    {
        Carbon::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->withCreditOfficer()->create();

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
        ]);

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this->partialMock(Box::class, function (MockInterface $mock) {
            $mock->shouldReceive('uploadfFromStorage')->with(['name' => 'morris_sample.txt'])->andReturn(new File(['id' => '1', 'name' => 'morriss_sample.txt']));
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

        Storage::assertExists("{$application->file_path}/morris_sample.txt");
        Storage::assertExists("{$application->file_path}/morris_sample.json");
        Storage::assertExists("{$application->file_path}/morris_sample.docx");
        Storage::assertExists("{$application->file_path}/morris_sample.pdf");
        Storage::assertExists("{$application->file_path}/morris_sample.png");
        Storage::assertExists("{$application->file_path}/morris_sample.jpeg");
        Storage::assertExists("{$application->file_path}/morris_sample.jpg");
        Storage::assertExists("{$application->file_path}/morris_application_vianca's_corporation_20221202.pdf");
        Storage::assertExists("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    /**
     * @test
     *
     * @dataProvider applicationDataProvider
     */
    public function should_be_able_to_submit_morris_lender_with_application_target(Closure $prepareApplication, bool $requiresConnector): void
    {
        Carbon::setTestNow('2022-12-02 10:00:00');

        /** @var \App\User */
        $user = $this->resolveActor('user');

        /** @var \App\Models\Application\Application */
        $application = $prepareApplication();

        $this->partialMock(Box::class, function (MockInterface $mock) {
            $mock->shouldReceive('uploadFromStorage')->andReturn(new File(['id' => '1', 'name' => 'file.jpg']));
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

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($requiresConnector) {
            $mail->build();

            $attachments = collect($mail->diskAttachments);

            return $mail->data->body['calculationAppName'] == "Vianca's Corporation"
                && $mail->data->body['brokerName'] == ($requiresConnector ? 'morris factory broker name' : 'Test Broker Name')
                && $mail->data->body['brokerEmail'] == ($requiresConnector ? 'morris factory broker email' : 'test+broker@morris.nodifi.test')
                && $mail->data->body['brokerPhone'] == ($requiresConnector ? 'morris factory broker phone' : '0498765432')
                && $mail->data->template == 'emails/templates/morris'
                && $mail->data->subject == "Submission - Vianca's Corporation"
                && $mail->hasCc('testing.user@nodifi.com.au')
                && $mail->hasTo('test+submission@morris.nodifi.test')
                && $attachments->count() === 2
                // Ensure that the generated PDF document was attached
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['path'], "/morris_application_vianca's_corporation_20221202.pdf");
                })
                && $attachments->contains(function ($value) {
                    return Str::endsWith($value['path'], '/application-pdf.pdf');
                });
        });

        Storage::assertMissing("{$application->file_path}/morris_application_vianca's_corporation_20221202.pdf");
        Storage::assertMissing("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    /** @test */
    public function should_not_request_from_box_when_box_folder_is_blank_upon_submitting_morris_lender(): void
    {
        Carbon::setTestNow('2022-12-02 10:00:00');

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->withCreditOfficer()->create();

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
        ]);

        $application->box()->update(['folder' => null]);

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this->partialMock(Box::class, function (MockInterface $mock) {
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

        Storage::assertExists("{$application->file_path}/morris_sample.txt");
        Storage::assertExists("{$application->file_path}/morris_sample.json");
        Storage::assertExists("{$application->file_path}/morris_sample.docx");
        Storage::assertExists("{$application->file_path}/morris_sample.pdf");
        Storage::assertExists("{$application->file_path}/morris_sample.png");
        Storage::assertExists("{$application->file_path}/morris_sample.jpeg");
        Storage::assertExists("{$application->file_path}/morris_sample.jpg");
        Storage::assertExists("{$application->file_path}/morris_application_vianca's_corporation_20221202.pdf");
        Storage::assertExists("application-pdf/{$application->guid}/application-pdf.pdf");
    }

    public function applicationDataProvider(): iterable
    {
        yield 'Lender' => [
            function () {
                $user = $this->resolveActor('user');

                /** @var \App\Models\Application\Connector */
                $connector = Connector::factory()->active()->morris()->create();
                $connector->owner()->associate($user)->save();

                $application = Application::factory()->targetLender()->withFlowStatuses()->commercialEntity()->create([
                    'owner_user_id' => $user,
                ]);

                $application->loan()->update([
                    'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
                ]);

                return $application;
            },
            true,
        ];
        yield 'Assister' => [
            function () {
                $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->withCreditOfficer()->create();

                $application->loan()->update([
                    'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
                ]);

                return $application;
            },
            false,
        ];
        yield 'null' => [
            function () {
                $user = $this->resolveActor('user');

                /** @var \App\Models\Application\Connector */
                $connector = Connector::factory()->active()->morris()->create();
                $connector->owner()->associate($user)->save();

                $application = Application::factory()->withFlowStatuses()->commercialEntity()->create([
                    'owner_user_id' => $user,
                ]);

                $application->loan()->update([
                    'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
                ]);

                return $application;
            },
            true,
        ];
    }
}
