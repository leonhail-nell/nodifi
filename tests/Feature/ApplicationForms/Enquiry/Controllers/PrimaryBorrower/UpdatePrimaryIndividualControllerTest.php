<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\UpdatePrimaryIndividualController;
use App\ApplicationForms\Enquiry\Data\Responses\PersonalDetailsData;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Feature::define(CommercialSoleTrader::class, true);

    Date::setTestNow('2020-06-25');

    $this->actor = $this->resolveActor('user_manager');

    $this->application = Application::factory()->withLoan()->create([
        'guid' => 'my-cool-application',
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        $this->primaryBorrower = Person::factory()->primaryPerson()->applicant()->withCurrentOccupancy()->create([
            'id' => 1234,
        ])
    );
});

describe(UpdatePrimaryIndividualController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => $this->primaryBorrower->id,
            ])
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        actingAs($this->resolveActor('user'));

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => $this->primaryBorrower->id,
            ]),
        )
            ->assertForbidden();
    });

    it('prevents access if requesting user does not have feature enabled', function () {
        Feature::define(CommercialSoleTrader::class, false);
        actingAs($this->actor);

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => $this->primaryBorrower->id,
            ]),
        )
            ->assertForbidden();
    });

    it('fails when the person id is invalid', function () {
        actingAs($this->actor);

        patchJson(
            route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => 'not-an-id',
            ]), [
                'personalDetails' => [
                    'firstName' => 'Updated',
                ],
            ]
        )
            ->assertNotFound();
    });

    it('updates a field on the person record and returns the updated record', function () {
        actingAs($this->actor);

        patchJson(
            route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => $this->primaryBorrower->id,
            ]), [
                'personalDetails' => [
                    'firstName' => 'UpdatedName',
                ],
            ]
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonalDetailsData::class)
                    ->and($response->json())
                    ->firstName->toBe('UpdatedName')
                    ->and(Person::latest()->first())
                    ->first_name->toBe('UpdatedName');
            });
    });

    it('updates a field on the person record to null and returns the updated record', function () {
        actingAs($this->actor);

        patchJson(
            route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => $this->primaryBorrower->id,
            ]), [
                'personalDetails' => [
                    'middleName' => null,
                ],
            ]
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonalDetailsData::class)
                    ->and(Person::latest()->first())
                    ->middle_name->toBeNull();
            });
    });

    it('updates all existing fields on the person record', function () {
        actingAs($this->actor);

        patchJson(
            route('api.v2.applications.forms.enquiry.individual.update', [
                'application' => $this->application->guid,
                'person' => $this->primaryBorrower->id,
            ]), [
                'personalDetails' => [
                    'firstName' => 'UpdatedFirstName',
                    'middleName' => 'UpdatedMiddleName',
                    'lastName' => 'UpdatedLastName',
                    'phone' => '0499999999',
                    'email' => 'updated@example.com',
                    'isSoleTrader' => true,
                    'address' => [
                        'streetNumber' => '456',
                        'streetName' => 'Updated',
                        'streetType' => 'Avenue',
                        'suburb' => 'Updatedville',
                        'postcode' => '5001',
                        'state' => State::victoria(),
                    ],
                ],
            ]
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonalDetailsData::class);

                expect(Person::find($this->primaryBorrower->id))
                    ->first_name->toBe('UpdatedFirstName')
                    ->middle_name->toBe('UpdatedMiddleName')
                    ->last_name->toBe('UpdatedLastName')
                    ->mobile_phone->toBe('0499999999')
                    ->email->toBe('updated@example.com')
                    ->is_sole_trader->toBeTrue()
                    ->currentOccupancy->address->fullAddress()->toBe('456 Updated Avenue, Updatedville, Victoria, Australia, 5001');
            });
    });

    it('can update all fields to null on the person record bar the sole trader', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.enquiry.individual.update', [
            'application' => $this->application->guid,
            'person' => $this->primaryBorrower->id,
        ]), [
            'personalDetails' => [
                'firstName' => null,
                'middleName' => null,
                'lastName' => null,
                'phone' => null,
                'email' => null,
                'isSoleTrader' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'postcode' => null,
                    'state' => null,
                ],
            ],
        ])
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonalDetailsData::class);

                expect(Person::find($this->primaryBorrower->id))
                    ->first_name->toBeNull()
                    ->middle_name->toBeNull()
                    ->last_name->toBeNull()
                    ->mobile_phone->toBeNull()
                    ->email->toBeNull()
                    ->is_sole_trader->toBeFalse()
                    ->currentOccupancy->address->street_number->toBeNull();
            });
    });
});
