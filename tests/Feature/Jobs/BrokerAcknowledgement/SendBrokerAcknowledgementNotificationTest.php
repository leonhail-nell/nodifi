<?php

declare(strict_types=1);

use App\Documents\Jobs\SendBrokerAcknowledgementNotification;
use App\Models\Application\BrokerAcknowledgement;
use App\Models\Application\Person;
use App\SMS\SMS;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

uses(TenantedTestCase::class, WithFaker::class)
    ->group('DocumentGeneration', 'DocumentGeneration-BrokerAcknowledgement');

it('sends a notification to an applicant', function () {
    $person = Person::factory()
        ->has(BrokerAcknowledgement::factory([
            'phone' => '0400000000',
        ])->current()->generated())
        ->create();

    $this->mock(SMS::class)
        ->shouldReceive('send')
        ->withSomeOfArgs('0400000000', __('sms.broker_acknowledgement', [
            'name' => $person->brokerAcknowledgement->name,
            'url' => vsprintf('%s/%s/%s', [
                getNodifiDataUrl(),
                'broker-acknowledgement',
                Hashids::encode($person->brokerAcknowledgement->id),
            ]),
        ]))
        ->once()
        ->andReturn(true);

    expect($person->brokerAcknowledgement->sent_at)->toBeNull();

    SendBrokerAcknowledgementNotification::dispatch($person->brokerAcknowledgement);

    expect($person->brokerAcknowledgement->refresh()->sent_at)->not->toBeNull();
});

it("doesn't send if invalid mobile number", function () {
    $person = Person::factory()
        ->has(BrokerAcknowledgement::factory([
            'phone' => '1800123456',
        ])->generated())
        ->create();

    $this->mock(SMSMagic::class)->shouldNotReceive('send');

    SendBrokerAcknowledgementNotification::dispatch($person->brokerAcknowledgement);
});
