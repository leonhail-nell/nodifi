<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryIndividual;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(CreateOrUpdatePrimaryIndividual::class);
});

describe(CreateOrUpdatePrimaryIndividual::class, function () {
    it('creates a primary borrower person', function () {
        $application = Application::factory()->withLoan()->create();

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'middle_name' => 'Michael',
                'last_name' => 'Smith',
                'mobile_phone' => '0412345678',
                'email' => 'john.smith@example.com',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
                'street_name' => 'Main',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'VIC',
                'postcode' => '3000',
                'country' => 'Australia',
            ]),
            application: $application
        );

        expect($application->refresh()->primaryApplicant())
            ->toBeInstanceOf(Person::class)
            ->first_name->toBe('John')
            ->middle_name->toBe('Michael')
            ->last_name->toBe('Smith')
            ->mobile_phone->toBe('0412345678')
            ->email->toBe('john.smith@example.com')
            ->is_sole_trader->toBeFalse();
    });

    it('updates an existing primary borrower person', function () {
        $application = Application::factory()->withLoan()->create();

        $application->people()->save(
            $primary = Person::factory()->primaryPerson()->applicant()->create(),
        );

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'Jane',
                'middle_name' => 'Elizabeth',
                'last_name' => 'Doe',
                'mobile_phone' => '0498765432',
                'email' => 'jane.doe@example.com',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '456',
                'street_name' => 'High',
                'street_type' => 'Road',
                'suburb' => 'Sydney',
                'state' => 'NSW',
                'postcode' => '2000',
                'country' => 'Australia',
            ]),
            application: $application,
            person: $primary
        );

        expect($application->refresh()->primaryApplicant())
            ->toBeInstanceOf(Person::class)
            ->first_name->toBe('Jane')
            ->middle_name->toBe('Elizabeth')
            ->last_name->toBe('Doe')
            ->mobile_phone->toBe('0498765432')
            ->email->toBe('jane.doe@example.com');
    });

    it('throws an error if an existing person is not the associated the primary applicant on provided application', function () {
        withoutExceptionHandling();
        
        $application = Application::factory()->withLoan()->create();

        $otherApplication = Application::factory()->withLoan()->create();
        $otherApplication->people()->save(
            $myOtherPerson = Person::factory()->create()
        );

        expect($application)
            ->people
            ->toBeEmpty();

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
                'street_name' => 'Main',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'VIC',
                'postcode' => '3000',
            ]),
            application: $application,
            person: $myOtherPerson
        );
    })->throws(ApplicationException::class);

    it('does not allow you to create multiple primary borrowers when a primary person already exists', function () {
        $application = Application::factory()->withLoan()->create();

        $application->people()->save(
            Person::factory()->primaryPerson()->applicant()->create(),
        );

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
            ]),
            application: $application
        );
    })->throws(ValidationException::class);

    it('does not allow you to create multiple primary borrowers when a primary business already exists', function () {
        $application = Application::factory()->withLoan()->create();

        $application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->create(),
        );

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
            ]),
            application: $application
        );
    })->throws(ValidationException::class);

    it('creates a primary borrower person who is not a sole trader', function () {
        $application = Application::factory()->withLoan()->create();

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'last_name' => 'Smith',
                'mobile_phone' => '0412345678',
                'email' => 'john.smith@example.com',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
                'street_name' => 'Main',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'VIC',
                'postcode' => '3000',
            ]),
            application: $application
        );

        $person = $application->refresh()->primaryApplicant();

        expect($person)
            ->toBeInstanceOf(Person::class)
            ->first_name->toBe('John')
            ->last_name->toBe('Smith')
            ->mobile_phone->toBe('0412345678')
            ->email->toBe('john.smith@example.com')
            ->is_sole_trader->toBeFalse();
    });

    it('preserves existing person data when updating with partial data', function () {
        $application = Application::factory()->withLoan()->create();

        $application->people()->save(
            $primary = Person::factory()->primaryPerson()->applicant()->create([
                'first_name' => 'Original',
                'middle_name' => 'Middle',
                'last_name' => 'Name',
                'mobile_phone' => '0400000000',
                'email' => 'original@example.com',
            ]),
        );

        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'Updated',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
            ]),
            application: $application,
            person: $primary
        );

        expect($application->refresh()->primaryApplicant())
            ->first_name->toBe('Updated')
            ->middle_name->toBe('Middle')
            ->last_name->toBe('Name')
            ->mobile_phone->toBe('0400000000')
            ->email->toBe('original@example.com');
    });

    it('creates a current occupancy for the primary borrower', function () {
        $application = Application::factory()->withLoan()->create();

        $person = $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'last_name' => 'Smith',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
                'street_name' => 'Main',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'VIC',
                'postcode' => '3000',
            ]),
            application: $application
        );

        $occupancy = $person->occupancies()->first();

        expect($occupancy)
            ->not->toBeNull()
            ->occupancy_situation->toBe(OccupancySituation::current()->value);

        expect($occupancy->person_id)->toBe($person->id);
        expect($occupancy->application_id)->toBe($application->id);
    });

    it('saves address information to the occupancy', function () {
        $application = Application::factory()->withLoan()->create();

        $person = $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'last_name' => 'Smith',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '456',
                'street_name' => 'Queen',
                'street_type' => 'Avenue',
                'suburb' => 'Brisbane',
                'state' => 'QLD',
                'postcode' => '4000',
                'country' => 'Australia',
            ]),
            application: $application
        );

        $occupancy = $person->occupancies()->first();
        $address = $occupancy->address;

        expect($address)
            ->not->toBeNull()
            ->street_number->toBe('456')
            ->street_name->toBe('Queen')
            ->street_type->toBe('Avenue')
            ->suburb->toBe('Brisbane')
            ->state->toBe('QLD')
            ->postcode->toBe('4000')
            ->country->toBe('Australia');
    });

    it('updates occupancy address when updating an existing person', function () {
        $application = Application::factory()->withLoan()->create();

        $application->people()->save(
            $primary = Person::factory()->primaryPerson()->applicant()->create(),
        );

        // First create with initial address
        $person = $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'Jane',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
                'street_name' => 'Old',
                'street_type' => 'Street',
                'suburb' => 'Sydney',
                'state' => 'NSW',
                'postcode' => '2000',
            ]),
            application: $application,
            person: $primary
        );

        $occupancy = $person->occupancies()->first();

        // Now update with new address
        $this->action->__invoke(
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'Jane',
                'is_sole_trader' => false,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '789',
                'street_name' => 'New',
                'street_type' => 'Road',
                'suburb' => 'Melbourne',
                'state' => 'VIC',
                'postcode' => '3000',
            ]),
            application: $application,
            person: $person,
            occupancy: $occupancy
        );

        $address = $occupancy->refresh()->address;

        expect($address)
            ->street_number->toBe('789')
            ->street_name->toBe('New')
            ->street_type->toBe('Road')
            ->suburb->toBe('Melbourne')
            ->state->toBe('VIC')
            ->postcode->toBe('3000');
    });

    it('accepts sole trader flag to be updated on an existing person', function () {
        $application = Application::factory()->withLoan()->create();
        
        $application->people()->save(
            $primary = Person::factory()->primaryPerson()->applicant()->create([
                'is_sole_trader' => false,
            ]),
        );

        $person = $this->action->__invoke(
            application: $application,
            person: $primary,
            personData: UpdatePersonData::defaultOptional([
                'first_name' => 'John',
                'last_name' => 'Smith',
                'is_sole_trader' => true,
            ]),
            addressData: UpdateAddressData::defaultOptional([
                'street_number' => '123',
                'street_name' => 'Business',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'VIC',
                'postcode' => '3000',
            ]),
        );

        expect($person)
            ->toBeInstanceOf(Person::class)
            ->first_name->toBe('John')
            ->last_name->toBe('Smith')
            ->is_sole_trader->toBeTrue();
    });
});
