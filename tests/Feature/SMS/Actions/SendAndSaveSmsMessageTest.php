<?php

declare(strict_types=1);

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\SMS\Actions\SendAndSaveSmsMessage;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->action = app(SendAndSaveSmsMessage::class);
});

describe(SendAndSaveSmsMessage::class, function () {
    it('can send an SMS to an arbitrary number SMS Magic and persist it in the database with an external id', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_sms_status'),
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
            ->status->toBe(SmsStatus::Delivered)
            ->external_id->toBe('021d4910-658a-4d5c-b253-f8ee5c78e252')
            ->mobile_number->toBe('0423350768')
            ->recipient->toBeNull();

        Saloon::assertSentCount(2);
    });

    it('can send and persist an sms to the recipient if they are associated to the application', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_sms_status'),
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
            ->status->toBe(SmsStatus::Delivered)
            ->external_id->toBe('021d4910-658a-4d5c-b253-f8ee5c78e252')
            ->mobile_number->toBe($person->mobile_phone)
            ->recipient->id->toBe($person->id);

        Saloon::assertSentCount(2);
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

    it('will continue to check the status until it hits the set attempts', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/sending_sms_status'),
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
            ->status->toBe(SmsStatus::FailedToSend)
            ->external_id->toBe('021d4910-658a-4d5c-b253-f8ee5c78e252')
            ->mobile_number->toBe($person->mobile_phone)
            ->recipient->id->toBe($person->id);

        Saloon::assertSentCount(6);
    });

    it('it will handle a mobile with an Australian country code prefix', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_sms_status'),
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

        Saloon::assertSentCount(2);
    });

    it('it will use the persons mobile number if both are provided', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/failed_sms_status'),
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

        Saloon::assertSentCount(2);
    });

    it('will handle an failed status response', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
            SMSStatusRequest::class => MockResponse::fixture('sms/failed_sms_status'),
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
            ->status->toBe(SmsStatus::FailedToSend)
            ->external_id->toBe('021d4910-658a-4d5c-b253-f8ee5c78e252')
            ->mobile_number->toBe($person->mobile_phone)
            ->recipient->id->toBe($person->id);

        Saloon::assertSentCount(2);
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
