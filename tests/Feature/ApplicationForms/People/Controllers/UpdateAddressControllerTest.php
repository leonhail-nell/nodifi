<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Data\Addresses;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2023-08-02');

    $this->actor = $this->resolveActor('admin');

    $this->application = Application::create();

    $this->person = $this->application->people()->save(
        Person::factory()->withPaygIncome()->create()
    );

    $this->occupancy = $this->person->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->create()
    );
});

describe('the update address for application form endpoint', function () {
    it('authenticates the endpoint', function () {
        patchJson(route('api.v2.applications.forms.people.addresses.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
            'occupancy' => $this->occupancy->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('updates an address', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
                'address' => [
                    'streetNumber' => '1234',
                ],
                'assetDetails' => [
                    'assetValue' => '124.455',
                ],
                'expenseDetails' => [
                    'paymentAmount' => '125.465',
                ],
                'liabilityDetails' => [
                    'amountOwing' => '126.45',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('type'))->toBe(OccupancySituation::current()->value);
                expect($response->json('address.streetNumber'))->toBe('1234');
                expect($response->json('assetDetails.assetValue.value'))->toBe('124.46');
                expect($response->json('expenseDetails.paymentAmount.value'))->toBe('125.46');
                expect($response->json('liabilityDetails.amountOwing.value'))->toBe('126.45');

                expect($address = $this->occupancy->refresh()->address)
                    ->street_number->toBe('1234');

                expect(Occupancy::first())
                    ->application_id->toBe($this->application->id)
                    ->person_id->toBe($this->person->id)
                    ->occupancy_situation->toBe(OccupancySituation::current()->value);

                expect(Asset::first())
                    ->asset_value->toBe(124.46);

                expect(Expense::first())
                    ->kind_id->toBe(Kinds\Expense::mortgageOwnerOccupied()->value)
                    ->payment_amount->toBe(125.46);

                expect(Liability::first())
                    ->amount_owing->toBe(126.45);
            });
    });

    it('updates an address with every field', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
                'startDate' => '2020-06-24',
                'endDate' => '2022-06-24',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Springfield',
                    'postcode' => '0000',
                    'state' => State::southAustralia()->value,
                    'country' => Country::australia()->value,
                ],
                'assetDetails' => [
                    'assetValue' => '124.455',
                ],
                'expenseDetails' => [
                    'paymentAmount' => '125.465',
                    'paymentFrequency' => Frequency::weekly()->value,
                ],
                'liabilityDetails' => [
                    'financialInstitution' => FinancialInstitution::AMS()->value,
                    'otherInstitution' => 'Foobar',
                    'amountOwing' => '126.45',
                    'amountFinanced' => '800.01',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(OccupancyData::class);
            });
    });

    it('updates an address with a null value', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            data: [
                'address' => [
                    'streetNumber' => null,
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('address.streetNumber'))->toBe('');
                expect($this->occupancy->address)->street_number->toBeNull();
            });
    });

    it('updates the kind IDs of financial objects', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->occupancy->refresh()->address)
            ->assets->first()->kind_id->toBe((string) Kinds\Asset::ownerOccupied())
            ->expenses->first()->kind_id->toBe((string) Kinds\Expense::mortgageOwnerOccupied())
            ->assets->first()->liabilities->first()->kind_id->toBe((string) Kinds\Liability::mortgageOwnerOccupied());
    });

    it('detaches financial objects for a previous mortgage', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            data: [
                'type' => OccupancySituation::previous()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->occupancy->refresh()->address)
            ->assets->first()->toBeNull()
            ->expenses->first()->toBeNull();
    });

    it('validates address string size', function () {
        patchJson(
            uri: route('api.v2.applications.forms.people.addresses.update', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
                'occupancy' => $this->occupancy->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
                'startDate' => '2020-06-24',
                'endDate' => '2022-06-24',
                'address' => [
                    'streetNumber' => '12847-Block92-Street56-Zone8-Unit301-A12B',
                    'streetName' => 'Outback',
                    'streetType' => 'GrandMeadowParkwayExtensionZoneSectorAlpha77-Block1',
                    'suburb' => 'RiverdaleHillsideNorthcrestMeadowviewTerraceSouthwoodEstateHighlandRidgeZone12Bay',
                    'postcode' => '000010',
                    'state' => State::southAustralia()->value,
                    'country' => Country::australia()->value,
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'address.streetNumber' => 'The address.street number field must not be greater than 40 characters',
                'address.streetType' => 'The address.street type field must not be greater than 50 characters.',
                'address.suburb' => 'The address.suburb field must not be greater than 80 characters.',
                'address.postcode' => 'The address.postcode field must be 4 characters.',
            ]);
    });
});
