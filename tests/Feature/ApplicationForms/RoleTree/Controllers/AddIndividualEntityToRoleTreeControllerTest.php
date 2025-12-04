<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\AddIndividualEntityToRoleTreeController;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Person::factory()->create();

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

describe(AddIndividualEntityToRoleTreeController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.individual-spv.store', [
                'application' => $this->application,
            ]),
            data: [
                'selectExisting' => false,
                'partKindId' => Kinds\Part::specialPurposeVehicle(),
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('adds an individual as a new entity', function () {
        postJson(
            uri: route('api.v2.applications.forms.role-tree.individual-spv.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => false,
                'personId' => null,
                'partKindId' => Kinds\Part::specialPurposeVehicle()->value,
                'purpose' => 'Guarantor',
                'personalDetails' => [
                    'firstName' => 'Max',
                    'middleName' => 'G',
                    'lastName' => 'String',
                    'phone' => '0412312323',
                    'email' => 'test@gmail.com',
                    'address' => [
                        'streetNumber' => '1',
                        'streetName' => 'Foo',
                        'streetType' => 'Road',
                        'suburb' => 'Fake Suburb',
                        'postcode' => '5000',
                        'state' => 'New South Wales',
                    ],
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($this->application->loan->childParts)->toHaveCount(1);

        expect($this->application->loan->childParts->first())
            ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
            ->metadata->purpose->toBe('Guarantor');

        expect($this->application->loan->childParts->first()->child)
            ->kind_type->toBe(Kinds\Person::individual());

        $person = $this->application->loan->childParts->first()->child;

        expect($person)
            ->id->toBe($person->id)
            ->kind_type->toBe(Kinds\Person::individual())
            ->first_name->toBe('Max')
            ->middle_name->toBe('G')
            ->last_name->toBe('String')
            ->mobile_phone->toBe('0412312323')
            ->email->toBe('test@gmail.com');

        expect($person->occupancies->first()->address)
            ->street_number->toBe('1')
            ->suburb->toBe('Fake Suburb')
            ->street_name->toBe('Foo')
            ->street_type->toBe('Road')
            ->postcode->toBe('5000')
            ->state->toBe('New South Wales');
    });

    it('adds individual as an existing entity', function () {
        $this->application->people()->save($person = Person::factory()->withCurrentOccupancy()->create());

        postJson(
            uri: route('api.v2.applications.forms.role-tree.individual-spv.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => true,
                'personId' => $person->id,
                'partKindId' => Kinds\Part::specialPurposeVehicle()->value,
                'purpose' => 'Guarantor',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($person->occupancies)->toHaveCount(1);
        expect($this->application->loan->childParts)->toHaveCount(1);

        expect($this->application->loan->childParts->first())
            ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
            ->metadata->purpose->toBe('Guarantor');

        expect($this->application->loan->childParts->first()->child)
            ->id->toBe($person->id)
            ->kind_type->toBe(Kinds\Person::individual())
            ->first_name->toBe($person->first_name)
            ->last_name->toBe($person->last_name)
            ->email->toBe($person->email);

        $address = $person->occupancies->first()?->address->first();

        expect($address)
            ->street_number->toBe($address->street_number)
            ->street_name->toBe($address->street_name)
            ->street_type->toBe($address->street_type)
            ->suburb->toBe($address->suburb)
            ->postcode->toBe($address->postcode)
            ->state->toBe($address->state)
            ->country->toBe(Country::australia()->value);
    });

    it('adds an individual entity with a null purpose', function () {
        $this->application->people()->save($person = Person::factory()->withCurrentOccupancy()->create());

        postJson(
            uri: route('api.v2.applications.forms.role-tree.individual-spv.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => true,
                'personId' => $person->id,
                'partKindId' => Kinds\Part::specialPurposeVehicle()->value,
                'purpose' => null,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($this->application->loan->childParts->first())
            ->kind_type->toBe(Kinds\Part::specialPurposeVehicle())
            ->metadata->purpose->toBe('');
    });

    it('fails with validation errors', function () {
        postJson(
            uri: route('api.v2.applications.forms.role-tree.individual-spv.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => true,
                'kindId' => Kinds\Person::individual()->value,
                'partKindId' => Kinds\Part::specialPurposeVehicle()->value,
                'purpose' => 123,
                'personalDetails' => [
                    'firstName' => 'Max',
                    'middleName' => 'G',
                    'lastName' => 'String',
                    'phone' => 'eh?..',
                    'email' => 'eh?..',
                    'address' => [
                        'streetNumber' => '1',
                        'streetName' => 'Foo',
                        'streetType' => 'Road',
                        'suburb' => 'Fake Suburb',
                        'postcode' => '5000',
                        'state' => 'foo',
                    ],
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertValidationFields(
                'personId',
                'purpose',
                'personalDetails.phone',
                'personalDetails.email',
                'personalDetails.address.state'
            );
    });

    it('creates a financial scorecard for the individual when on role tree', function () {
        $application = Application::factory()->withLoan()->commercialLending()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        postJson(
            uri: route('api.v2.applications.forms.role-tree.individual-spv.store', [
                'application' => $application->guid,
            ]),
            data: [
                'selectExisting' => false,
                'personId' => null,
                'partKindId' => Kinds\Part::specialPurposeVehicle()->value,
                'purpose' => 'Guarantor',
                'personalDetails' => [
                    'firstName' => 'Max',
                    'middleName' => 'G',
                    'lastName' => 'String',
                    'phone' => '0412312323',
                    'email' => 'test@gmail.com',
                    'address' => [
                        'streetNumber' => '1',
                        'streetName' => 'Foo',
                        'streetType' => 'Road',
                        'suburb' => 'Fake Suburb',
                        'postcode' => '5000',
                        'state' => 'New South Wales',
                    ],
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        // Assert person has a financial scorecard
        expect(($person = $application->refresh()->people->first())->calculators)
            ->toHaveCount(1)
            ->and($person->calculators->first())
            ->type->toBe(CalculatorType::FinancialScorecard)
            ->analysis()->exists()->toBeTrue();

        expect($application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $person->calculators->first()->id)
            ->first()
        )
            ->not->toBeNull()
            ->type->toBe(CalculatorType::FinancialScorecard);
    });
});
