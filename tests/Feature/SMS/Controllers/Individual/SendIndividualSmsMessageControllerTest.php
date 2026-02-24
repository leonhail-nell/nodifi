<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\SmsMessage;
use App\Models\Crm\Individual;
use App\SMS\Controllers\Individual\SendIndividualSmsMessageController;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\Values\AustralianPhoneNumber;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $brokerGroup = Group::factory()->newcrm()->create();

    $this->broker = $this->resolveActor('user');
    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->individual = Individual::factory()->create([
        'phone' => AustralianPhoneNumber::make('0431111111'),
        'owning_broker_group_id' => $brokerGroup->id,
    ]);

    actingAs($this->broker);
});

describe(SendIndividualSmsMessageController::class, function () {
    it('authenticates the endpoint', function () {
        auth()->forgetGuards();

        postJson(route('api.v2.individuals.sms.send', $this->individual))
            ->assertUnauthorized();
    });

    it('returns json in the correct format', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'message' => 'Hello from the CRM!',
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

    it('validates message is required', function () {
        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [],
        )
            ->assertUnprocessable()
            ->assertValidationFields('message');
    });

    it('validates message max length', function () {
        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'message' => str_repeat('a', 701),
            ],
        )
            ->assertUnprocessable()
            ->assertValidationFields('message');
    });

    it('rejects an individual without a phone number', function () {
        $this->individual->update(['phone' => null]);

        postJson(
            uri: route('api.v2.individuals.sms.send', $this->individual),
            data: [
                'message' => 'Hello!',
            ],
        )
            ->assertServerError();
    });
});
