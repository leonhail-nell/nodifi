<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\SMS\Controllers\SendSmsMessageController;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

describe(SendSmsMessageController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.applications.sms.send', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        postJson(
            uri: route('api.v2.applications.sms.send', $this->application->guid),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_sms_status'),
        ]);

        postJson(
            uri: route('api.v2.applications.sms.send', $this->application->guid),
            data: [
                'mobileNumber' => '0431111111',
                'message' => 'Hello, World!',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->message->toBe('Hello, World!')
                    ->status->toBe(SmsStatus::Delivered->value);
            });

        expect(SmsMessage::first())
            ->recipient->toBeNull()
            ->mobile_number->toBe('0431111111');

        Saloon::assertSentCount(2);
    });

    it('requires a recipient if a mobile number is not present', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_sms_status'),
        ]);

        $this->application->people()->save(
            $person = Person::factory()->create()
        );

        postJson(
            uri: route('api.v2.applications.sms.send', $this->application->guid),
            data: [
                'recipientId' => $person->id,
                'message' => 'Hello, World!',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->message->toBe('Hello, World!')
                    ->status->toBe(SmsStatus::Delivered->value);
            });

        expect(SmsMessage::first()->recipient->id)->toBe($person->id);

        Saloon::assertSentCount(2);
    });

    it('rejects invalid data within the request', function () {
        postJson(
            uri: route('api.v2.applications.sms.send', $this->application->guid),
            data: [
                'message' => 'Hello, World!',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('recipientId', 'mobileNumber');
    });

    it('throws a validation error if the person does not have a mobile number', function () {
        $this->application->people()->save(
            $person = Person::factory()->create([
                'mobile_phone' => null,
            ])
        );

        postJson(
            uri: route('api.v2.applications.sms.send', $this->application->guid),
            data: [
                'message' => 'Hello, World!',
                'recipientId' => $person->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('recipientId');
    });

    it('takes priority using the person mobile number if both the recipient id and mobile number are provided', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_sms_status'),
        ]);

        $this->application->people()->save(
            $person = Person::factory()->create()
        );

        postJson(
            uri: route('api.v2.applications.sms.send', $this->application->guid),
            data: [
                'recipientId' => $person->id,
                'mobileNumber' => '0431773277',
                'message' => 'Hello, World!',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->message->toBe('Hello, World!')
                    ->status->toBe(SmsStatus::Delivered->value);
            });

        expect(SmsMessage::first()->recipient->id)->toBe($person->id);

        Saloon::assertSentCount(2);
    });
});
