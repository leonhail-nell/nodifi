<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\SmsMessage;
use App\Models\Crm\Individual;
use App\SMS\Controllers\Individual\GetIndividualSmsMessagesController;
use App\SMS\Data\Responses\SmsListData;
use App\SMS\Enums\SmsStatus;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $brokerGroup = Group::factory()->newcrm()->create();

    $this->broker = $this->resolveActor('user');
    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->individual = Individual::factory()
        ->has(SmsMessage::factory()->count(3)->state(['sms_from_name' => 'Test Sender']))
        ->create([
            'phone' => AustralianPhoneNumber::make('0431111111'),
            'owning_broker_group_id' => $brokerGroup->id,
        ]);

    actingAs($this->broker);
});

describe(GetIndividualSmsMessagesController::class, function () {
    it('authenticates the endpoint', function () {
        auth()->forgetGuards();

        getJson(route('api.v2.individuals.sms.index', $this->individual))
            ->assertUnauthorized();
    });

    it('returns paginated SMS history for the individual', function () {
        getJson(route('api.v2.individuals.sms.index', $this->individual))
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(SmsListData::class)
                    ->and($response->json())
                    ->defaultRecipientId->toBe('')
                    ->and($response->json()['messages']['meta'])
                    ->total->toBe(3);
            });
    });

    it('does not return messages from other individuals', function () {
        $otherIndividual = Individual::factory()
            ->has(SmsMessage::factory()->count(5))
            ->create([
                'phone' => AustralianPhoneNumber::make('0432222222'),
                'owning_broker_group_id' => $this->individual->owning_broker_group_id,
            ]);

        getJson(route('api.v2.individuals.sms.index', $this->individual))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json()['messages']['meta'])
                    ->total->toBe(3);
            });
    });

    it('returns a flag when a message is still sending', function () {
        SmsMessage::factory()
            ->for($this->individual)
            ->create(['status' => SmsStatus::Sending->value]);

        getJson(route('api.v2.individuals.sms.index', $this->individual))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())
                    ->hasMessageSending->toBeTrue();
            });
    });
});
