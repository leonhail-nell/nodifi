<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Controllers\CopyAddressController;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->people()->saveMany([
        $this->personToCopy = Person::factory()->create(),
        $this->personToCopyTo = Person::factory()->create(),
    ]);

    $this->occupancyToCopy = $this->personToCopy->occupancies()->save(
        Occupancy::factory()
            ->for($this->application)
            ->withInvestmentPropertyFinancials()
            ->create()
    );
});

describe(CopyAddressController::class, function () {
    it('authorises the endpoint', function () {
        $this->application->forceFill([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        $this->application->save();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $this->occupancyToCopy->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('copies an address', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $this->occupancyToCopy->id,
                'type' => OccupancySituation::previous()->value,
                'situation' => ResidentialSituation::renterAgent()->value,
                'startDate' => '2019-01-02',
                'endDate' => '2020-01-02',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(1);

        expect($this->personToCopyTo->occupancies->first())
            ->address->not->toBeNull()
            ->address->id->toBe($this->occupancyToCopy->address->id)
            ->occupancy_situation->toBe(OccupancySituation::previous()->value)
            ->residential_situation->toBe(ResidentialSituation::renterAgent()->value)
            ->start_date->timestamp->toBe(Date::parse('2019-01-02')->timestamp)
            ->end_date->timestamp->toBe(Date::parse('2020-01-02')->timestamp);
    });

    it('copies an address with corresponding assets and expenses', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $this->occupancyToCopy->id,
                'type' => OccupancySituation::current()->value,
                'sharedOwnership' => true,
                'situation' => $this->occupancyToCopy->residential_situation,
                'startDate' => '2019-01-02',
                'endDate' => '2020-01-02',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(1);

        expect($this->personToCopyTo->assets)->toHaveCount(1);
        expect($this->personToCopyTo->assets->first()->expenses)->toHaveCount(1);
    });

    it('cannot copy address asset and expense when asset and expense is not own by the copier', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $this->occupancyToCopy->id,
                'type' => OccupancySituation::current()->value,
                'sharedOwnership' => false,
                'situation' => $this->occupancyToCopy->residential_situation,
                'startDate' => '2019-01-02',
                'endDate' => '2020-01-02',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(1);

        expect($this->personToCopyTo->assets)->toHaveCount(0);
        expect($this->personToCopyTo->expenses)->toHaveCount(0);
    });

    it('forbids copying an address from another application', function () {
        $address = Occupancy::factory()
            ->withApplication()
            ->withInvestmentPropertyFinancials()
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(0);
    });

    it('forbids copying an address with no address record', function () {
        $this->application->occupancies()->save(
            $address = Occupancy::factory()->make()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(0);
    });

    it('forbids copying an address with no application record', function () {
        $address = Occupancy::factory()->create();

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $address->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable();

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(0);
    });

    it('validates the payload', function () {
        $this->application->occupancies()->save(
            $address = Occupancy::factory()->withInvestmentPropertyFinancials()->make()
        );

        postJson(
            uri: route('api.v2.applications.forms.people.copy-address', [
                'application' => $this->application->guid,
                'person' => $this->personToCopyTo->id,
            ]),
            data: [
                'addressId' => $address->id,
                'type' => 'oh no',
                'situation' => 'im homeless',
                'startDate' => '01-01-2019 not a date',
                'endDate' => 'N\A',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'type',
                'situation',
                'startDate',
                'endDate'
            );

        expect($this->personToCopyTo->occupancies)
            ->toHaveCount(0);
    });
});
