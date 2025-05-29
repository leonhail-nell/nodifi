<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\SMS\Controllers\GetSmsMessagesController;
use App\SMS\Data\Responses\SmsListData;
use App\SMS\Enums\SmsStatus;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->for(Group::factory()->create([
            'sms_from_name' => 'My Cool App',
        ]), 'group')
        ->has(
            SmsMessage::factory()
                ->for($this->recipient = Person::factory()->create(), 'recipient')
                ->count(3)
                ->state(['sms_from_name' => 'Some Test Thing'])
        )->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe(GetSmsMessagesController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.sms.index', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.sms.index', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns json in a paginated format', function () {
        getJson(
            route('api.v2.applications.sms.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(SmsListData::class)
                    ->and($response->json())
                    ->smsSender->toBe('My Cool App')
                    ->and($response->json()['messages']['data'])
                    ->toHaveCount(1)
                    ->{0}->smsSender->toBe('Some Test Thing')
                    ->{0}->messages->toHaveCount(3)
                    ->{0}->to->toBe($this->recipient->display_name)
                    ->and($response->json()['messages']['meta'])
                    ->total->toBe(3)
                    ->current_page->toBe(1);
            });
    });

    it('returns sms data grouped together if sent to the same recipient consecutively', function () {
        SmsMessage::factory()
            ->for($this->recipient, 'recipient')
            ->for($this->application, 'application')
            ->count(50)
            ->create();

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($secondRecipient = Person::factory()->create(), 'recipient')
            ->for($this->application, 'application')
            ->create();

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($secondRecipient, 'recipient')
            ->for($this->application, 'application')
            ->create();

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($this->recipient, 'recipient')
            ->for($this->application, 'application')
            ->create();

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($secondRecipient, 'recipient')
            ->for($this->application, 'application')
            ->create();

        getJson(
            route('api.v2.applications.sms.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) use ($secondRecipient) {
                expect($response)
                    ->toHaveDataStructure(SmsListData::class)
                    ->and($response->json()['messages']['data'])
                    ->toHaveCount(4)
                    ->{0}->messages->toHaveCount(1)
                    ->{0}->to->toBe($secondRecipient->display_name)
                    ->{1}->messages->toHaveCount(1)
                    ->{1}->to->toBe($this->recipient->display_name)
                    ->{2}->messages->toHaveCount(2)
                    ->{2}->to->toBe($secondRecipient->display_name)
                    ->{3}->messages->toHaveCount(11)
                    ->{3}->to->toBe($this->recipient->display_name)
                    ->and($response->json()['messages']['meta'])
                    ->total->toBe(57)
                    ->current_page->toBe(1);
            });
    });

    it('returns sms data grouped together correctly when receiving just a standalone mobile number', function () {
        SmsMessage::factory()
            ->for($this->recipient, 'recipient')
            ->for($this->application, 'application')
            ->count(50)
            ->create();

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($this->application, 'application')
            ->create(
                ['mobile_number' => '1234567890']
            );

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($this->application, 'application')
            ->create(
                ['mobile_number' => '1234567890']
            );

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($this->recipient, 'recipient')
            ->for($this->application, 'application')
            ->create();

        $this->travelTo(now()->addSecond());

        SmsMessage::factory()
            ->for($this->application, 'application')
            ->create(
                ['mobile_number' => '1234567890']
            );

        getJson(
            route('api.v2.applications.sms.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(SmsListData::class)
                    ->and($response->json()['messages']['data'])
                    ->toHaveCount(4)
                    ->{0}->messages->toHaveCount(1)
                    ->{0}->to->toBe('1234567890')
                    ->{1}->messages->toHaveCount(1)
                    ->{1}->to->toBe($this->recipient->display_name)
                    ->{2}->messages->toHaveCount(2)
                    ->{2}->to->toBe('1234567890')
                    ->{3}->messages->toHaveCount(11)
                    ->{3}->to->toBe($this->recipient->display_name)
                    ->and($response->json()['messages']['meta'])
                    ->total->toBe(57)
                    ->current_page->toBe(1);
            });
    });

    it('returns a flag for the SMS messages when one is still in a sending state so the FE knows to refetch', function () {
        SmsMessage::factory()
            ->for($this->recipient, 'recipient')
            ->for($this->application, 'application')
            ->create([
                'status' => SmsStatus::Sending->value,
            ]);
        getJson(
            route('api.v2.applications.sms.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(SmsListData::class)
                    ->and($response->json())
                    ->hasMessageSending->toBeTrue();
            });
    });
});
