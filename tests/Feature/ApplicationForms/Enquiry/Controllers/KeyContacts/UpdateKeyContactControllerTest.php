<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers\KeyContact;

use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->people()->save(
        $this->keyContact = Person::factory()->withCurrentOccupancy()->keyContact()->create()
    );
});

describe('the get application enquiry endpoint', function () {
    it('authenticates the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ])
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        patchJson(
            uri: route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('fails when the person id is invalid', function () {
        patchJson(
            uri: route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => 'not-an-id',
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('updates a field on the person record and returns the updated key contact record', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]), [
                'selectExisting' => false,
                'role' => 'Batman',
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->commercialRole->toBe('Batman')
                    ->and(Person::value('commercial_role'))
                    ->toBe('Batman');
            });
    });

    it('updates a field on the person record to null and returns the updated key contact record', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]), [
                'selectExisting' => false,
                'role' => null,
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->commercialRole->toBe('')
                    ->and(Person::value('commercial_role'))
                    ->toBe(null);
            });
    });

    it('does not update a field on the person record if not supplied in the request payload', function () {
        $this->keyContact->update([
            'commercial_role' => 'Superman',
        ]);

        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]), [
                'selectExisting' => false,
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->commercialRole->toBe('Superman')
                    ->and(Person::value('commercial_role'))
                    ->toBe('Superman');
            });
    });

    it('can add new occupancy on the person record if not yet exists on person', function () {
        $this->application->people()->save(
            $this->keyContact = Person::factory()->keyContact()->create()
        );

        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]), [
                'selectExisting' => false,
                'personalDetails' => [
                    'address' => [
                        'streetNumber' => '262',
                        'streetName' => 'Marion',
                        'streetType' => 'Road',
                        'suburb' => 'Netley',
                        'postcode' => '5037',
                        'state' => State::southAustralia(),
                        'country' => Country::australia(),
                    ],
                ],
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->personalDetails->address->fullAddress->toBe('262 Marion Road, Netley, South Australia, Australia, 5037');
            });
    });

    it('will update an existing entity on the application as a key contact', function () {
        $this->application->people()->save(
            $this->regularJoe = Person::factory()->withCurrentOccupancy()->create([
                'first_name' => 'Joe',
            ])
        );

        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->regularJoe->id,
            ]), [
                'selectExisting' => false,
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->personalDetails->firstName->toBe('Joe')
                    ->and($this->application)
                    ->people->filter->isKeyContact()
                    ->toHaveCount(2);
            });
    });

    it('can update all fields on the person record if supplied in the key contact payload', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]), [
                'selectExisting' => false,
                'personalDetails' => [
                    'firstName' => 'Joey',
                    'middleName' => 'Joe',
                    'lastName' => 'Joe',
                    'phone' => '0411 222 333',
                    'email' => 'joey@joejoe.com',
                    'address' => [
                        'streetNumber' => '262',
                        'streetName' => 'Marion',
                        'streetType' => 'Road',
                        'suburb' => 'Netley',
                        'postcode' => '5037',
                        'state' => State::southAustralia(),
                        'country' => Country::australia(),
                    ],
                ],

                'role' => 'Superman',
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->commercialRole->toBe('Superman')
                    ->personalDetails->fullName->toBe('Joey Joe Joe')
                    ->personalDetails->phone->toBe('0411 222 333')
                    ->personalDetails->email->toBe('joey@joejoe.com')
                    ->personalDetails->address->fullAddress->toBe('262 Marion Road, Netley, South Australia, Australia, 5037');
            });
    });

    it('can update all fields to null on the person record if supplied in the key contact payload', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.key-contacts.update', [
                'application' => $this->application->guid,
                'person' => $this->keyContact->id,
            ]), [
                'selectExisting' => false,
                'personalDetails' => [
                    'firstName' => null,
                    'middleName' => null,
                    'lastName' => null,
                    'phone' => null,
                    'email' => null,
                    'address' => [
                        'streetNumber' => null,
                        'streetName' => null,
                        'streetType' => null,
                        'suburb' => null,
                        'postcode' => null,
                        'state' => null,
                        'country' => null,
                    ],
                ],

                'role' => null,
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(KeyContactData::class)
                    ->and($response->json())
                    ->commercialRole->toBe('')
                    ->personalDetails->fullName->toBe(sprintf('Person %s', $this->keyContact->id))
                    ->personalDetails->phone->toBe('')
                    ->personalDetails->email->toBe('')
                    ->personalDetails->address->fullAddress->toBe('');
            });
    });
});
