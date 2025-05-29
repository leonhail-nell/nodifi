<?php

declare(strict_types=1);

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\SMS\Actions\SendAndSaveSmsMessage;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->action = app(SendAndSaveSmsMessage::class);
});

describe(SendAndSaveSmsMessage::class, function () {
    it('can send an SMS to an arbitrary number SMS Magic and persist it in the database with an external id set', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $application = Application::factory()->create();

        $persistedSms = $this->action->__invoke(
            application: $application,
            mobileNumber: '0423350768',
            message: 'This is a test of the computers navigational systems.'
        );

        expect($application->refresh()->smsMessages)
            ->toHaveCount(1)
            ->and($persistedSms)
            ->toBeInstanceOf(SmsMessage::class)
            ->message->toBe('This is a test of the computers navigational systems.')
            ->status->toBe(SmsStatus::Sending)
            ->external_id->toBe('021d4910-658a-4d5c-b253-f8ee5c78e252')
            ->mobile_number->toBe('0423350768')
            ->recipient->toBeNull();

        Saloon::assertSentCount(1);
    });

    it('can send and persist an sms to the recipient if they are associated to the application', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $persistedSms = $this->action->__invoke(
            application: $application,
            person: $person,
            message: 'This is a test of the computers navigational systems.'
        );

        expect($application->refresh()->smsMessages)
            ->toHaveCount(1)
            ->and($persistedSms)
            ->toBeInstanceOf(SmsMessage::class)
            ->message->toBe('This is a test of the computers navigational systems.')
            ->status->toBe(SmsStatus::Sending)
            ->external_id->toBe('021d4910-658a-4d5c-b253-f8ee5c78e252')
            ->mobile_number->toBe($person->mobile_phone)
            ->recipient->id->toBe($person->id);

        Saloon::assertSentCount(1);
    });

    it('can handle a person who does not have a mobile number', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create([
                'mobile_phone' => null,
            ])
        );

        $this->action->__invoke(
            application: $application,
            person: $person,
            message: 'This is a test of the computers navigational systems.'
        );
    })->throws(RuntimeException::class);

    it('it will handle a mobile with an Australian country code prefix', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $application = Application::factory()->create();

        $persistedSms = $this->action->__invoke(
            application: $application,
            person: null,
            mobileNumber: '+61423350768',
            message: 'This is a test of the computers navigational systems.'
        );

        expect($application->refresh()->smsMessages)
            ->toHaveCount(1)
            ->and($persistedSms)
            ->toBeInstanceOf(SmsMessage::class)
            ->mobile_number->toBe('+61423350768');

        Saloon::assertSentCount(1);
    });

    it('it will use the persons mobile number if both are provided', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create([
                'mobile_phone' => '0400000000',
            ])
        );

        $persistedSms = $this->action->__invoke(
            application: $application,
            person: $person,
            mobileNumber: '0423350768',
            message: 'This is a test of the computers navigational systems.'
        );

        expect($application->refresh()->smsMessages)
            ->toHaveCount(1)
            ->and($persistedSms)
            ->toBeInstanceOf(SmsMessage::class)
            ->mobile_number->toBe($person->mobile_phone);

        Saloon::assertSentCount(1);
    });

    it('rejects the recipient if they are not associated to the application.', function () {
        $application = Application::factory()->create();
        $person = Person::factory()->create();

        $this->action->__invoke(
            application: $application,
            person: $person,
            message: 'This is a test of the computers navigational systems.'
        );
    })->throws(ApplicationException::class);
});
