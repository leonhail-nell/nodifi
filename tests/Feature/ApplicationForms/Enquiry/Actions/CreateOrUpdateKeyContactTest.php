<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Actions\CreateOrUpdateKeyContact;
use App\ApplicationForms\Enquiry\Data\Requests\UpdateKeyContactRequest;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(CreateOrUpdateKeyContact::class);
});

describe('the create or update key contact action', function () {
    it('creates a key contact person', function () {
        $application = Application::factory()->withLoan()->create();

        $request = UpdateKeyContactRequest::create('/', parameters: [
            'personalDetails' => [
                'firstName' => 'Joey',
                'middleName' => 'Joe',
                'lastName' => 'Joe',
                'phone' => '0411 222 333',
                'email' => 'joey@joejoe.com',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Springfield',
                    'postcode' => '0000',
                    'state' => State::southAustralia()->value,
                    'country' => Country::australia()->value,
                ],
            ],
            'role' => 'Regular Joe',
        ]);

        $this->action->__invoke(
            $request,
            $application
        );

        expect($application)
            ->people->filter->isKeyContact()
            ->toHaveCount(1)
            ->and($application->people->first())
            ->first_name->toBe('Joey')
            ->middle_name->toBe('Joe')
            ->last_name->toBe('Joe')
            ->mobile_phone->toBe('0411 222 333')
            ->email->toBe('joey@joejoe.com')
            ->commercial_role->toBe('Regular Joe')
            ->current_address->street_number->toBe('123')
            ->current_address->street_name->toBe('Fake')
            ->current_address->street_type->toBe('Street')
            ->current_address->suburb->toBe('Springfield')
            ->current_address->postcode->toBe('0000')
            ->current_address->state->toBe(State::southAustralia()->value)
            ->current_address->country->toBe(Country::australia()->value);
    });

    it('updates an existing key contact person', function () {
        $application = Application::factory()->withLoan()->create();

        $application->people()->save(
            $keyContact = Person::factory()->keyContact()->create()
        );

        $request = UpdateKeyContactRequest::create('/', parameters: [
            'personalDetails' => [
                'firstName' => 'Joey',
                'middleName' => 'Joe',
                'lastName' => 'Joe',
                'phone' => '0411 222 333',
                'email' => 'joey@joejoe.com',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Springfield',
                    'postcode' => '0000',
                    'state' => State::southAustralia()->value,
                    'country' => Country::australia()->value,
                ],
            ],
            'role' => 'Regular Joe',
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $keyContact
        );

        expect($application)
            ->people->filter->isKeyContact()
            ->toHaveCount(1)
            ->and($application->people->first())
            ->first_name->toBe('Joey')
            ->middle_name->toBe('Joe')
            ->last_name->toBe('Joe')
            ->mobile_phone->toBe('0411 222 333')
            ->email->toBe('joey@joejoe.com')
            ->commercial_role->toBe('Regular Joe')
            ->current_address->street_number->toBe('123')
            ->current_address->street_name->toBe('Fake')
            ->current_address->street_type->toBe('Street')
            ->current_address->suburb->toBe('Springfield')
            ->current_address->postcode->toBe('0000')
            ->current_address->state->toBe(State::southAustralia()->value)
            ->current_address->country->toBe(Country::australia()->value);
    });

    it('updates an existing person on the application to key contact', function () {
        $application = Application::factory()->withLoan()->create();

        $application->people()->save(
            $regularJoe = Person::factory()->create()
        );

        $request = UpdateKeyContactRequest::create('/', parameters: [
            'role' => 'No longer Regular Joe',
        ]);

        expect($application)
            ->people->filter->isKeyContact()
            ->toBeEmpty();

        $this->action->__invoke(
            $request,
            $application,
            $regularJoe
        );

        expect($application->refresh())
            ->people->filter->isKeyContact()
            ->toHaveCount(1)
            ->and($application->people->first())
            ->commercial_role->toBe('No longer Regular Joe');
    });

    it('throws an error if an existing person is not associated to the provided application', function () {
        $application = Application::factory()->withLoan()->create();

        $regularJoe = Person::factory()->create();

        $request = UpdateKeyContactRequest::create('/', parameters: [
            'role' => 'Sneaky non-Application Joe',
        ]);

        expect($application)
            ->people
            ->toBeEmpty();

        $this->action->__invoke(
            $request,
            $application,
            $regularJoe
        );
    })->throws(ApplicationException::class);
});
