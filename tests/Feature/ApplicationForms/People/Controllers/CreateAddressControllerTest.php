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

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2023-08-02');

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

describe('the create address for application form endpoint', function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.applications.forms.people.addresses.store', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('creates an address', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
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
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json('type'))->toBe(OccupancySituation::current()->value);
                expect($response->json('situation'))->toBe(ResidentialSituation::mortgageOwnerOccupied()->value);
                expect($response->json('address.streetNumber'))->toBe('1234');
                expect($response->json('assetDetails.assetValue.value'))->toBe('124.46');
                expect($response->json('expenseDetails.paymentAmount.value'))->toBe('125.46');
                expect($response->json('liabilityDetails.amountOwing.value'))->toBe('126.45');

                expect($address = $this->application->addresses->first())
                    ->street_number->toBe('1234');

                expect(Occupancy::first())
                    ->application_id->toBe($this->application->id)
                    ->address_id->toBe($address->id)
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

    it('creates null values correctly', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'type' => null,
                'situation' => null,
                'startDate' => null,
                'endDate' => null,
                'address' => [
                    'streetNumber' => null,
                    'streetName' => null,
                    'streetType' => null,
                    'suburb' => null,
                    'postcode' => null,
                    'state' => null,
                    'country' => null,
                ],
                'assetDetails' => [
                    'assetValue' => null,
                ],
                'expenseDetails' => [
                    'paymentAmount' => null,
                    'paymentFrequency' => null,
                ],
                'liabilityDetails' => [
                    'financialInstitution' => null,
                    'otherInstitution' => null,
                    'amountOwing' => null,
                    'amountFinanced' => null,
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($this->application->occupancies)->toHaveCount(1);
        expect($this->application->occupancies->first())
            ->occupancy_situation->toBeNull()
            ->residential_situation->toBeNull()
            ->start_date->toBeNull()
            ->end_date->toBeNull()
            ->address->street_number->toBeNull()
            ->address->street_name->toBeNull()
            ->address->street_type->toBeNull()
            ->address->suburb->toBeNull()
            ->address->postcode->toBeNull()
            ->address->state->toBeNull()
            ->address->country->toBeNull();

        expect(Asset::first())->toBeNull();
        expect(Expense::first())->toBeNull();
        expect(Liability::first())->toBeNull();
    });

    it('creates date values correctly', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'startDate' => '2021-10-05T14:48:00.000Z',
                'endDate' => '2022-10-05T14:48:00.000Z',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($this->application->occupancies->first())
            ->start_date->timestamp->toBe(Date::parse('2021-10-05')->timestamp)
            ->end_date->timestamp->toBe(Date::parse('2022-10-05')->timestamp);
    });

    it('creates an address with every field', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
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
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(OccupancyData::class);
            });
    });

    it('creates an address and returns with a correct unit number', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
                'startDate' => '2020-06-24',
                'endDate' => '2022-06-24',
                'address' => [
                    'streetNumber' => 'Unit 6/69',
                    'streetName' => 'Bosanquet',
                    'streetType' => 'Street',
                    'suburb' => 'Prospect',
                    'postcode' => '5082',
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
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json('address'))
                    ->streetNumber->toBe('Unit 6/69')
                    ->streetName->toBe('Bosanquet')
                    ->streetType->toBe('Street')
                    ->suburb->toBe('Prospect')
                    ->postcode->toBe('5082')
                    ->state->toBe('South Australia')
                    ->fullAddress->toBe('Unit 6/69 Bosanquet Street, Prospect, South Australia, Australia, 5082');
            });
    });

    it('does not set end dates on current addresses', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
                'startDate' => '2020-06-24',
                'endDate' => '2022-06-24',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->assertJsonPath('endDate', null);
    });

    it('sets asset ownership on an address', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::ownOutright()->value,
                'startDate' => '2020-06-24',
                'endDate' => '2022-06-24',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect(Asset::first()->expenses->count())->toBeOne();
        expect(Asset::first()->expenses->first()?->kind_id)->toBe((string) Kinds\Expense::ownOutright());
    });

    it('removes asset ownership on an address', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
                'startDate' => '2020-06-24',
                'endDate' => '2022-06-24',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect(Asset::first()->expenses)->toHaveCount(0);
    });

    it('creates liabilities with expenses', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
            ]),
            data: [
                'type' => OccupancySituation::current()->value,
                'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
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
            ->assertCreated();

        expect(Asset::count())->toBeOne();
        expect(Liability::count())->toBeOne();
        expect(Asset::first()->liabilities)->toHaveCount(1);
        expect(Liability::first()->expenses)->toHaveCount(1);
    });

    it('validates address string size', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.addresses.store', [
                'application' => $this->application->guid,
                'person' => $this->person->id,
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
