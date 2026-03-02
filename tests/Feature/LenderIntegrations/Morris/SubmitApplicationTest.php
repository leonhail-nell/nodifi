<?php

namespace Tests\Feature\LenderIntegrations\Morris;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\Requests\TokenRequest;
use App\Enums\LenderSlug;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use App\Nodifi\Services\LenderSubmitService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Lenders', 'Lenders-Morris');

beforeEach(function () {
    $this->travelTo('2022-12-02 10:00:00');

    Config::set(['services.morris' => [
        'morris-submission-email' => 'test+submission@morris.nodifi.test',
    ]]);

    Storage::fake();
    Mail::fake();
});

it('should be able to send email with correct contents when submitting morris lender', function () {
    mockBox();

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Connector */
    $connector = Connector::factory()->active()->morrisAssister()->create();
    $connector->owner()->associate($user)->save();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->targetAssister()
        ->withFlowStatuses()
        ->commercialEntity()
        ->create();

    $application->creditOfficer()->associate($user)->save();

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

    Passport::actingAs($user);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $user);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = $request;

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Mail::assertSent(SendMail::class, function (SendMail $mail) {
        $mail->build();

        $attachments = collect($mail->diskAttachments);

        return $mail->data->body['brokerName'] == 'Morris Assister Submit'
            && $mail->data->body['brokerEmail'] == 'assister_broker+email@morris.nodifi.test'
            && $mail->data->body['brokerPhone'] == '0498765432'
            && $mail->data->template == 'emails/templates/morris'
            && Str::contains($mail->data->subject, 'Submission')
            && $mail->hasCc('testing.user@nodifi.com.au')
            && $mail->hasTo('test+submission@morris.nodifi.test')
            && $attachments->count() === 9
            // Ensure that the generated PDF document was included, along with the original 8 files
            && $attachments->contains(function ($value) {
                return Str::contains($value['path'], '/morris_application');
            })
            && $attachments->contains(function ($value) {
                return Str::endsWith($value['path'], '/application-pdf.pdf');
            });
    });
});

it('should have correct lender submission external reference after successful submission morris lender', function () {
    mockBox();

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Connector */
    $connector = Connector::factory()->active()->morrisAssister()->create();
    $connector->owner()->associate($user)->save();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();

    $application->creditOfficer()->associate($user)->save();

    $application->loan()->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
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
});

it('should be able to have external data after successful submission morris lender', function () {
    mockBox();

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Connector */
    $connector = Connector::factory()->active()->morrisAssister()->create();
    $connector->owner()->associate($user)->save();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();

    $application->creditOfficer()->associate($user)->save();

    $application->loan()->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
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
    $this->assertTrue($application->lenderSubmissions()->active()->whereNotNull('external_data')->exists());
});

it('should be able to delete uploaded files to box when submitting morris lender', function () {
    mockBox();

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Connector */
    $connector = Connector::factory()->active()->morrisAssister()->create();
    $connector->owner()->associate($user)->save();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();

    $application->creditOfficer()->associate($user)->save();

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

    Storage::assertMissing("{$application->file_path}/morris_sample.txt");
    Storage::assertMissing("{$application->file_path}/morris_sample.json");
    Storage::assertMissing("{$application->file_path}/morris_sample.docx");
    Storage::assertMissing("{$application->file_path}/morris_sample.pdf");
    Storage::assertMissing("{$application->file_path}/morris_sample.png");
    Storage::assertMissing("{$application->file_path}/morris_sample.jpeg");
    Storage::assertMissing("{$application->file_path}/morris_sample.jpg");
    Storage::assertMissing("{$application->file_path}/morris_application_*.pdf");
    Storage::assertMissing("application-pdf/{$application->guid}/application-pdf.pdf");
});

it('should not delete uploaded files when uploading is incomplete when submitting morris lender', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::make(['access_token' => 'thesecrettoken']),
        '*' => MockResponse::make([], 400),
    ]);

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Connector */
    $connector = Connector::factory()->active()->morrisAssister()->create();
    $connector->owner()->associate($user)->save();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();

    $application->creditOfficer()->associate($user)->save();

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

    Storage::assertExists("{$application->file_path}/morris_sample.txt");
    Storage::assertExists("{$application->file_path}/morris_sample.json");
    Storage::assertExists("{$application->file_path}/morris_sample.docx");
    Storage::assertExists("{$application->file_path}/morris_sample.pdf");
    Storage::assertExists("{$application->file_path}/morris_sample.png");
    Storage::assertExists("{$application->file_path}/morris_sample.jpeg");
    Storage::assertExists("{$application->file_path}/morris_sample.jpg");
    Storage::assertExists("application-pdf/{$application->guid}/application-pdf.pdf");
});

it('should be able to submit morris lender with application target', function (
    Closure $prepareApplication,
    bool $requiresConnector,
) {
    mockBox();

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Application */
    $application = $prepareApplication();

    $this->partialMock(Box::class, function (MockInterface $mock) {
        $mock->shouldReceive('uploadFromStorage')->andReturn(new File(['id' => '1', 'name' => 'file.jpg']));
    });

    Passport::actingAs($user->fresh());

    $request = Request::create('/');
    $request->setUserResolver(fn () => $user->fresh());

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = $request;

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($requiresConnector) {
        $mail->build();

        $attachments = collect($mail->diskAttachments);

        return $mail->data->body['brokerName'] == ($requiresConnector ? 'Morris Direct Submit' : 'Morris Assister Submit')
            && $mail->data->body['brokerEmail'] == ($requiresConnector ? 'direct_broker+email@morris.nodifi.test' : 'assister_broker+email@morris.nodifi.test')
            && $mail->data->body['brokerPhone'] == ($requiresConnector ? '0412345678' : '0498765432')
            && $mail->data->template == 'emails/templates/morris'
            && Str::contains($mail->data->subject, 'Submission')
            && $mail->hasCc('testing.user@nodifi.com.au')
            && $mail->hasTo('test+submission@morris.nodifi.test')
            && $attachments->count() === 2
            // Ensure that the generated PDF document was attached
            && $attachments->contains(function ($value) {
                return Str::endsWith($value['path'], '/application-pdf.pdf');
            });
    });

    Storage::assertMissing("{$application->file_path}/morris_application_*.pdf");
    Storage::assertMissing("application-pdf/{$application->guid}/application-pdf.pdf");
})->with(function () {
    yield 'Lender' => [
        function () {
            $user = test()->resolveActor('user');

            /** @var \App\Models\Application\Connector */
            $connector = Connector::factory()->active()->morrisDirect()->create();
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
            $user = test()->resolveActor('user');

            /** @var \App\Models\Application\Connector */
            $connector = Connector::factory()->active()->morrisAssister()->create();
            $connector->owner()->associate($user)->save();

            $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();
            $application->creditOfficer()->associate($user)->save();

            $application->loan()->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            ]);

            return $application;
        },
        false,
    ];

    yield 'null' => [
        function () {
            $user = test()->resolveActor('user');

            /** @var \App\Models\Application\Connector */
            $connector = Connector::factory()->active()->morrisDirect()->create();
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
});

it('should not request from box when box folder is blank upon submitting morris lender', function () {
    mockBox();

    $this->travelTo('2022-12-02 10:00:00');

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Connector */
    $connector = Connector::factory()->active()->morrisAssister()->create();
    $connector->owner()->associate($user)->save();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();

    $application->creditOfficer()->associate($user)->save();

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

    Storage::assertExists("{$application->file_path}/morris_sample.txt");
    Storage::assertExists("{$application->file_path}/morris_sample.json");
    Storage::assertExists("{$application->file_path}/morris_sample.docx");
    Storage::assertExists("{$application->file_path}/morris_sample.pdf");
    Storage::assertExists("{$application->file_path}/morris_sample.png");
    Storage::assertExists("{$application->file_path}/morris_sample.jpeg");
    Storage::assertExists("{$application->file_path}/morris_sample.jpg");
    Storage::assertExists("application-pdf/{$application->guid}/application-pdf.pdf");
});

it('should handle no default credentials for Morris', function () {
    mockBox();

    /** @var \App\User */
    $user = $this->resolveActor('user');

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->withFlowStatuses()->commercialEntity()->create();

    $application->creditOfficer()->associate($user)->save();

    $application->loan()->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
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
})->throws(CredentialsException::class);

function mockBox()
{
    Saloon::fake([
        TokenRequest::class => MockResponse::make(['access_token' => 'thesecrettoken']),
        '*' => MockResponse::make([
            'entries' => [
                ['id' => '123', 'name' => 'thefilename'],
            ],
        ], 200),
    ]);
}
