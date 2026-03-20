<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\SmsMessage;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\SMS\Controllers\Individual\SendIndividualSmsMessageController;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\User;
use App\Values\AustralianPhoneNumber;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->brokerGroup = Group::factory()->newcrm()->create();

    $this->broker = $this->resolveActor('user');
    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);

    $this->individual = Individual::factory()->create([
        'phone' => AustralianPhoneNumber::make('0431111111'),
        'owning_broker_group_id' => $this->brokerGroup->id,
        'is_sole_trader' => false,
    ]);

    actingAs($this->broker);
});

describe(SendIndividualSmsMessageController::class, function () {
    it('authenticates the endpoint', function () {
        auth()->forgetGuards();

        postJson(route('api.v2.individuals.sms.send', $this->individual))
            ->assertUnauthorized();
    });

    it('sends an sms to the individual using their id as recipientId', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'recipientId' => $this->individual->id,
                'message' => 'Hello from the CRM!',
                'mobileNumber' => '0431111111',
            ],
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->message->toBe('Hello from the CRM!')
                    ->status->toBe(SmsStatus::Sending->value);
            });

        expect(SmsMessage::first())
            ->individual_id->toBe($this->individual->id)
            ->application_id->toBeNull()
            ->mobile_number->toBe('0431111111');

        Saloon::assertSentCount(1);
    });

    it('sends an sms to an introducer using their mobileNumber directly', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $introducerGroup = Group::factory()->introducer()->create(['active' => true]);

        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create(['introducer_group_id' => $introducerGroup->id]);

        $introducerUser = User::factory()->active()->create([
            'default_group_id' => $introducerGroup->id,
        ]);

        $this->individual->introducerUsers()->attach($introducerUser);
        $introducerUser->groups()->attach($introducerGroup);

        $introducerUser->userSetting()->update([
            'introducer' => true,
            'introducer_phone' => '0499999999',
        ]);

        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'recipientId' => $introducerUser->id,
                'message' => 'Hello introducer!',
                'mobileNumber' => '0499999999',
            ],
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->message->toBe('Hello introducer!')
                    ->status->toBe(SmsStatus::Sending->value);
            });

        expect(SmsMessage::first())
            ->individual_id->toBe($this->individual->id)
            ->mobile_number->toBe('0499999999');

        Saloon::assertSentCount(1);
    });

    it('validates message is required', function () {
        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'recipientId' => $this->individual->id,
            ],
        )
            ->assertUnprocessable()
            ->assertValidationFields('message');
    });

    it('validates message max length', function () {
        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'recipientId' => $this->individual->id,
                'message' => str_repeat('a', 701),
            ],
        )
            ->assertUnprocessable()
            ->assertValidationFields('message');
    });

    it('validates that either recipientId or mobileNumber is required', function () {
        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'message' => 'Hello!',
            ],
        )
            ->assertUnprocessable()
            ->assertValidationFields('recipientId', 'mobileNumber');
    });

    it('rejects an individual without a phone number when using their id as recipientId', function () {
        $this->individual->update(['phone' => null]);

        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'recipientId' => $this->individual->id,
                'message' => 'Hello!',
            ],
        )
            ->assertServerError();
    });
});
