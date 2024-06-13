<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\SMS\Controllers\GetSmsMessagesController;
use App\SMS\Data\Responses\SmsData;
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
                    ->toHavePaginatedDataCollection(SmsData::class)
                    ->and($response->json()['data'])
                    ->toHaveCount(1)
                    ->{0}->smsSender->toBe('Some Test Thing')
                    ->{0}->messages->toHaveCount(3)
                    ->{0}->to->toBe($this->recipient->display_name)
                    ->and($response->json()['meta'])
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
                    ->toHavePaginatedDataCollection(SmsData::class)
                    ->and($response->json()['data'])
                    ->toHaveCount(4)
                    ->{0}->messages->toHaveCount(1)
                    ->{0}->to->toBe($secondRecipient->display_name)
                    ->{1}->messages->toHaveCount(1)
                    ->{1}->to->toBe($this->recipient->display_name)
                    ->{2}->messages->toHaveCount(2)
                    ->{2}->to->toBe($secondRecipient->display_name)
                    ->{3}->messages->toHaveCount(11)
                    ->{3}->to->toBe($this->recipient->display_name)
                    ->and($response->json()['meta'])
                    ->total->toBe(57)
                    ->current_page->toBe(1);
            });
    });
});
