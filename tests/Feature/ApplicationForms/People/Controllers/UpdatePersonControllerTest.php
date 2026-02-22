<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Enums\Applications\BankruptcyClaimed;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Enum\Values\Visa;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2019-06-24');

    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()->create([
        'guid' => 'abcd-efgh',
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        $this->person = Person::factory()->withPaygIncome()->create([
            'id' => 5678,
        ])
    );
});

it('authenticates the endpoint', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]))
        ->assertUnauthorized();
});

it('authorises the endpoint', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [], $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();
});

it('fails when the person id is invalid', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => 'not-an-id',
    ]), [], $this->authenticateAsActor())
        ->assertNotFound();
});

it('updates a field on the person record and returns the updated record', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => 'Haydn',
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PersonData::class);
            expect($response->json('personalDetails.firstName'))->toBe('Haydn');
            expect(Person::value('first_name'))->toBe('Haydn');
        });
});

it('updates a field on the person record to null and returns the updated record', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => null,
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PersonData::class);
            expect($response->json('personalDetails.firstName'))->toBe('');
            expect(Person::value('first_name'))->toBe(null);
        });
});

it('does not update a field on the person record if its not supplied in the request', function () {
    $this->person->update([
        'first_name' => 'James',
    ]);

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PersonData::class);
            expect($response->json('personalDetails.firstName'))->toBe('James');
            expect(Person::value('first_name'))->toBe('James');
        });
});

it('updates all fields on the person record', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => 'Foo',
            'middleName' => 'Bar',
            'lastName' => 'Baz',
            'otherFirstName' => 'James',
            'otherMiddleName' => 'Bar',
            'otherLastName' => 'Bur',
            'dateOfBirth' => '1994-06-24T00:00:00.000Z',
            'phone' => '0411 222 333',
            'otherPhone' => '0422 333 444',
            'email' => 'foo@barbaz.com',
            'gender' => Gender::male()->value,
            'maritalStatus' => MaritalStatus::married()->value,
            'employmentType' => Income::centrelink()->value,
            'employmentStartDate' => '2020-06-30',
            'employmentJobStatus' => EmploymentJobStatus::fullTime()->value,
        ],
        'dependants' => [
            'numberOfDependants' => 3,
            'ageOfDependants' => [
                'age' => '2',
                'age' => '5',
                'age' => '12',
            ],
        ],
        'citizenshipInformation' => [
            'primaryCountryOfCitizenship' => Country::newZealand()->value,
            'secondaryCountryOfCitizenship' => Country::australia()->value,
            'visaExpiryDate' => '2026-01-28',
            'visa' => Visa::visa494()->value,
        ],
        'idInformation' => [
            'driversLicence' => [
                'licenceNumber' => 'CT1111',
                'expiryDate' => '2023-06-17',
                'state' => State::southAustralia()->value,
                'cardNumber' => '11223344 55667788',
            ],
            'medicare' => [
                'number' => '1234 5678',
                'expiryDate' => '2024-02-29',
                'cardPosition' => '4',
                'cardType' => MedicareColourOfCard::blue()->value,
            ],
            'passport' => [
                'number' => '1234 1234',
                'countryOfIssue' => Country::germany()->value,
                'issueDate' => '2018-06-24',
                'expiryDate' => '2032-08-11',
            ],
            'proofOfAge' => [
                'number' => '987654',
                'state' => State::westernAustralia()->value,
            ],
        ],
        'creditInformation' => [
            'comprehensiveCreditScore' => 1100,
            'oneScore' => 700,
            'oneToOneScore' => 350,
            'negativeDataScore' => 895,
            'creditDefaults' => CreditStatus::paidInfringements()->value,
            'bankruptcyClaimed' => BankruptcyClaimed::Discharged->value,
            'bankruptcyPart9' => true,
            'bankruptcyDeclaredDate' => '2021-01-01',
            'bankruptcyDischargedDate' => '2022-01-01',
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toMatchSnapshot()
                ->toHaveDataStructure(PersonData::class);
        });
});

it('updates bankruptcy claimed field on the person record to never', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => 'Foo',
            'middleName' => 'Bar',
            'lastName' => 'Baz',
            'otherFirstName' => '',
            'otherMiddleName' => '',
            'otherLastName' => '',
            'dateOfBirth' => '1994-06-24',
            'phone' => '0411 222 333',
            'otherPhone' => '0422 333 444',
            'email' => 'foo@barbaz.com',
            'gender' => Gender::male()->value,
            'maritalStatus' => MaritalStatus::married()->value,
            'employmentType' => Income::centrelink()->value,
            'employmentStartDate' => '2020-06-30',
            'employmentJobStatus' => EmploymentJobStatus::fullTime()->value,
        ],
        'dependants' => [
            'numberOfDependants' => 3,
            'ageOfDependants' => [
                'age' => '2',
                'age' => '5',
                'age' => '12',
            ],
        ],
        'citizenshipInformation' => [
            'primaryCountryOfCitizenship' => Country::newZealand()->value,
            'secondaryCountryOfCitizenship' => Country::australia()->value,
            'visaExpiryDate' => '2026-01-28',
            'visa' => Visa::visa494()->value,
        ],
        'idInformation' => [
            'driversLicence' => [
                'licenceNumber' => 'CT1111',
                'expiryDate' => '2023-06-17',
                'state' => State::southAustralia()->value,
                'cardNumber' => '11223344 55667788',
            ],
            'medicare' => [
                'number' => '1234 5678',
                'expiryDate' => '2024-02-29',
                'cardPosition' => '4',
                'cardType' => MedicareColourOfCard::blue()->value,
            ],
            'passport' => [
                'number' => '1234 1234',
                'countryOfIssue' => Country::germany()->value,
                'issueDate' => '2018-06-24',
                'expiryDate' => '2032-08-11',
            ],
            'proofOfAge' => [
                'number' => '987654',
                'state' => State::westernAustralia()->value,
            ],
        ],
        'creditInformation' => [
            'comprehensiveCreditScore' => 1100,
            'oneScore' => 700,
            'oneToOneScore' => 350,
            'negativeDataScore' => 895,
            'creditDefaults' => CreditStatus::paidInfringements()->value,
            'bankruptcyClaimed' => BankruptcyClaimed::Never->value,
            'bankruptcyPart9' => true,
            'bankruptcyDeclaredDate' => '2021-01-01',
            'bankruptcyDischargedDate' => '2022-01-01',
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toMatchSnapshot()
                ->toHaveDataStructure(PersonData::class);
        });
});

it('returns 400 and validation error when ageOfDependants element not numeric', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => 'Foo',
            'middleName' => 'Bar',
            'lastName' => 'Baz',
            'otherFirstName' => '',
            'otherMiddleName' => '',
            'otherLastName' => '',
            'dateOfBirth' => '1994-06-24',
            'phone' => '0411 222 333',
            'otherPhone' => '0422 333 444',
            'email' => 'foo@barbaz.com',
            'gender' => Gender::male()->value,
            'maritalStatus' => MaritalStatus::married()->value,
            'employmentType' => Income::centrelink()->value,
            'employmentStartDate' => '2020-06-30',
            'employmentJobStatus' => EmploymentJobStatus::fullTime()->value,
        ],
        'dependants' => [
            'numberOfDependants' => 3,
            'ageOfDependants' => [
                'age' => '!!!!!',
            ],
        ],
    ], $this->authenticateAsActor())
        ->assertJsonValidationErrors('dependants.ageOfDependants.age');
});

it('returns 400 and validation array when ageOfDependants not array', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => 'Foo',
            'middleName' => 'Bar',
            'lastName' => 'Baz',
            'otherFirstName' => '',
            'otherMiddleName' => '',
            'otherLastName' => '',
            'dateOfBirth' => '1994-06-24',
            'phone' => '0411 222 333',
            'otherPhone' => '0422 333 444',
            'email' => 'foo@barbaz.com',
            'gender' => Gender::male()->value,
            'maritalStatus' => MaritalStatus::married()->value,
            'employmentType' => Income::centrelink()->value,
            'employmentStartDate' => '2020-06-30',
            'employmentJobStatus' => EmploymentJobStatus::fullTime()->value,
        ],
        'dependants' => [
            'numberOfDependants' => 3,
            'ageOfDependants' => 'a',
        ],
    ], $this->authenticateAsActor())
        ->assertJsonValidationErrors('dependants.ageOfDependants');
});

it('updates income fields with no income present', function () {
    $this->person->incomes()->delete();

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'employmentType' => Income::centrelink()->value,
            'employmentStartDate' => '2020-06-30',
            'employmentJobStatus' => EmploymentJobStatus::fullTime()->value,
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PersonData::class);
            expect(Person::query()->first()->currentIncome())
                ->application_id->toBe($this->application->id)
                ->kind_id->toBe(Income::centrelink()->value)
                ->start_date->timestamp->toBe(Date::make('2020-06-30')->timestamp)
                ->employment_job_status->toBe(EmploymentJobStatus::fullTime()->value)
                ->income_situation->toBe(IncomeSituation::current()->value);
        });
});

it('does not create an income if one is not required', function () {
    $this->person->incomes()->delete();

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect(Person::query()->first()->currentIncome())->toBeNull();
        });
});

it('sets all fields on the person record to null', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => null,
            'middleName' => null,
            'lastName' => null,
            'otherFirstName' => null,
            'otherMiddleName' => null,
            'otherLastName' => null,
            'dateOfBirth' => null,
            'phone' => null,
            'otherPhone' => null,
            'email' => null,
            'gender' => null,
            'maritalStatus' => null,
            'employmentType' => null,
            'employmentStartDate' => null,
            'employmentJobStatus' => null,
        ],
        'dependants' => [
            'numberOfDependants' => null,
            'ageOfDependants' => null,
        ],
        'citizenshipInformation' => [
            'primaryCountryOfCitizenship' => null,
            'secondaryCountryOfCitizenship' => null,
            'visaExpiryDate' => null,
            'visa' => null,
        ],
        'idInformation' => [
            'driversLicence' => [
                'licenceNumber' => null,
                'expiryDate' => null,
                'state' => null,
                'cardNumber' => null,
            ],
            'medicare' => [
                'number' => null,
                'expiryDate' => null,
                'cardPosition' => null,
                'cardType' => null,
            ],
            'passport' => [
                'number' => null,
                'countryOfIssue' => null,
                'issueDate' => null,
                'expiryDate' => null,
            ],
            'proofOfAge' => [
                'number' => null,
                'state' => null,
            ],
        ],
        'creditInformation' => [
            'comprehensiveCreditScore' => null,
            'oneScore' => null,
            'oneToOneScore' => null,
            'negativeDataScore' => null,
            'creditDefaults' => null,
            'bankruptcyClaimed' => null,
            'bankruptcyPart9' => null,
            'bankruptcyDeclaredDate' => null,
            'bankruptcyDischargedDate' => null,
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toMatchSnapshot();
        });
});

it('parses the dates', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idInformation' => [
            'driversLicence' => [
                'expiryDate' => '2999-12-31T13:30:00.000Z',
            ],
            'medicare' => [
                'expiryDate' => '2999-12-31T13:30:00.000Z',
            ],
            'passport' => [
                'issueDate' => '1999-12-31T13:30:00.000Z',
                'expiryDate' => '2999-12-31T13:30:00.000Z',
            ],
        ],
        'creditInformation' => [
            'bankruptcyDeclaredDate' => '1999-12-31T13:30:00.000Z',
            'bankruptcyDischargedDate' => '1999-12-31T13:30:00.000Z',
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(PersonData::class);
        });
});

it('saves partial id information', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'idInformation' => [
            'driversLicence' => [
                'licenceNumber' => '',
                'expiryDate' => null,
                'state' => null,
                'cardNumber' => '',
            ],
            'medicare' => [
                'number' => '',
                'cardPosition' => '',
                'expiryDate' => null,
                'cardType' => null,
            ],
            'passport' => [
                'number' => '',
                'countryOfIssue' => null,
                'issueDate' => null,
                'expiryDate' => null,
            ],
            'proofOfAge' => [
                'number' => '',
                'state' => null,
            ],
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json()['idInformation'])
                ->driversLicence->licenceNumber->toBe('')
                ->driversLicence->expiryDate->toBeNull()
                ->driversLicence->state->toBeNull()
                ->driversLicence->cardNumber->toBe('')
                ->medicare->number->toBe('')
                ->medicare->expiryDate->toBeNull()
                ->medicare->cardPosition->toBe('')
                ->medicare->cardType->toBeNull()
                ->passport->number->toBe('')
                ->passport->countryOIssue->toBeNull()
                ->passport->issueDate->toBeNull()
                ->passport->expiryDate->toBeNull()
                ->proofOfAge->number->toBe('')
                ->proofOfAge->state->toBeNull();
        });

    expect($this->person->refresh())
        ->drivers_licence_number->toBeNull()
        ->drivers_licence_expiry->toBeNull()
        ->drivers_licence_state->toBeNull()
        ->medicare_number->toBeNull()
        ->medicare_expiry->toBeNull()
        ->medicare_position_on_card->toBeNull()
        ->medicare_colour_of_card->toBeNull()
        ->passport_number->toBeNull()
        ->passport_country_of_issue->toBeNull()
        ->passport_issue_date->toBeNull()
        ->passport_expiry->toBeNull()
        ->proof_of_age_card_number->toBeNull()
        ->proof_of_age_card_state->toBeNull();
});

it('excludes the ability to set the sole trader flag for a non-commercial application', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'isSoleTrader' => true,
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json('personalDetails'))
                ->isSoleTrader->toBeFalse();
        });
});

it('supports setting the sole trader flag for a commercial application', function () {
    $application = Application::factory()->commercialLending()->create([
        'guid' => 'commercial-app-1234',
        'owner_user_id' => $this->actor->id,
    ]);

    $application->people()->save(
        $this->person
    );

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'isSoleTrader' => true,
        ],
    ], $this->authenticateAsActor())
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json('personalDetails'))
                ->isSoleTrader->toBeTrue();
        });
});

it('links a person to a valid individual', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup(Group::find($this->application->group_id))
        ->create();

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'individualId' => $individual->id,
    ], $this->authenticateAsActor())
        ->assertOk();

    expect($this->person->refresh()->individual_id)->toBe($individual->id);
});

it('unlinks a person from a CRM individual', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup(Group::find($this->application->group_id))
        ->create();

    $this->person->update(['individual_id' => $individual->id]);

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'individualId' => null,
    ], $this->authenticateAsActor())
        ->assertOk();

    expect($this->person->refresh()->individual_id)->toBeNull();
});

it('does not change individual_id when field is not provided', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup(Group::find($this->application->group_id))
        ->create();

    $this->person->update(['individual_id' => $individual->id]);

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'personalDetails' => [
            'firstName' => 'Test',
        ],
    ], $this->authenticateAsActor())
        ->assertOk();

    expect($this->person->refresh()->individual_id)->toBe($individual->id);
});

it('rejects an individual from a different broker group', function () {
    $otherGroup = Group::factory()->create();
    $individual = Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create();

    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'individualId' => $individual->id,
    ], $this->authenticateAsActor())
        ->assertUnprocessable()
        ->assertJsonValidationErrors('individualId');
});

it('rejects a non-existent individual', function () {
    patchJson(route('api.v2.applications.forms.people.update', [
        'application' => $this->application->guid,
        'person' => $this->person->id,
    ]), [
        'individualId' => 'non-existent-id',
    ], $this->authenticateAsActor())
        ->assertUnprocessable()
        ->assertJsonValidationErrors('individualId');
});
