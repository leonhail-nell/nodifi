<?php

declare(strict_types=1);

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\Models\Crm\Individual;
use App\SMS\Actions\SendAndSaveSmsMessage;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\Values\AustralianPhoneNumber;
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
            message: 'This is a test of the computers navigational systems.',
            application: $application,
            mobileNumber: '0423350768',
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
            message: 'This is a test of the computers navigational systems.',
            application: $application,
            person: $person,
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
            message: 'This is a test of the computers navigational systems.',
            application: $application,
            person: $person,
        );
    })->throws(RuntimeException::class);

    it('it will handle a mobile with an Australian country code prefix', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $application = Application::factory()->create();

        $persistedSms = $this->action->__invoke(
            message: 'This is a test of the computers navigational systems.',
            application: $application,
            mobileNumber: '+61423350768',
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
            message: 'This is a test of the computers navigational systems.',
            application: $application,
            person: $person,
            mobileNumber: '0423350768',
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
            message: 'This is a test of the computers navigational systems.',
            application: $application,
            person: $person,
        );
    })->throws(ApplicationException::class);

    it('sends SMS to an individual with a phone number', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $individual = Individual::factory()->ownedByBrokerGroup()->create(['phone' => AustralianPhoneNumber::make('0431111111')]);

        $persistedSms = $this->action->__invoke(
            message: 'Hello from the CRM.',
            individual: $individual,
            mobileNumber: $individual->phone->value(),
        );

        expect($individual->refresh()->smsMessages)
            ->toHaveCount(1)
            ->and($persistedSms)
            ->toBeInstanceOf(SmsMessage::class)
            ->message->toBe('Hello from the CRM.')
            ->status->toBe(SmsStatus::Sending)
            ->mobile_number->toBe('0431111111')
            ->individual_id->toBe($individual->id)
            ->application_id->toBeNull()
            ->recipient->toBeNull();

        Saloon::assertSentCount(1);
    });

    it('rejects an individual without a phone number', function () {
        $individual = Individual::factory()->ownedByBrokerGroup()->create(['phone' => null]);

        $this->action->__invoke(
            message: 'Hello from the CRM.',
            individual: $individual,
            mobileNumber: null,
        );
    })->throws(RuntimeException::class, 'Individual does not have a phone number.');

    it('rejects invocation with both a person and an individual', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );
        $individual = Individual::factory()->ownedByBrokerGroup()->create(['phone' => AustralianPhoneNumber::make('0431111111')]);

        $this->action->__invoke(
            message: 'Hello from the CRM.',
            application: $application,
            individual: $individual,
            person: $person,
        );
    })->throws(RuntimeException::class, 'A person and individual cannot both be provided.');

    it('rejects invocation with neither application nor individual', function () {
        $this->action->__invoke(
            message: 'Hello from the CRM.',
        );
    })->throws(RuntimeException::class, 'An application or individual is required.');

    it('throws when a mobile number cannot be resolved', function () {
        $application = Application::factory()->create();

        $this->action->__invoke(
            message: 'This is a test of the computers navigational systems.',
            application: $application,
        );
    })->throws(RuntimeException::class, 'Unable to resolve a mobile number for the SMS recipient.');

    it('handles an individual with an Australian country code prefix', function () {
        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $individual = Individual::factory()->ownedByBrokerGroup()->create(['phone' => AustralianPhoneNumber::make('+61431111111')]);

        $persistedSms = $this->action->__invoke(
            message: 'Hello from the CRM.',
            individual: $individual,
            mobileNumber: $individual->phone->value(),
        );

        // AustralianPhoneNumber::value() normalises +61 prefix to 0
        expect($persistedSms)
            ->toBeInstanceOf(SmsMessage::class)
            ->mobile_number->toBe('0431111111');

        Saloon::assertSentCount(1);
    });
});
